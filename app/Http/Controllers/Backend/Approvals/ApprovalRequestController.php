<?php

namespace App\Http\Controllers\Backend\Approvals;

use App\DataTables\ApprovalRequestDataTable;
use App\Enums\ApprovalRequestStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Approvals\ApprovalDecisionRequest;
use App\Http\Requests\Backend\Approvals\ApprovalRequestFormRequest;
use App\Models\ApprovalRequest;
use App\Models\ApprovalWorkflow;
use App\Models\EquipmentMaintenanceRecord;
use App\Models\EquipmentMovement;
use App\Models\MaterialIssueRequest;
use App\Models\MaterialTransfer;
use App\Modules\Approvals\Services\ApprovalApprovableLookupService;
use App\Modules\Approvals\Services\ApprovalApprovableSyncService;
use App\Modules\Approvals\Services\ApprovalEligibilityService;
use App\Modules\Approvals\Services\ApprovalRequestService;
use App\Modules\Documents\Services\PrintableDocumentService;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;

class ApprovalRequestController extends Controller
{
    public function __construct(
        private readonly ApprovalRequestService $approvalRequestService,
        private readonly ApprovalEligibilityService $approvalEligibilityService,
        private readonly ApprovalApprovableSyncService $approvalApprovableSyncService,
        private readonly ApprovalApprovableLookupService $approvalApprovableLookupService,
        private readonly PrintableDocumentService $printableDocumentService,
    ) {}

