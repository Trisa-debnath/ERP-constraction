<?php

namespace App\Http\Controllers\Backend\Inventory;

use App\DataTables\InventoryStockAdjustmentDataTable;
use App\Enums\ApprovalDecision;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Inventory\StockAdjustmentDecisionRequest;
use App\Http\Requests\Backend\Inventory\StockAdjustmentRequest;
use App\Models\Material;
use App\Models\SiteStore;
use App\Models\StockAdjustment;
use App\Modules\Inventory\Services\StockAdjustmentService;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;

class StockAdjustmentController extends Controller
{
    public function __construct(private readonly StockAdjustmentService $stockAdjustmentService) {}

    public function index(Request $request, InventoryStockAdjustmentDataTable $dataTable)
    {
        return $dataTable->render('admin.inventory.adjustments.index', [
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'sites.id')->all(),
            'statuses' => ApprovalDecision::options(),
        ]);
    }

    public function create(Request $request)
    {
        $siteIds = SiteRepository::accessibleQuery($request->user())->pluck('sites.id')->all();

        return view('admin.inventory.adjustments.create', [
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'sites.id')->all(),
            'stores' => SiteStore::query()->whereIn('site_id', $siteIds ?: [0])->orderBy('store_name')->get()->mapWithKeys(fn (SiteStore $store) => [
                $store->id => "{$store->store_name} ({$store->store_code})",
            ])->all(),
            'materials' => Material::query()->active()->orderBy('material_name')->get()->mapWithKeys(fn (Material $material) => [
                $material->id => "{$material->material_name} ({$material->material_code})",
            ])->all(),
        ]);
    }

    public function store(StockAdjustmentRequest $request)
    {
        $this->ensureAccessibleSiteAndStore($request->user(), (int) $request->integer('site_id'), (int) $request->integer('store_id'));

        $adjustment = $this->stockAdjustmentService->create($request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($adjustment)->event('created')->log('Created stock adjustment request');

        return to_route('admin.stock-adjustments.show', $adjustment)->withSuccess(__('Stock adjustment submitted for approval.'));
    }

    public function show(Request $request, StockAdjustment $stockAdjustment)
    {
        $adjustment = $this->accessibleAdjustment($request, $stockAdjustment)->loadMissing([
            'site.project',
            'store',
            'requester',
            'approver',
            'items.material.category',
            'items.material.unit',
        ]);

        return view('admin.inventory.adjustments.show', [
            'adjustment' => $adjustment,
            'statuses' => ApprovalDecision::options(),
        ]);
    }

    public function approve(StockAdjustmentDecisionRequest $request, StockAdjustment $stockAdjustment)
    {
        $adjustment = $this->accessibleAdjustment($request, $stockAdjustment);
        $adjustment = $this->stockAdjustmentService->approve($adjustment, (int) $request->user()->id, $request->validated('remarks'));

        activity()->causedBy($request->user())->performedOn($adjustment)->event('approved')->log('Approved stock adjustment');

        return back()->withSuccess(__('Stock adjustment approved and posted to the ledger.'));
    }

    public function reject(StockAdjustmentDecisionRequest $request, StockAdjustment $stockAdjustment)
    {
        $adjustment = $this->accessibleAdjustment($request, $stockAdjustment);
        $adjustment = $this->stockAdjustmentService->reject($adjustment, (int) $request->user()->id, $request->validated('remarks'));

        activity()->causedBy($request->user())->performedOn($adjustment)->event('rejected')->log('Rejected stock adjustment');

        return back()->withSuccess(__('Stock adjustment rejected.'));
    }

    private function accessibleAdjustment(Request $request, StockAdjustment $stockAdjustment): StockAdjustment
    {
        $siteIds = SiteRepository::accessibleQuery($request->user())->pluck('sites.id')->all();

        return StockAdjustment::query()
            ->whereIn('site_id', $siteIds ?: [0])
            ->findOrFail($stockAdjustment->id);
    }

    private function ensureAccessibleSiteAndStore($user, int $siteId, int $storeId): void
    {
        SiteRepository::accessibleFindOrFail($user, $siteId);

        SiteStore::query()
            ->where('id', $storeId)
            ->where('site_id', $siteId)
            ->firstOrFail();
    }
}
