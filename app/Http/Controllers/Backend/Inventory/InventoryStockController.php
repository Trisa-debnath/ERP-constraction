<?php

namespace App\Http\Controllers\Backend\Inventory;

use App\DataTables\InventoryStockDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Inventory\OpeningBalanceRequest;
use App\Models\Employee;
use App\Models\Material;
use App\Models\SiteMaterialStock;
use App\Models\SiteStore;
use App\Models\Supplier;
use App\Modules\Inventory\Services\InventoryLedgerService;
use App\Repositories\SiteRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class InventoryStockController extends Controller
{
    public function __construct(private readonly InventoryLedgerService $inventoryLedgerService) {}

    public function index(Request $request, InventoryStockDataTable $dataTable)
    {
        $stockSummaryQuery = $this->accessibleStockQuery($request);

        return $dataTable->render('admin.inventory.stocks.index', [
            'sites' => $this->accessibleSites($request->user()),
            'stores' => $this->accessibleStores($request->user()),
            'summary' => [
                'total_items' => (clone $stockSummaryQuery)->count(),
                'low_count' => (clone $stockSummaryQuery)->whereColumn('quantity_on_hand', '<=', 'reorder_level')->where('reorder_level', '>', 0)->count(),
                'out_count' => (clone $stockSummaryQuery)->where('quantity_on_hand', '<=', 0)->count(),
                'excess_count' => (clone $stockSummaryQuery)->whereNotNull('maximum_stock_level')->whereColumn('quantity_on_hand', '>', 'maximum_stock_level')->count(),
            ],
        ]);
    }

    public function createOpeningBalance(Request $request)
    {
        $selectedSiteId = (int) old('site_id', $request->query('site_id'));

        return view('admin.inventory.stocks.opening-balance', [
            'sites' => $this->accessibleSites($request->user()),
            'stores' => $this->accessibleStores($request->user(), $selectedSiteId > 0 ? $selectedSiteId : null),
            'materials' => Material::query()->active()->orderBy('material_name')->get()->mapWithKeys(fn (Material $material) => [
                $material->id => "{$material->material_name} ({$material->material_code})",
            ])->all(),
            'suppliers' => Supplier::query()->orderBy('supplier_name')->pluck('supplier_name', 'id')->all(),
            'employees' => Employee::query()->orderBy('name')->pluck('name', 'id')->all(),
        ]);
    }

    public function storeOpeningBalance(OpeningBalanceRequest $request)
    {
        $this->ensureAccessibleSiteAndStore($request->user(), (int) $request->integer('site_id'), (int) $request->integer('store_id'));

        $transaction = $this->inventoryLedgerService->recordOpeningBalance($request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($transaction)->event('created')->log('Recorded opening balance');

        return to_route('admin.inventory.stocks.index')->withSuccess(__('Opening balance recorded successfully.'));
    }

    private function accessibleStockQuery(Request $request): Builder
    {
        $siteIds = array_keys($this->accessibleSites($request->user()));

        return SiteMaterialStock::query()->whereIn('site_id', $siteIds ?: [0]);
    }

    private function accessibleSites($user): array
    {
        return SiteRepository::accessibleQuery($user)
            ->orderBy('site_name')
            ->pluck('site_name', 'sites.id')
            ->all();
    }

    private function accessibleStores($user, ?int $siteId = null): array
    {
        $siteIds = array_keys($this->accessibleSites($user));

        $query = SiteStore::query()
            ->whereIn('site_id', $siteIds ?: [0]);

        if ($siteId !== null) {
            $query->where('site_id', $siteId);
        }

        return $query
            ->orderBy('store_name')
            ->get()
            ->mapWithKeys(fn (SiteStore $store) => [$store->id => "{$store->store_name} ({$store->store_code})"])
            ->all();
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