    public function index(ApprovalRequestDataTable $dataTable)
    {
        return $dataTable->render('admin.approvals.requests.index', [
            'statuses' => ApprovalRequestStatus::options(),
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.approvals.requests.create', [
            'approvalRequest' => new ApprovalRequest(['status' => ApprovalRequestStatus::Draft]),
            'workflows' => ApprovalWorkflow::query()->where('is_active', true)->orderBy('name')->pluck('name', 'id')->all(),
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'sites.id')->all(),
        ]);
    }

    public function store(ApprovalRequestFormRequest $request)
    {
        $this->ensureAccessibleSite($request->user(), $request->validated('site_id'));

        $workflow = ApprovalWorkflow::query()->where('is_active', true)->findOrFail($request->validated('workflow_id'));

        $data = $request->validated();

        if ($this->approvalApprovableLookupService->isModelBacked($workflow->applies_to_type)) {
            $siteId = $request->validated('site_id');
            $record = $this->approvalApprovableLookupService->eligibleRecord($workflow, (int) $request->validated('approvable_id'), $request->user(), $siteId !== null ? (int) $siteId : null);
            $data['approvable_type'] = $workflow->applies_to_type;
            $data['approvable_id'] = $record->getKey();
        } else {
            $data['approvable_type'] = null;
            $data['approvable_id'] = null;
        }

        $approvalRequest = $this->approvalRequestService->create($data, (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($approvalRequest)->event('created')->log('Created approval request');

        return to_route('admin.approvals.requests.show', $approvalRequest)->withSuccess(__('Approval request saved as draft.'));
    }

    public function workflowRecords(Request $request)
    {
        // dd('ok');
        $workflow = ApprovalWorkflow::query()->where('is_active', true)->findOrFail($request->integer('workflow_id'));
        $modelBacked = $this->approvalApprovableLookupService->isModelBacked($workflow->applies_to_type);
        $siteId = $request->filled('site_id') ? $request->integer('site_id') : null;

        return response()->json([
            'model_backed' => $modelBacked,
            'records' => $modelBacked
                ? collect($this->approvalApprovableLookupService->optionsFor($workflow, $request->user(), $siteId))
                    ->map(fn ($text, $id) => ['id' => $id, 'text' => $text])
                    ->values()
                : [],
        ]);
    }

    public function show(Request $request, ApprovalRequest $approvalRequest)
    {
        $approvalRequest = $this->accessibleRequest($request, $approvalRequest)->loadMissing([
            'workflow.steps.role',
            'workflow.steps.user',
            'site.project',
            'creator',
            'submitter',
            'currentStep.role',
            'currentStep.user',
            'steps.role',
            'steps.user',
            'steps.actor',
            'actions.actor',
            'actions.workflowStep',
            'actions.requestStep',
            'printableDocuments.logs.actor',
            'printableDocuments.archiveRecords',
            'digitalSignatures.signatureAttachment',
            'digitalSignatures.signer',
        ]);

        $moduleActionUrl = match (true) {
            $approvalRequest->approvable_type === MaterialIssueRequest::class && $approvalRequest->approvable_id => route('admin.material-issuances.show', $approvalRequest->approvable_id),
            $approvalRequest->approvable_type === MaterialTransfer::class && $approvalRequest->approvable_id => route('admin.material-transfers.show', $approvalRequest->approvable_id),
            $approvalRequest->approvable_type === EquipmentMovement::class && $approvalRequest->approvable_id => route('admin.equipment.movements.show', [
                EquipmentMovement::query()->whereKey($approvalRequest->approvable_id)->value('equipment_id'),
                $approvalRequest->approvable_id,
            ]),
            $approvalRequest->approvable_type === EquipmentMaintenanceRecord::class && $approvalRequest->approvable_id => route('admin.equipment.maintenance.show', $approvalRequest->approvable_id),
            default => null,
        };
        $canActOnCurrentStep =
            //    $approvalRequest->approvable_type !== MaterialIssueRequest::class
            //     && $approvalRequest->approvable_type !== MaterialTransfer::class
                //&&
                $approvalRequest->currentStep !== null
                && in_array($approvalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)
                && $this->approvalEligibilityService->canActOnStep($request->user(), $approvalRequest, $approvalRequest->currentStep);

        return view('admin.approvals.requests.show', [
            'approvalRequest' => $approvalRequest,
            'canActOnCurrentStep' => $canActOnCurrentStep,
            'moduleActionUrl' => $moduleActionUrl,
            'printableTemplates' => $this->printableDocumentService->templatesFor($approvalRequest),
            'printableSourceType' => $this->printableDocumentService->sourceAlias($approvalRequest),
        ]);
    }

    public function edit(Request $request, ApprovalRequest $approvalRequest)
    {
        $approvalRequest = $this->accessibleRequest($request, $approvalRequest);
        abort_unless(
            (int) $approvalRequest->created_by === (int) $request->user()->id
            && in_array($approvalRequest->status, [ApprovalRequestStatus::Draft, ApprovalRequestStatus::Returned], true),
            403
        );

        return view('admin.approvals.requests.edit', [
            'approvalRequest' => $approvalRequest,
            'workflows' => ApprovalWorkflow::query()->where('is_active', true)->orderBy('name')->pluck('name', 'id')->all(),
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'sites.id')->all(),
            'approvableLabel' => $this->approvalApprovableLookupService->labelFor($approvalRequest),
        ]);
    }

    public function update(ApprovalRequestFormRequest $request, ApprovalRequest $approvalRequest)
    {
        $approvalRequest = $this->accessibleRequest($request, $approvalRequest);
        abort_unless((int) $approvalRequest->created_by === (int) $request->user()->id, 403);
        $this->ensureAccessibleSite($request->user(), $request->validated('site_id'));

        $approvalRequest = $this->approvalRequestService->updateDraft($approvalRequest, $request->validated());

        activity()->causedBy($request->user())->performedOn($approvalRequest)->event('updated')->log('Updated approval request draft');

        return to_route('admin.approvals.requests.show', $approvalRequest)->withSuccess(__('Approval request updated successfully.'));
    }

    public function submit(Request $request, ApprovalRequest $approvalRequest)
    {
        $approvalRequest = $this->accessibleRequest($request, $approvalRequest);
        abort_unless((int) $approvalRequest->created_by === (int) $request->user()->id, 403);

        $approvalRequest = $this->approvalRequestService->submit($approvalRequest, $request->user(), $request);
        $this->approvalApprovableSyncService->syncAfterSubmission($approvalRequest, (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($approvalRequest)->event('submitted')->log('Submitted approval request');

        return back()->withSuccess(__('Approval request submitted successfully.'));
    }

    public function approve(ApprovalDecisionRequest $request, ApprovalRequest $approvalRequest)
    {
        $approvalRequest = $this->accessibleRequest($request, $approvalRequest);
        $this->abortIfModuleManaged($approvalRequest);
        $approvalRequest = $this->approvalRequestService->approve($approvalRequest, $request->user(), $request->validated('remarks'), $request);
        $this->approvalApprovableSyncService->syncAfterDecision($approvalRequest, (int) $request->user()->id, $request->validated('remarks'));

        activity()->causedBy($request->user())->performedOn($approvalRequest)->event('approved')->log('Approved approval request');

        return back()->withSuccess(__('Approval request approved successfully.'));
    }

    public function reject(ApprovalDecisionRequest $request, ApprovalRequest $approvalRequest)
    {
        $approvalRequest = $this->accessibleRequest($request, $approvalRequest);
        $this->abortIfModuleManaged($approvalRequest);
        $approvalRequest = $this->approvalRequestService->reject($approvalRequest, $request->user(), (string) $request->validated('remarks'), $request);
        $this->approvalApprovableSyncService->syncAfterDecision($approvalRequest, (int) $request->user()->id, (string) $request->validated('remarks'));

        activity()->causedBy($request->user())->performedOn($approvalRequest)->event('rejected')->log('Rejected approval request');

        return back()->withSuccess(__('Approval request rejected successfully.'));
    }

    public function returnToRequester(ApprovalDecisionRequest $request, ApprovalRequest $approvalRequest)
    {
        $approvalRequest = $this->accessibleRequest($request, $approvalRequest);
        $this->abortIfModuleManaged($approvalRequest);
        $approvalRequest = $this->approvalRequestService->returnForRevision($approvalRequest, $request->user(), (string) $request->validated('remarks'), $request);
        $this->approvalApprovableSyncService->syncAfterDecision($approvalRequest, (int) $request->user()->id, (string) $request->validated('remarks'));

        activity()->causedBy($request->user())->performedOn($approvalRequest)->event('returned')->log('Returned approval request');

        return back()->withSuccess(__('Approval request returned successfully.'));
    }

    public function cancel(ApprovalDecisionRequest $request, ApprovalRequest $approvalRequest)
    {
        $approvalRequest = $this->accessibleRequest($request, $approvalRequest);
        $approvalRequest = $this->approvalRequestService->cancel($approvalRequest, $request->user(), $request->validated('remarks'), $request);
        $this->approvalApprovableSyncService->syncAfterDecision($approvalRequest, (int) $request->user()->id, $request->validated('remarks'));

        activity()->causedBy($request->user())->performedOn($approvalRequest)->event('cancelled')->log('Cancelled approval request');

        return back()->withSuccess(__('Approval request cancelled successfully.'));
    }

    public function print(Request $request, ApprovalRequest $approvalRequest)
    {
        $approvalRequest = $this->accessibleRequest($request, $approvalRequest);

        return $this->printableDocumentService->stream(
            $approvalRequest,
            'approval_summary',
            $request->user(),
            $request
        );
    }

    private function accessibleRequest(Request $request, ApprovalRequest $approvalRequest): ApprovalRequest
    {
        return $this->approvalEligibilityService->visibleQuery($request->user())->findOrFail($approvalRequest->id);
    }

    private function ensureAccessibleSite($user, mixed $siteId): void
    {
        if (! filled($siteId)) {
            return;
        }

        SiteRepository::accessibleFindOrFail($user, (int) $siteId);
    }

    private function abortIfModuleManaged(ApprovalRequest $approvalRequest): void
    {
        // if (! in_array($approvalRequest->approvable_type, [MaterialIssueRequest::class, MaterialTransfer::class], true)) {
        //     return;
        // }

        // $message = $approvalRequest->approvable_type === MaterialIssueRequest::class
        //     ? __('Material issuance approvals must be completed from the material issuance screen so approved and confirmed quantities are captured correctly.')
        //     : __('Material transfer approvals must be completed from the transfer screen so approved quantities and dispatch controls stay consistent.');

        // abort(422, $message);
    }
}
