<?php

namespace App\Http\Controllers\Backend\MaterialIssuance;

use App\DataTables\MaterialIssueRequestDataTable;
use App\Enums\ApprovalRequestStatus;
use App\Enums\MaterialIssueStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\MaterialIssuance\MaterialIssueDraftRequest;
use App\Http\Requests\Backend\MaterialIssuance\MaterialIssueOfficeConfirmationRequest;
use App\Http\Requests\Backend\MaterialIssuance\MaterialIssuePostRequest;
use App\Http\Requests\Backend\MaterialIssuance\MaterialIssueRejectRequest;
use App\Http\Requests\Backend\MaterialIssuance\MaterialIssueReturnRequest;
use App\Http\Requests\Backend\MaterialIssuance\MaterialIssueSiteManagerApprovalRequest;
use App\Models\MediaCategory;
use App\Models\MediaFolder;
use App\Models\Employee;
use App\Models\Material;
use App\Models\MaterialIssueItem;
use App\Models\MaterialIssueRequest;
use App\Models\SiteStore;
use App\Modules\Approvals\Services\ApprovalEligibilityService;
use App\Modules\Documents\Services\PrintableDocumentService;
use App\Modules\MaterialIssuance\Services\MaterialIssuanceService;
use App\Repositories\SiteRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class MaterialIssueRequestController extends Controller
{
    public function __construct(
        private readonly ApprovalEligibilityService $approvalEligibilityService,
        private readonly MaterialIssuanceService $materialIssuanceService,
        private readonly PrintableDocumentService $printableDocumentService,
    ) {}

    public function index(Request $request, MaterialIssueRequestDataTable $dataTable)
    {
        return $dataTable->render('admin.material-issuances.index', [
            'statuses' => MaterialIssueStatus::options(),
            'sites' => $this->accessibleSites($request->user()),
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.material-issuances.create', [
            'issueRequest' => new MaterialIssueRequest(['status' => MaterialIssueStatus::Draft]),
            'sites' => $this->accessibleSites($request->user()),
            'stores' => $this->accessibleStores($request->user()),
            'materials' => $this->materials(),
            'employees' => $this->employees(),
            'prefillItems' => old('items', [['material_id' => '', 'quantity_requested' => '', 'remarks' => '']]),
        ]);
    }

    public function store(MaterialIssueDraftRequest $request)
    {
        $this->ensureAccessibleSiteAndStore($request->user(), (int) $request->integer('site_id'), (int) $request->integer('store_id'));

        $issueRequest = $this->materialIssuanceService->create($request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($issueRequest)->event('created')->log('Created material issue request');

        return to_route('admin.material-issuances.show', $issueRequest)->withSuccess(__('Material issue request saved as draft.'));
    }

    public function show(Request $request, MaterialIssueRequest $materialIssueRequest)
    {
        $issueRequest = $this->findAccessible($request, $materialIssueRequest)->loadMissing([
            'site.project',
            'store',
            'requester',
            'requestedForEmployee',
            'siteManagerApprover',
            'officeAdminConfirmer',
            'issuer',
            'items.material.unit',
            'receipt.signatureAttachment',
            'returns.items.material.unit',
            'returns.returner',
            'approvalRequests.currentStep.role',
            'approvalRequests.currentStep.user',
            'printableDocuments.logs.actor',
            'printableDocuments.archiveRecords',
            'digitalSignatures.signatureAttachment',
            'digitalSignatures.signer',
        ]);

        $activeApprovalRequest = $issueRequest->approvalRequests()
            ->with(['currentStep.role', 'currentStep.user'])
            ->whereIn('status', [ApprovalRequestStatus::Submitted->value, ApprovalRequestStatus::InProgress->value])
            ->latest('id')
            ->first();
        $currentStep = $activeApprovalRequest?->currentStep;
        $canAct = $currentStep
            && in_array($activeApprovalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)
            && $this->approvalEligibilityService->canActOnStep($request->user(), $activeApprovalRequest, $currentStep);

        return view('admin.material-issuances.show', [
            'issueRequest' => $issueRequest,
            'activeApprovalRequest' => $activeApprovalRequest,
            'canEdit' =>  auth()->user()->can('admin.material-issuances.update')
                && in_array($issueRequest->status, [MaterialIssueStatus::Draft, MaterialIssueStatus::SiteManagerRejected], true),
            'canSiteManagerApprove' => $canAct && $issueRequest->status === MaterialIssueStatus::PendingSiteManagerApproval,
            'canOfficeConfirm' => $canAct && $issueRequest->status === MaterialIssueStatus::PendingOfficeAdminConfirmation,
            'employees' => $this->employees(),
            'signatureCategoryOptions' => MediaCategory::query()
                ->whereNull('deleted_at')
                ->orderBy('name')
                ->pluck('name', 'id')
                ->all(),
            'signatureFolderOptions' => $this->signatureFolderOptions(),
            'defaultSignatureFolderId' => MediaFolder::query()
                ->whereNull('deleted_at')
                ->where('slug', 'material')
                ->value('id'),
            'printableTemplates' => $this->printableDocumentService->templatesFor($issueRequest),
            'printableSourceType' => $this->printableDocumentService->sourceAlias($issueRequest),
        ]);
    }

    public function edit(Request $request, MaterialIssueRequest $materialIssueRequest)
    {
        $issueRequest = $this->findAccessible($request, $materialIssueRequest);
        abort_unless((int) $issueRequest->requested_by === (int) $request->user()->id, 403);
        abort_unless(in_array($issueRequest->status, [MaterialIssueStatus::Draft, MaterialIssueStatus::SiteManagerRejected], true), 403);

        return view('admin.material-issuances.edit', [
            'issueRequest' => $issueRequest->loadMissing(['items.material', 'requestedForEmployee']),
            'sites' => $this->accessibleSites($request->user()),
            'stores' => $this->accessibleStores($request->user()),
            'materials' => $this->materials(),
            'employees' => $this->employees(),
            'prefillItems' => old('items', $issueRequest->items->map(fn (MaterialIssueItem $item) => [
                'material_id' => $item->material_id,
                'quantity_requested' => $item->quantity_requested,
                'remarks' => $item->remarks,
            ])->all()),
        ]);
    }

    public function update(MaterialIssueDraftRequest $request, MaterialIssueRequest $materialIssueRequest)
    {
        $issueRequest = $this->findAccessible($request, $materialIssueRequest);
        abort_unless((int) $issueRequest->requested_by === (int) $request->user()->id, 403);

        $this->ensureAccessibleSiteAndStore($request->user(), (int) $request->integer('site_id'), (int) $request->integer('store_id'));

        $issueRequest = $this->materialIssuanceService->updateDraft($issueRequest, $request->validated());

        activity()->causedBy($request->user())->performedOn($issueRequest)->event('updated')->log('Updated material issue request');

        return to_route('admin.material-issuances.show', $issueRequest)->withSuccess(__('Material issue request updated successfully.'));
    }

    public function submit(Request $request, MaterialIssueRequest $materialIssueRequest)
    {
        $issueRequest = $this->findAccessible($request, $materialIssueRequest);
        abort_unless((int) $issueRequest->requested_by === (int) $request->user()->id, 403);

        $issueRequest = $this->materialIssuanceService->submitForApproval($issueRequest, $request->user());

        activity()->causedBy($request->user())->performedOn($issueRequest)->event('submitted')->log('Submitted material issue request');

        return to_route('admin.material-issuances.show', $issueRequest)->withSuccess(__('Material issue request submitted for site manager approval.'));
    }

    public function approve(MaterialIssueSiteManagerApprovalRequest $request, MaterialIssueRequest $materialIssueRequest)
    {
        $issueRequest = $this->findAccessible($request, $materialIssueRequest);
        $issueRequest = $this->materialIssuanceService->approveBySiteManager($issueRequest, $request->validated(), $request->user());

        activity()->causedBy($request->user())->performedOn($issueRequest)->event('approved')->log('Approved material issue request as site manager');

        return to_route('admin.material-issuances.show', $issueRequest)->withSuccess(__('Site manager approval recorded and sent to office admin confirmation.'));
    }

    public function reject(MaterialIssueRejectRequest $request, MaterialIssueRequest $materialIssueRequest)
    {
        $issueRequest = $this->findAccessible($request, $materialIssueRequest);
        $issueRequest = $this->materialIssuanceService->rejectBySiteManager($issueRequest, $request->user(), (string) $request->validated('remarks'));

        activity()->causedBy($request->user())->performedOn($issueRequest)->event('rejected')->log('Rejected material issue request as site manager');

        return to_route('admin.material-issuances.show', $issueRequest)->withSuccess(__('Site manager rejection recorded.'));
    }

    public function confirm(MaterialIssueOfficeConfirmationRequest $request, MaterialIssueRequest $materialIssueRequest)
    {
        $issueRequest = $this->findAccessible($request, $materialIssueRequest);
        $issueRequest = $this->materialIssuanceService->confirmByOfficeAdmin($issueRequest, $request->validated(), $request->user());

        activity()->causedBy($request->user())->performedOn($issueRequest)->event('confirmed')->log('Confirmed material issue request as office admin');

        return to_route('admin.material-issuances.show', $issueRequest)->withSuccess(__('Office admin confirmation recorded successfully.'));
    }

    public function issue(MaterialIssuePostRequest $request, MaterialIssueRequest $materialIssueRequest)
    {
        $issueRequest = $this->findAccessible($request, $materialIssueRequest);
        $issueRequest = $this->materialIssuanceService->issue(
            $issueRequest,
            $request->validated(),
            $request->user(),
            $request->file('receiver_signature')
        );

        activity()->causedBy($request->user())->performedOn($issueRequest)->event('issued')->log('Posted physical material issue');

        return to_route('admin.material-issuances.show', $issueRequest)->withSuccess(__('Material issue posted and inventory deducted successfully.'));
    }

    public function returnUnused(MaterialIssueReturnRequest $request, MaterialIssueRequest $materialIssueRequest)
    {
        $issueRequest = $this->findAccessible($request, $materialIssueRequest);
        $issueRequest = $this->materialIssuanceService->returnUnused($issueRequest, $request->validated(), $request->user());

        activity()->causedBy($request->user())->performedOn($issueRequest)->event('returned')->log('Posted unused material return');

        return to_route('admin.material-issuances.show', $issueRequest)->withSuccess(__('Unused material return posted successfully.'));
    }

    public function close(Request $request, MaterialIssueRequest $materialIssueRequest)
    {
        $issueRequest = $this->findAccessible($request, $materialIssueRequest);
        $issueRequest = $this->materialIssuanceService->close($issueRequest, $request->user());

        activity()->causedBy($request->user())->performedOn($issueRequest)->event('closed')->log('Closed material issue request');

        return to_route('admin.material-issuances.show', $issueRequest)->withSuccess(__('Material issue request closed successfully.'));
    }

    public function print(Request $request, MaterialIssueRequest $materialIssueRequest)
    {
        $issueRequest = $this->findAccessible($request, $materialIssueRequest);
        $template = $request->string('template')->toString() === 'material_issue_confirmation_receipt'
            ? 'material_issue_confirmation_receipt'
            : 'material_issue_request';

        return $this->printableDocumentService->stream(
            $issueRequest,
            $template,
            $request->user(),
            $request
        );
    }

    private function queryForUser(Request $request): Builder
    {
        $siteIds = array_keys($this->accessibleSites($request->user()));

        return MaterialIssueRequest::query()->whereIn('site_id', $siteIds ?: [0]);
    }

    private function findAccessible(Request $request, MaterialIssueRequest $materialIssueRequest): MaterialIssueRequest
    {
        return $this->queryForUser($request)->findOrFail($materialIssueRequest->id);
    }

    private function accessibleSites($user): array
    {
        return SiteRepository::accessibleQuery($user)->orderBy('site_name')->pluck('site_name', 'sites.id')->all();
    }

    private function accessibleStores($user): array
    {
        $siteIds = array_keys($this->accessibleSites($user));

        return SiteStore::query()
            ->whereIn('site_id', $siteIds ?: [0])
            ->orderBy('store_name')
            ->get()
            ->mapWithKeys(fn (SiteStore $store) => [$store->id => "{$store->store_name} ({$store->store_code})"])
            ->all();
    }

    private function materials(): array
    {
        return Material::query()->active()->orderBy('material_name')->get()->mapWithKeys(fn (Material $material) => [
            $material->id => "{$material->material_name} ({$material->material_code})",
        ])->all();
    }

    private function employees(): array
    {
        return Employee::query()->orderBy('name')->pluck('name', 'id')->all();
    }

    private function ensureAccessibleSiteAndStore($user, int $siteId, int $storeId): void
    {
        SiteRepository::accessibleFindOrFail($user, $siteId);

        SiteStore::query()->where('id', $storeId)->where('site_id', $siteId)->firstOrFail();
    }

    private function signatureFolderOptions(): array
    {
        $folders = [];

        $parents = MediaFolder::query()
            ->with('children')
            ->whereNull('deleted_at')
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();

        foreach ($parents as $parent) {
            $folders[$parent->id] = $parent->name;

            foreach ($parent->children->sortBy('name') as $child) {
                $folders[$child->id] = '— '.$child->name;
            }
        }

        return $folders;
    }
}
