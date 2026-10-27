<?php

namespace App\Http\Controllers\Backend\Equipment;

use App\Enums\ApprovalRequestStatus;
use App\Enums\ConstructionRole;
use App\Enums\EquipmentCondition;
use App\Enums\EquipmentMovementStatus;
use App\Enums\EquipmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Approvals\ApprovalDecisionRequest;
use App\Http\Requests\Backend\Equipment\ReceiveEquipmentMovementRequest;
use App\Http\Requests\Backend\Equipment\StoreEquipmentArrivalRecordRequest;
use App\Http\Requests\Backend\Equipment\StoreEquipmentDispatchRecordRequest;
use App\Http\Requests\Backend\Equipment\StoreEquipmentMovementRequest;
use App\Models\ApprovalRequest;
use App\Models\ApprovalWorkflow;
use App\Models\Equipment;
use App\Models\EquipmentMovement;
use App\Models\EquipmentStatusHistory;
use App\Models\MediaCategory;
use App\Models\MediaFolder;
use App\Models\Site;
use App\Models\SiteStore;
use App\Models\User;
use App\Modules\Approvals\Services\ApprovalApprovableSyncService;
use App\Modules\Approvals\Services\ApprovalEligibilityService;
use App\Modules\Approvals\Services\ApprovalRequestService;
use App\Modules\Documents\Services\PrintableDocumentService;
use App\Modules\Equipment\Services\EquipmentMovementService;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class EquipmentMovementController extends Controller
{
    public function __construct(
        private readonly EquipmentMovementService $equipmentMovementService,
        private readonly ApprovalRequestService $approvalRequestService,
        private readonly ApprovalEligibilityService $approvalEligibilityService,
        private readonly ApprovalApprovableSyncService $approvalApprovableSyncService,
        private readonly PrintableDocumentService $printableDocumentService,
    ) {}

    public function index(Request $request)
    {
        $recordView = $request->string('record_view')->toString();

        $movements = EquipmentRepository::accessibleMovementQuery($request->user())
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();

                $query->where(function ($builder) use ($search) {
                    $builder->where('movement_number', 'like', "%{$search}%")
                        ->orWhereHas('equipment', function ($equipmentQuery) use ($search) {
                            $equipmentQuery->where('equipment_name', 'like', "%{$search}%")
                                ->orWhere('equipment_code', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('site_id'), function ($query) use ($request, $recordView) {
                $siteId = $request->integer('site_id');

                if ($recordView === 'arrival') {
                    $query->where('destination_site_id', $siteId);

                    return;
                }

                if ($recordView === 'dispatch') {
                    $query->where('source_site_id', $siteId);

                    return;
                }

                $query->where(function ($builder) use ($siteId) {
                    $builder->where('source_site_id', $siteId)
                        ->orWhere('destination_site_id', $siteId)
                        ->orWhere('site_id', $siteId);
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($request->filled('equipment_id'), fn ($query) => $query->where('equipment_id', $request->integer('equipment_id')))
            ->when($recordView === 'arrival', function ($query) {
                $query->whereNotNull('destination_site_id')
                    ->whereIn('status', [
                        EquipmentMovementStatus::Dispatched->value,
                        EquipmentMovementStatus::InTransit->value,
                        EquipmentMovementStatus::Completed->value,
                    ]);
            })
            ->latest('movement_date')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.equipment.movements.index', [
            'movements' => $movements,
            'recordView' => in_array($recordView, ['dispatch', 'arrival'], true) ? $recordView : 'all',
            'movementStatuses' => EquipmentMovementStatus::options(),
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'id')->all(),
            'equipmentOptions' => EquipmentRepository::accessibleQuery($request->user())->orderBy('equipment_name')->pluck('equipment_name', 'equipment.id')->all(),
        ]);
    }

    public function createDispatch(Request $request)
    {
        $selectedEquipment = null;

        if ($request->filled('equipment_id')) {
            $selectedEquipment = EquipmentRepository::accessibleFindOrFail($request->user(), $request->integer('equipment_id'));
        }

        return view('admin.equipment.dispatches.create', [
            'equipment' => $selectedEquipment,
            'defaultWorkflowId' => $this->defaultWorkflowId(),
            'equipmentOptions' => $this->equipmentOptions($request),
            'destinationSites' => $this->destinationSiteOptions(),
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'id')->all(),
            'stores' => $this->accessibleStores($request),
            'users' => User::query()->orderBy('name')->pluck('name', 'id')->all(),
            'imageCategoryOptions' => $this->imageCategoryOptions(),
            'imageFolderOptions' => $this->imageFolderOptions(),
            'defaultImageFolderId' => $this->defaultImageFolderId(),
            'conditionStatuses' => EquipmentCondition::options(),
            'equipmentStatuses' => EquipmentStatus::options(),
        ]);
    }

    public function storeDispatch(StoreEquipmentDispatchRecordRequest $request)
    {
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), $request->integer('equipment_id'));

        $movement = $this->equipmentMovementService->createTransferRequest(
            $equipment,
            [
                'workflow_id' => $request->integer('workflow_id'),
                'scenario' => 'transfer',
                'source_site_id' => $request->integer('source_site_id') ?: null,
                'source_store_id' => $request->integer('source_store_id') ?: null,
                'destination_site_id' => $request->integer('destination_site_id'),
                'destination_store_id' => $request->integer('destination_store_id') ?: null,
                'movement_date' => $request->date('dispatch_date')->toDateString(),
                'movement_time' => $request->string('dispatch_time')->toString(),
                'mileage_reading' => $request->input('mileage_reading'),
                'hour_meter_reading' => $request->input('hour_meter_reading'),
                'machine_condition' => $request->string('machine_condition')->toString(),
                'working_status' => $request->string('working_status')->toString(),
                'dispatched_by' => $request->integer('dispatched_by') ?: null,
                'approved_by' => $request->integer('approved_by') ?: null,
                'remarks' => $request->input('remarks'),
                'image_folder_id' => $request->integer('image_folder_id') ?: null,
                'image_category_id' => $request->integer('image_category_id') ?: null,
            ],
            $request->user(),
            $request->file('images', [])
        );

        activity()->causedBy($request->user())->performedOn($movement)->event('created')->log('Created equipment transfer request');

        return to_route('admin.equipment.movements.show', [$equipment, $movement])->withSuccess(__('Transfer request created and submitted for approval successfully.'));
    }

    private function destinationSiteOptions(): array
    {
        return Site::query()->active()->orderBy('site_name')->pluck('site_name', 'id')->all();
    }

    public function createArrival(Request $request)
    {
        $selectedEquipment = null;
        $selectedMovement = null;
        $selectedEquipmentId = $request->integer('equipment_id');
        $selectedSiteId = $request->integer('site_id');

        if ($selectedEquipmentId > 0) {
            $selectedMovement = $this->arrivalMovementQuery($request, $selectedEquipmentId)
                ->when($selectedSiteId > 0, fn ($query) => $query->where('destination_site_id', $selectedSiteId))
                ->first();
            $selectedEquipment = $selectedMovement?->equipment;
        }

        return view('admin.equipment.arrivals.create', [
            'selectedEquipment' => $selectedEquipment,
            'selectedMovement' => $selectedMovement,
            'equipmentOptions' => $this->receivableEquipmentOptions($request),
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'id')->all(),
            'stores' => $this->receivableStores(
                $request,
                $selectedMovement?->destination_site_id
                    ? [$selectedMovement->destination_site_id]
                    : ($selectedSiteId > 0 ? [$selectedSiteId] : null)
            ),
            'users' => User::query()->orderBy('name')->pluck('name', 'id')->all(),
            'imageCategoryOptions' => $this->imageCategoryOptions(),
            'imageFolderOptions' => $this->imageFolderOptions(),
            'defaultImageFolderId' => $this->defaultImageFolderId(),
            'conditionStatuses' => EquipmentCondition::options(),
            'equipmentStatuses' => EquipmentStatus::options(),
        ]);
    }

    public function storeArrival(StoreEquipmentArrivalRecordRequest $request)
    {
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), $request->integer('equipment_id'));
        $movement = $this->arrivalMovementQuery($request, $equipment->id)
            ->where('destination_site_id', $request->integer('site_id'))
            ->first();

        if (! $movement) {
            throw ValidationException::withMessages([
                'equipment_id' => __('No dispatched or in-transit transfer is available for the selected equipment and site.'),
            ]);
        }

        $movement = $this->equipmentMovementService->receive(
            $movement,
            [
                'received_at' => Carbon::parse(sprintf(
                    '%s %s',
                    $request->date('arrival_date')->toDateString(),
                    $request->string('arrival_time')->toString()
                ))->format('Y-m-d H:i:s'),
                'receipt_mileage_reading' => $request->input('receipt_mileage_reading'),
                'receipt_hour_meter_reading' => $request->input('receipt_hour_meter_reading'),
                'receipt_condition' => $request->string('receipt_condition')->toString(),
                'receipt_working_status' => $request->string('receipt_working_status')->toString(),
                'received_by' => $request->integer('received_by') ?: null,
                'approved_by' => $request->integer('approved_by') ?: null,
                'destination_store_id' => $request->filled('destination_store_id')
                    ? $request->integer('destination_store_id')
                    : null,
                'receipt_location' => $request->string('receipt_location')->toString(),
                'discrepancy_notes' => $request->input('discrepancy_notes'),
                'discrepancy_data' => $request->input('discrepancy_data'),
                'image_folder_id' => $request->integer('image_folder_id') ?: null,
                'image_category_id' => $request->integer('image_category_id') ?: null,
            ],
            $request->user(),
            $request->file('images', [])
        );

        activity()->causedBy($request->user())->performedOn($movement)->event('received')->log('Created arrival record');

        return to_route('admin.equipment.movements.show', [$equipment, $movement])->withSuccess(__('Arrival record created successfully.'));
    }

    public function store(StoreEquipmentMovementRequest $request, Equipment $equipment)
    {
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), $equipment->id);
        $movement = $this->equipmentMovementService->createDraft($equipment, $request->validated(), $request->user());

        activity()->causedBy($request->user())->performedOn($movement)->event('created')->log('Created equipment movement draft');

        return to_route('admin.equipment.movements.show', [$equipment, $movement])->withSuccess(__('Equipment movement draft created successfully.'));
    }

    public function show(Request $request, Equipment $equipment, EquipmentMovement $movement)
    {
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), $equipment->id);
        abort_unless((int) $movement->equipment_id === (int) $equipment->id, 404);

        $movement = $movement->loadMissing([
            'equipment.category',
            'equipment.assignedSite.project',
            'sourceSite.project',
            'destinationSite.project',
            'sourceStore.site',
            'destinationStore.site',
            'creator',
            'dispatcher',
            'receiver',
            'approver',
            'attachments.uploader',
            'approvalRequests.currentStep',
            'approvalRequests.actions.actor',
            'printableDocuments.logs.actor',
            'printableDocuments.archiveRecords',
            'digitalSignatures.signatureAttachment',
            'digitalSignatures.signer',
        ]);

        $recentHistory = EquipmentStatusHistory::query()
            ->where('equipment_id', $equipment->id)
            ->where('metadata->equipment_movement_id', $movement->id)
            ->latest('changed_at')
            ->get();

        $latestApprovalRequest = $movement->approvalRequests()
            ->with(['currentStep.role', 'currentStep.user', 'actions.actor'])
            ->latest('id')
            ->first();

        $canActOnCurrentStep = $latestApprovalRequest?->currentStep !== null
            && in_array($latestApprovalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)
            && $this->approvalEligibilityService->canActOnStep($request->user(), $latestApprovalRequest, $latestApprovalRequest->currentStep);


        return view('admin.equipment.movements.show', [
            'equipment' => $equipment,
            'movement' => $movement,
            'recentHistory' => $recentHistory,
            'activeApprovalRequest' => $latestApprovalRequest,
            'canApprove' => $canActOnCurrentStep,
            'canReject' => $canActOnCurrentStep && (bool) $latestApprovalRequest?->currentStep?->can_reject,
            'canReturn' => $canActOnCurrentStep && (bool) $latestApprovalRequest?->currentStep?->can_return,
            'canSubmit' => $request->user()->can('admin.equipment.movements.submit')
                && (int) $movement->created_by === (int) $request->user()->id
                && in_array($movement->status, [EquipmentMovementStatus::Draft, EquipmentMovementStatus::Returned], true),
            'canDispatch' => $request->user()->can('admin.equipment.movements.dispatch')
                && $movement->status === EquipmentMovementStatus::Approved
                && filled($movement->approved_at)
                && ($latestApprovalRequest === null || $latestApprovalRequest->status === ApprovalRequestStatus::Approved),
            'canReceive' => $this->canReceiveMovement($request, $movement),
            'canCancel' => $this->canCancelMovement($request, $movement),
            'imageCategoryOptions' => $this->imageCategoryOptions(),
            'imageFolderOptions' => $this->imageFolderOptions(),
            'defaultImageFolderId' => $this->defaultImageFolderId(),
            'receiptStoreOptions' => $this->receivableStores(
                $request,
                $movement->destination_site_id ? [$movement->destination_site_id] : null
            ),
            'printableTemplates' => $this->printableDocumentService->templatesFor($movement),
            'printableSourceType' => $this->printableDocumentService->sourceAlias($movement),
        ]);
    }

    public function submit(Request $request, Equipment $equipment, EquipmentMovement $movement)
    {
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), $equipment->id);
        abort_unless((int) $movement->equipment_id === (int) $equipment->id, 404);
        abort_unless((int) $movement->created_by === (int) $request->user()->id, 403);

        $movement = $this->equipmentMovementService->submitForApproval($movement, $request->user());

        activity()->causedBy($request->user())->performedOn($movement)->event('submitted')->log('Submitted equipment movement for approval');

        return to_route('admin.equipment.movements.show', [$equipment, $movement])->withSuccess(__('Equipment movement submitted for approval.'));
    }

    public function approve(ApprovalDecisionRequest $request, Equipment $equipment, EquipmentMovement $movement)
    {
        $movement = $this->accessibleMovement($request, $equipment, $movement);
        $approvalRequest = $this->activeApprovalRequest($movement);

        $approvalRequest = $this->approvalRequestService->approve(
            $approvalRequest,
            $request->user(),
            $request->validated('remarks'),
            $request
        );
        $this->approvalApprovableSyncService->syncAfterDecision($approvalRequest, (int) $request->user()->id, $request->validated('remarks'));

        activity()->causedBy($request->user())->performedOn($movement)->event('approved')->log('Approved equipment movement');

        return to_route('admin.equipment.movements.show', [$equipment, $movement])->withSuccess(__('Equipment movement approval recorded successfully.'));
    }

    public function reject(ApprovalDecisionRequest $request, Equipment $equipment, EquipmentMovement $movement)
    {
        $movement = $this->accessibleMovement($request, $equipment, $movement);
        $approvalRequest = $this->activeApprovalRequest($movement);

        $approvalRequest = $this->approvalRequestService->reject(
            $approvalRequest,
            $request->user(),
            (string) $request->validated('remarks'),
            $request
        );
        $this->approvalApprovableSyncService->syncAfterDecision($approvalRequest, (int) $request->user()->id, (string) $request->validated('remarks'));

        activity()->causedBy($request->user())->performedOn($movement)->event('rejected')->log('Rejected equipment movement');

        return to_route('admin.equipment.movements.show', [$equipment, $movement])->withSuccess(__('Equipment movement rejection recorded successfully.'));
    }

    public function returnToRequester(ApprovalDecisionRequest $request, Equipment $equipment, EquipmentMovement $movement)
    {
        $movement = $this->accessibleMovement($request, $equipment, $movement);
        $approvalRequest = $this->activeApprovalRequest($movement);

        $approvalRequest = $this->approvalRequestService->returnForRevision(
            $approvalRequest,
            $request->user(),
            (string) $request->validated('remarks'),
            $request
        );
        $this->approvalApprovableSyncService->syncAfterDecision($approvalRequest, (int) $request->user()->id, (string) $request->validated('remarks'));

        activity()->causedBy($request->user())->performedOn($movement)->event('returned')->log('Returned equipment movement for revision');

        return to_route('admin.equipment.movements.show', [$equipment, $movement])->withSuccess(__('Equipment movement returned to the requester successfully.'));
    }

    public function receive(ReceiveEquipmentMovementRequest $request, Equipment $equipment, EquipmentMovement $movement)
    {
        $movement = $this->accessibleMovement($request, $equipment, $movement);
        abort_unless($this->canReceiveMovement($request, $movement), 403);
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), $equipment->id);

        $movement = $this->equipmentMovementService->receive(
            $movement,
            $request->validated(),
            $request->user(),
            $request->file('images', [])
        );

        activity()->causedBy($request->user())->performedOn($movement)->event('received')->log('Received equipment movement');

        return to_route('admin.equipment.movements.show', [$equipment, $movement])->withSuccess(__('Equipment arrival recorded successfully.'));
    }

    public function dispatch(Request $request, Equipment $equipment, EquipmentMovement $movement)
    {
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), $equipment->id);
        abort_unless((int) $movement->equipment_id === (int) $equipment->id, 404);

        $movement = $this->equipmentMovementService->dispatch($movement, $request->user());

        activity()->causedBy($request->user())->performedOn($movement)->event('dispatched')->log('Dispatched equipment movement');

        return to_route('admin.equipment.movements.show', [$equipment, $movement])->withSuccess(__('Equipment dispatched successfully.'));
    }

    public function cancel(Request $request, Equipment $equipment, EquipmentMovement $movement)
    {
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), $equipment->id);
        abort_unless((int) $movement->equipment_id === (int) $equipment->id, 404);
        abort_unless($this->canCancelMovement($request, $movement), 403);

        $movement = $this->equipmentMovementService->cancel(
            $movement,
            $request->user(),
            $request->string('remarks')->toString() ?: null
        );

        activity()->causedBy($request->user())->performedOn($movement)->event('cancelled')->log('Cancelled equipment movement');

        return to_route('admin.equipment.movements.show', [$equipment, $movement])->withSuccess(__('Equipment movement cancelled successfully.'));
    }

    public function print(Request $request, Equipment $equipment, EquipmentMovement $movement)
    {
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), $equipment->id);
        abort_unless((int) $movement->equipment_id === (int) $equipment->id, 404);
        $template = $request->string('template')->toString() === 'equipment_movement_arrival'
            ? 'equipment_movement_arrival'
            : 'equipment_movement_dispatch';

        return $this->printableDocumentService->stream(
            $movement,
            $template,
            $request->user(),
            $request
        );
    }

    private function equipmentOptions(Request $request): array
    {
        return EquipmentRepository::accessibleQuery($request->user())
            ->orderBy('equipment_name')
            ->get()
            ->mapWithKeys(fn (Equipment $equipment): array => [
                $equipment->id => trim($equipment->equipment_name.' ('.$equipment->equipment_code.')'),
            ])
            ->all();
    }

    private function defaultWorkflowId(): ?int
    {
        return ApprovalWorkflow::query()
            ->where('is_active', true)
            ->where('applies_to_type', EquipmentMovement::class)
            ->orderBy('name')
            ->value('id');
    }

    private function arrivalMovementQuery(Request $request, int $equipmentId)
    {
        return $this->receivableMovementQuery($request)
            ->where('equipment_id', $equipmentId)
            ->latest('movement_date')
            ->latest('id');
    }

    private function receivableMovementQuery(Request $request)
    {
        $query = EquipmentRepository::accessibleMovementQuery($request->user())
            ->whereNotNull('destination_site_id')
            ->whereIn('status', [EquipmentMovementStatus::Dispatched->value, EquipmentMovementStatus::InTransit->value]);

        if ($request->user()->isSuperAdministrator()) {
            return $query;
        }

        return $query->whereIn(
            'destination_site_id',
            SiteRepository::accessibleQuery($request->user())->select('sites.id')
        );
    }

    private function canReceiveMovement(Request $request, EquipmentMovement $movement): bool
    {
        if (! $request->user()->can('admin.equipment.movements.receive')) {
            return false;
        }

        if (! in_array($movement->status, [EquipmentMovementStatus::Dispatched, EquipmentMovementStatus::InTransit], true)) {
            return false;
        }

        if ($request->user()->isSuperAdministrator()) {
            return true;
        }

        return filled($movement->destination_site_id)
            && SiteRepository::accessibleQuery($request->user())
                ->whereKey($movement->destination_site_id)
                ->exists();
    }

    private function canCancelMovement(Request $request, EquipmentMovement $movement): bool
    {
        $user = $request->user();

        if (! $user->can('admin.equipment.movements.cancel')) {
            return false;
        }

        $isOwner = (int) $movement->created_by === (int) $user->id;
        $isPrivileged = $user->isSuperAdministrator() || $user->hasRole(ConstructionRole::InventoryManager->value);

        if (! $isOwner && ! $isPrivileged) {
            return false;
        }

        if ($movement->status === EquipmentMovementStatus::Approved) {
            return blank($movement->dispatched_by) && blank($movement->received_at);
        }

        return in_array($movement->status, [
            EquipmentMovementStatus::Draft,
            EquipmentMovementStatus::PendingApproval,
            EquipmentMovementStatus::Returned,
        ], true);
    }

    private function accessibleMovement(Request $request, Equipment $equipment, EquipmentMovement $movement): EquipmentMovement
    {
        $equipment = EquipmentRepository::accessibleFindOrFail($request->user(), $equipment->id);
        abort_unless((int) $movement->equipment_id === (int) $equipment->id, 404);

        return EquipmentRepository::accessibleMovementQuery($request->user())
            ->with(['approvalRequests.currentStep.role', 'approvalRequests.currentStep.user'])
            ->findOrFail($movement->id);
    }

    private function activeApprovalRequest(EquipmentMovement $movement): ApprovalRequest
    {
        return $movement->approvalRequests()
            ->with(['currentStep.role', 'currentStep.user'])
            ->whereIn('status', [ApprovalRequestStatus::Submitted->value, ApprovalRequestStatus::InProgress->value])
            ->latest('id')
            ->firstOrFail();
    }

    private function accessibleStores(Request $request): array
    {
        return SiteStore::query()
            ->with('site')
            ->whereIn('site_id', array_keys(SiteRepository::accessibleQuery($request->user())->pluck('site_name', 'sites.id')->all()) ?: [0])
            ->orderBy('store_name')
            ->get()
            ->mapWithKeys(fn (SiteStore $store) => [$store->id => "{$store->store_name} ({$store->site?->site_name})"])
            ->all();
    }

    private function receivableStores(Request $request, ?array $siteIds = null): array
    {
        $resolvedSiteIds = $siteIds !== null
            ? array_values(array_filter(array_map('intval', $siteIds)))
            : array_keys(SiteRepository::accessibleQuery($request->user())->pluck('site_name', 'sites.id')->all());

        return SiteStore::query()
            ->with('site')
            ->whereIn('site_id', $resolvedSiteIds ?: [0])
            ->orderBy('store_name')
            ->get()
            ->mapWithKeys(fn (SiteStore $store) => [$store->id => "{$store->store_name} ({$store->site?->site_name})"])
            ->all();
    }

    private function receivableEquipmentOptions(Request $request): array
    {
        return $this->receivableMovementQuery($request)
            ->get()
            ->pluck('equipment')
            ->filter()
            ->unique('id')
            ->sortBy('equipment_name')
            ->mapWithKeys(fn (Equipment $equipment): array => [
                $equipment->id => trim($equipment->equipment_name.' ('.$equipment->equipment_code.')'),
            ])
            ->all();
    }

    private function imageCategoryOptions(): array
    {
        return MediaCategory::query()
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();
    }

    private function imageFolderOptions(): array
    {
        $folders = [];
        $parents = MediaFolder::query()
            ->with(['children' => fn ($query) => $query->whereNull('deleted_at')->orderBy('name')])
            ->whereNull('deleted_at')
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get();

        foreach ($parents as $parent) {
            $folders[$parent->id] = $parent->name;

            foreach ($parent->children as $child) {
                $folders[$child->id] = '— '.$child->name;
            }
        }

        return $folders;
    }

    private function defaultImageFolderId(): ?int
    {
        return MediaFolder::query()
            ->whereNull('deleted_at')
            ->where('slug', 'equipment')
            ->value('id');
    }
}
