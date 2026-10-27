<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\MaterialTransferDataTable;
use App\Enums\ApprovalRequestStatus;
use App\Enums\ConstructionRole;
use App\Enums\MaterialTransferStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\MaterialTransfers\MaterialTransferApprovalRequest;
use App\Http\Requests\Backend\MaterialTransfers\MaterialTransferDispatchRequest;
use App\Http\Requests\Backend\MaterialTransfers\MaterialTransferDraftRequest;
use App\Http\Requests\Backend\MaterialTransfers\MaterialTransferReceiveRequest;
use App\Http\Requests\Backend\MaterialTransfers\MaterialTransferRejectRequest;
use App\Models\MediaCategory;
use App\Models\MediaFolder;
use App\Models\Material;
use App\Models\MaterialTransfer;
use App\Models\MaterialTransferItem;
use App\Models\Site;
use App\Models\SiteStore;
use App\Models\User;
use App\Modules\Approvals\Services\ApprovalEligibilityService;
use App\Modules\MaterialTransfers\Services\MaterialTransferService;
use App\Repositories\SiteRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class MaterialTransferController extends Controller
{
    public function __construct(
        private readonly ApprovalEligibilityService $approvalEligibilityService,
        private readonly MaterialTransferService $materialTransferService,
    ) {}

    public function index(Request $request, MaterialTransferDataTable $dataTable)
    {
        return $dataTable->render('admin.material-transfers.index', [
            'statuses' => MaterialTransferStatus::options(),
            'sites' => $this->accessibleSites($request->user()),
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.material-transfers.create', [
            'transfer' => new MaterialTransfer(['status' => MaterialTransferStatus::Draft]),
            'sites' => $this->accessibleSites($request->user()),
            'destinationSites' => $this->destinationSiteOptions(),
            'stores' => $this->accessibleStores($request->user()),
            'materials' => $this->materials(),
            'prefillItems' => old('items', [['material_id' => '', 'quantity_requested' => '', 'remarks' => '']]),
        ]);
    }

    public function store(MaterialTransferDraftRequest $request)
    {
        $this->ensureAccessibleSitesAndStores(
            $request->user(),
            (int) $request->integer('source_site_id'),
            (int) $request->integer('source_store_id'),
            (int) $request->integer('destination_site_id'),
            (int) $request->integer('destination_store_id'),
        );

        $transfer = $this->materialTransferService->create($request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($transfer)->event('created')->log('Created material transfer request');

        return to_route('admin.material-transfers.show', $transfer)->withSuccess(__('Material transfer saved as draft.'));
    }

    public function show(Request $request, MaterialTransfer $materialTransfer)
    {
        $transfer = $this->findAccessible($request, $materialTransfer)->loadMissing([
            'sourceSite.project',
            'sourceStore',
            'destinationSite.project',
            'destinationStore',
            'requester',
            'approver',
            'rejector',
            'dispatcher',
            'receiver',
            'completer',
            'items.material.unit',
            'events.actor',
            'attachments.uploader',
            'approvalRequests.currentStep.role',
            'approvalRequests.currentStep.user',
        ]);

        $activeApprovalRequest = $transfer->approvalRequests()
            ->with(['currentStep.role', 'currentStep.user'])
            ->whereIn('status', [ApprovalRequestStatus::Submitted->value, ApprovalRequestStatus::InProgress->value])
            ->latest('id')
            ->first();

        $accessibleSiteIds = array_keys($this->accessibleSites($request->user()));
        $hasApprovedSiteAccess = in_array($transfer->source_site_id, $accessibleSiteIds);
        $hasReceivedSiteAccess = in_array($transfer->destination_site_id, $accessibleSiteIds);

        return view('admin.material-transfers.show', [
            'transfer' => $transfer,
            'activeApprovalRequest' => $activeApprovalRequest,
            'evidenceCategoryOptions' => MediaCategory::query()
                ->whereNull('deleted_at')
                ->orderBy('name')
                ->pluck('name', 'id')
                ->all(),
            'evidenceFolderOptions' => $this->evidenceFolderOptions(),
            'defaultEvidenceFolderId' => MediaFolder::query()
                ->whereNull('deleted_at')
                ->where('slug', 'material')
                ->value('id'),
            'canEdit' => $this->canEditTransfer($request->user(), $transfer),
            'canApprove' => $hasApprovedSiteAccess && $this->materialTransferService->canApproveTransfer($request->user(), $transfer, $activeApprovalRequest),
            'canCancel' => $this->canCancelTransfer($request->user(), $transfer),
            'canDispatch' => auth()->user()->can('admin.material-transfers.dispatch')
                && $this->materialTransferService->canDispatchTransfer($request->user(), $transfer),
            'canReceive' => $hasReceivedSiteAccess && auth()->user()->can('admin.material-transfers.receive')
                && in_array($transfer->status, [MaterialTransferStatus::InTransit, MaterialTransferStatus::PartiallyReceived, MaterialTransferStatus::Received], true)
                && $transfer->hasOutstandingTransit(),
            'canClose' => auth()->user()->can('admin.material-transfers.close')
                && $transfer->status === MaterialTransferStatus::Received,
        ]);
    }

    public function edit(Request $request, MaterialTransfer $materialTransfer)
    {
        $transfer = $this->findAccessible($request, $materialTransfer);
        abort_unless($this->canEditTransfer($request->user(), $transfer), 403);

        return view('admin.material-transfers.edit', [
            'transfer' => $transfer->loadMissing(['items.material']),
            'sites' => $this->accessibleSites($request->user()),
            'destinationSites' => $this->destinationSiteOptions(),
            'stores' => $this->accessibleStores($request->user()),
            'materials' => $this->materials(),
            'prefillItems' => old('items', $transfer->items->map(fn (MaterialTransferItem $item) => [
                'material_id' => $item->material_id,
                'quantity_requested' => $item->quantity_requested,
                'remarks' => $item->remarks,
            ])->all()),
        ]);
    }

    public function update(MaterialTransferDraftRequest $request, MaterialTransfer $materialTransfer)
    {
        $transfer = $this->findAccessible($request, $materialTransfer);
        abort_unless($this->canEditTransfer($request->user(), $transfer), 403);

        $this->ensureAccessibleSitesAndStores(
            $request->user(),
            (int) $request->integer('source_site_id'),
            (int) $request->integer('source_store_id'),
            (int) $request->integer('destination_site_id'),
            (int) $request->integer('destination_store_id'),
        );

        $transfer = $this->materialTransferService->updateDraft($transfer, $request->validated());

        activity()->causedBy($request->user())->performedOn($transfer)->event('updated')->log('Updated material transfer request');

        return to_route('admin.material-transfers.show', $transfer)->withSuccess(__('Material transfer updated successfully.'));
    }

    public function submit(Request $request, MaterialTransfer $materialTransfer)
    {
        $transfer = $this->findAccessible($request, $materialTransfer);
        abort_unless($this->canEditTransfer($request->user(), $transfer), 403);

        $transfer = $this->materialTransferService->submitForApproval($transfer, $request->user());

        activity()->causedBy($request->user())->performedOn($transfer)->event('submitted')->log('Submitted material transfer request');

        return to_route('admin.material-transfers.show', $transfer)->withSuccess(__('Material transfer submitted for approval.'));
    }

    public function approve(MaterialTransferApprovalRequest $request, MaterialTransfer $materialTransfer)
    {
        $transfer = $this->findAccessible($request, $materialTransfer);
        $transfer = $this->materialTransferService->approve($transfer, $request->validated(), $request->user());

        activity()->causedBy($request->user())->performedOn($transfer)->event('approved')->log('Approved material transfer request');

        return to_route('admin.material-transfers.show', $transfer)->withSuccess(__('Material transfer approval recorded successfully.'));
    }

    public function reject(MaterialTransferRejectRequest $request, MaterialTransfer $materialTransfer)
    {
        $transfer = $this->findAccessible($request, $materialTransfer);
        $transfer = $this->materialTransferService->reject($transfer, $request->user(), (string) $request->validated('remarks'));

        activity()->causedBy($request->user())->performedOn($transfer)->event('rejected')->log('Rejected material transfer request');

        return to_route('admin.material-transfers.show', $transfer)->withSuccess(__('Material transfer rejection recorded successfully.'));
    }

    public function dispatch(MaterialTransferDispatchRequest $request, MaterialTransfer $materialTransfer)
    {
        $transfer = $this->findAccessible($request, $materialTransfer);
        $transfer = $this->materialTransferService->dispatch($transfer, $request->validated(), $request->user());

        activity()->causedBy($request->user())->performedOn($transfer)->event('dispatched')->log('Dispatched material transfer quantities');

        return to_route('admin.material-transfers.show', $transfer)->withSuccess(__('Transfer dispatch posted successfully.'));
    }

    public function receive(MaterialTransferReceiveRequest $request, MaterialTransfer $materialTransfer)
    {
        $transfer = $this->findAccessible($request, $materialTransfer);
        $transfer = $this->materialTransferService->receive(
            $transfer,
            $request->validated(),
            $request->user(),
            $request->file('evidence_files', [])
        );

        activity()->causedBy($request->user())->performedOn($transfer)->event('received')->log('Received material transfer quantities');

        return to_route('admin.material-transfers.show', $transfer)->withSuccess(__('Transfer receipt posted successfully.'));
    }

    public function close(Request $request, MaterialTransfer $materialTransfer)
    {
        $transfer = $this->findAccessible($request, $materialTransfer);
        $transfer = $this->materialTransferService->close($transfer, $request->user(), $request->string('remarks')->toString() ?: null);

        activity()->causedBy($request->user())->performedOn($transfer)->event('completed')->log('Completed material transfer');

        return to_route('admin.material-transfers.show', $transfer)->withSuccess(__('Material transfer completed successfully.'));
    }

    public function cancel(Request $request, MaterialTransfer $materialTransfer)
    {
        $transfer = $this->findAccessible($request, $materialTransfer);
        abort_unless($this->canCancelTransfer($request->user(), $transfer), 403);

        $transfer = $this->materialTransferService->cancel($transfer, $request->user(), $request->string('remarks')->toString() ?: null);

        activity()->causedBy($request->user())->performedOn($transfer)->event('cancelled')->log('Cancelled material transfer');

        return to_route('admin.material-transfers.show', $transfer)->withSuccess(__('Material transfer cancelled successfully.'));
    }

    private function queryForUser(Request $request): Builder
    {
        $user = $request->user();
        $siteIds = array_keys($this->accessibleSites($user));
        $visibleApprovalRequests = $this->approvalEligibilityService
            ->visibleQuery($user)
            ->where('approvable_type', MaterialTransfer::class)
            ->select('approval_instances.id');

        return MaterialTransfer::query()->where(function (Builder $builder) use ($siteIds, $visibleApprovalRequests) {
            $builder->whereIn('source_site_id', $siteIds ?: [0])
                ->orWhereIn('destination_site_id', $siteIds ?: [0])
                ->orWhereHas('approvalRequests', fn (Builder $approvalQuery) => $approvalQuery->whereIn('approval_instances.id', $visibleApprovalRequests));
        });
    }

    private function findAccessible(Request $request, MaterialTransfer $materialTransfer): MaterialTransfer
    {
        return $this->queryForUser($request)->findOrFail($materialTransfer->id);
    }

    private function canEditTransfer(User $user, MaterialTransfer $transfer): bool
    {
        if (! in_array($transfer->status, [MaterialTransferStatus::Draft, MaterialTransferStatus::Rejected], true)) {
            return false;
        }

        return $user->isSuperAdministrator()
            || $user->hasRole(ConstructionRole::InventoryManager->value)
            || (int) $transfer->requested_by === (int) $user->id;
    }

    private function canCancelTransfer(User $user, MaterialTransfer $transfer): bool
    {
        if (! in_array($transfer->status, [MaterialTransferStatus::Draft, MaterialTransferStatus::Pending, MaterialTransferStatus::Rejected, MaterialTransferStatus::Approved], true)) {
            return false;
        }

        if ($transfer->hasAnyDispatch()) {
            return false;
        }

        return $user->isSuperAdministrator()
            || $user->hasRole(ConstructionRole::InventoryManager->value)
            || (int) $transfer->requested_by === (int) $user->id;
    }

    private function accessibleSites($user): array
    {
        return SiteRepository::accessibleQuery($user)->orderBy('site_name')->pluck('site_name', 'sites.id')->all();
    }

    private function destinationSiteOptions(): array
    {
        return Site::query()->active()->orderBy('site_name')->pluck('site_name', 'id')->all();
    }

    private function evidenceFolderOptions(): array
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

    private function accessibleStores($user): array
    {
        return SiteStore::query()
            ->whereIn('site_id', array_keys($this->accessibleSites($user)) ?: [0])
            ->orderBy('store_name')
            ->get()
            ->mapWithKeys(fn (SiteStore $store) => [$store->id => "{$store->store_name} ({$store->site?->site_name})"])
            ->all();
    }

    private function materials(): array
    {
        return Material::query()
            ->active()
            ->orderBy('material_name')
            ->get()
            ->mapWithKeys(fn (Material $material) => [$material->id => "{$material->material_name} ({$material->material_code})"])
            ->all();
    }

    private function ensureAccessibleSitesAndStores($user, int $sourceSiteId, int $sourceStoreId, int $destinationSiteId, int $destinationStoreId): void
    {
        SiteRepository::accessibleFindOrFail($user, $sourceSiteId);
        Site::query()->active()->findOrFail($destinationSiteId);

        SiteStore::query()->whereKey($sourceStoreId)->where('site_id', $sourceSiteId)->firstOrFail();
        SiteStore::query()->whereKey($destinationStoreId)->where('site_id', $destinationSiteId)->firstOrFail();
    }
}
