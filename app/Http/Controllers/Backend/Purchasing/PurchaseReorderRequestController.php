<?php

namespace App\Http\Controllers\Backend\Purchasing;

use App\DataTables\PurchaseReorderDataTable;
use App\Enums\PurchaseRequestStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Purchasing\PurchaseReorderRequestFormRequest;
use App\Models\Material;
use App\Models\PurchaseReorderRequest;
use App\Models\SiteStore;
use App\Models\StockAlert;
use App\Models\Supplier;
use App\Modules\Documents\Services\PrintableDocumentService;
use App\Modules\Purchasing\Services\PurchaseReorderService;
use App\Repositories\SiteRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PurchaseReorderRequestController extends Controller
{
    public function __construct(
        private readonly PurchaseReorderService $purchaseReorderService,
        private readonly PrintableDocumentService $printableDocumentService,
    ) {}

    public function index(Request $request, PurchaseReorderDataTable $dataTable)
    {
        return $dataTable->render('admin.purchasing.reorders.index', [
            'statuses' => PurchaseRequestStatus::options(),
            'sites' => $this->accessibleSites($request->user()),
        ]);
    }

    public function create(Request $request)
    {
        $prefillItems = [];
        $selectedSiteId = old('site_id');
        $selectedStoreId = old('store_id');

        if ($request->filled('alert')) {
            $alert = StockAlert::query()->with(['material', 'store'])->findOrFail((int) $request->integer('alert'));
            SiteRepository::accessibleFindOrFail($request->user(), (int) $alert->site_id);

            $prefillItems[] = [
                'material_id' => $alert->material_id,
                'requested_quantity' => max((float) ($alert->threshold_quantity ?? 0) - (float) $alert->quantity_on_hand, 0),
                'estimated_unit_cost' => $alert->material?->purchase_cost,
                'supplier_id' => null,
                'remarks' => __('Generated from stock alert :alert', ['alert' => $alert->id]),
            ];
            $selectedSiteId = $alert->site_id;
            $selectedStoreId = $alert->store_id;
        }

        return view('admin.purchasing.reorders.create', [
            'purchaseRequest' => new PurchaseReorderRequest(['status' => PurchaseRequestStatus::Draft]),
            'sites' => $this->accessibleSites($request->user()),
            'stores' => $this->accessibleStores($request->user()),
            'materials' => $this->materials(),
            'suppliers' => $this->suppliers(),
            'prefillItems' => old('items', $prefillItems ?: [['material_id' => '', 'requested_quantity' => '', 'estimated_unit_cost' => '', 'supplier_id' => '', 'remarks' => '']]),
            'selectedSiteId' => $selectedSiteId,
            'selectedStoreId' => $selectedStoreId,
        ]);
    }

    public function store(PurchaseReorderRequestFormRequest $request)
    {
        $this->ensureAccessibleSiteAndStore($request->user(), (int) $request->integer('site_id'), (int) $request->integer('store_id'));

        $purchaseRequest = $this->purchaseReorderService->create($request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($purchaseRequest)->event('created')->log('Created purchase reorder request');

        return to_route('admin.purchasing.reorders.show', $purchaseRequest)->withSuccess(__('Purchase reorder request saved as draft.'));
    }

    public function show(Request $request, PurchaseReorderRequest $purchaseReorderRequest)
    {
        $purchaseRequest = $this->findAccessible($request, $purchaseReorderRequest)->loadMissing([
            'site.project',
            'store',
            'supplier',
            'requester',
            'authorizer',
            'items.material.unit',
            'items.supplier',
            'receipts.supplier',
            'receipts.receiver',
            'approvalRequests.currentStep',
            'printableDocuments.logs.actor',
            'printableDocuments.archiveRecords',
            'digitalSignatures.signatureAttachment',
            'digitalSignatures.signer',
        ]);

        return view('admin.purchasing.reorders.show', [
            'purchaseRequest' => $purchaseRequest,
            'canEdit' => (int) $purchaseRequest->requested_by === (int) $request->user()->id
                && $purchaseRequest->status === PurchaseRequestStatus::Draft,
            'printableTemplates' => $this->printableDocumentService->templatesFor($purchaseRequest),
            'printableSourceType' => $this->printableDocumentService->sourceAlias($purchaseRequest),
        ]);
    }

    public function edit(Request $request, PurchaseReorderRequest $purchaseReorderRequest)
    {
        $purchaseRequest = $this->findAccessible($request, $purchaseReorderRequest);
        abort_unless((int) $purchaseRequest->requested_by === (int) $request->user()->id, 403);
        abort_unless($purchaseRequest->status === PurchaseRequestStatus::Draft, 403);

        return view('admin.purchasing.reorders.edit', [
            'purchaseRequest' => $purchaseRequest->loadMissing(['supplier', 'items.material', 'items.supplier']),
            'sites' => $this->accessibleSites($request->user()),
            'stores' => $this->accessibleStores($request->user()),
            'materials' => $this->materials(),
            'suppliers' => $this->suppliers(),
            'prefillItems' => old('items', $purchaseRequest->items->map(fn ($item) => [
                'material_id' => $item->material_id,
                'requested_quantity' => $item->requested_quantity,
                'estimated_unit_cost' => $item->estimated_unit_cost,
                'supplier_id' => $item->supplier_id,
                'remarks' => $item->remarks,
            ])->all()),
            'selectedSiteId' => old('site_id', $purchaseRequest->site_id),
            'selectedStoreId' => old('store_id', $purchaseRequest->store_id),
        ]);
    }

    public function update(PurchaseReorderRequestFormRequest $request, PurchaseReorderRequest $purchaseReorderRequest)
    {
        $purchaseRequest = $this->findAccessible($request, $purchaseReorderRequest);
        abort_unless((int) $purchaseRequest->requested_by === (int) $request->user()->id, 403);

        $this->ensureAccessibleSiteAndStore($request->user(), (int) $request->integer('site_id'), (int) $request->integer('store_id'));

        $purchaseRequest = $this->purchaseReorderService->updateDraft($purchaseRequest, $request->validated());

        activity()->causedBy($request->user())->performedOn($purchaseRequest)->event('updated')->log('Updated purchase reorder request');

        return to_route('admin.purchasing.reorders.show', $purchaseRequest)->withSuccess(__('Purchase reorder request updated successfully.'));
    }

    public function submit(Request $request, PurchaseReorderRequest $purchaseReorderRequest)
    {
        $purchaseRequest = $this->findAccessible($request, $purchaseReorderRequest);
        abort_unless((int) $purchaseRequest->requested_by === (int) $request->user()->id, 403);

        $purchaseRequest = $this->purchaseReorderService->submitForAuthorization($purchaseRequest, $request->user());

        activity()->causedBy($request->user())->performedOn($purchaseRequest)->event('submitted')->log('Submitted purchase reorder request');

        return to_route('admin.purchasing.reorders.show', $purchaseRequest)->withSuccess(__('Purchase reorder request submitted for authorization.'));
    }

    public function print(Request $request, PurchaseReorderRequest $purchaseReorderRequest)
    {
        $purchaseRequest = $this->findAccessible($request, $purchaseReorderRequest);

        return $this->printableDocumentService->stream(
            $purchaseRequest,
            'purchase_reorder_request',
            $request->user(),
            $request
        );
    }

    private function queryForUser(Request $request): Builder
    {
        $siteIds = array_keys($this->accessibleSites($request->user()));

        return PurchaseReorderRequest::query()->whereIn('site_id', $siteIds ?: [0]);
    }

    private function findAccessible(Request $request, PurchaseReorderRequest $purchaseReorderRequest): PurchaseReorderRequest
    {
        return $this->queryForUser($request)->findOrFail($purchaseReorderRequest->id);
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

    private function suppliers(): array
    {
        return Supplier::query()->orderBy('supplier_name')->get()->mapWithKeys(fn (Supplier $supplier) => [
            $supplier->id => "{$supplier->supplier_name} ({$supplier->supplier_code})",
        ])->all();
    }

    private function ensureAccessibleSiteAndStore($user, int $siteId, int $storeId): void
    {
        SiteRepository::accessibleFindOrFail($user, $siteId);

        SiteStore::query()->where('id', $storeId)->where('site_id', $siteId)->firstOrFail();
    }
}
