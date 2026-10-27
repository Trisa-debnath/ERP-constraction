<?php

namespace App\Http\Controllers\Backend\Inventory;

use App\DataTables\InventoryStockAlertDataTable;
use App\Enums\StockAlertStatus;
use App\Enums\StockAlertType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Inventory\StockAlertActionRequest;
use App\Models\SiteStore;
use App\Models\StockAlert;
use App\Modules\Inventory\Services\InventoryAlertService;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;

class StockAlertController extends Controller
{
    public function __construct(private readonly InventoryAlertService $inventoryAlertService) {}

    public function index(Request $request, InventoryStockAlertDataTable $dataTable)
    {
        $siteIds = SiteRepository::accessibleQuery($request->user())->pluck('sites.id')->all();

        return $dataTable->render('admin.inventory.alerts.index', [
            'statuses' => StockAlertStatus::options(),
            'types' => StockAlertType::options(),
            'stores' => SiteStore::query()->whereIn('site_id', $siteIds ?: [0])->orderBy('store_name')->pluck('store_name', 'id')->all(),
        ]);
    }

    public function acknowledge(Request $request, StockAlert $alert)
    {
        $alert = $this->accessibleAlert($request, $alert);
        $alert = $this->inventoryAlertService->acknowledge($alert, (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($alert)->event('acknowledged')->log('Acknowledged stock alert');

        return back()->withSuccess(__('Stock alert acknowledged.'));
    }

    public function resolve(StockAlertActionRequest $request, StockAlert $alert)
    {
        $alert = $this->accessibleAlert($request, $alert);
        $alert = $this->inventoryAlertService->resolve($alert, (int) $request->user()->id, $request->validated('resolution_notes'));

        activity()->causedBy($request->user())->performedOn($alert)->event('resolved')->log('Resolved stock alert');

        return back()->withSuccess(__('Stock alert resolved.'));
    }

    public function ignore(StockAlertActionRequest $request, StockAlert $alert)
    {
        $alert = $this->accessibleAlert($request, $alert);
        $alert = $this->inventoryAlertService->ignore($alert, (int) $request->user()->id, $request->validated('resolution_notes'));

        activity()->causedBy($request->user())->performedOn($alert)->event('ignored')->log('Ignored stock alert');

        return back()->withSuccess(__('Stock alert ignored.'));
    }

    private function accessibleAlert(Request $request, StockAlert $alert): StockAlert
    {
        $siteIds = SiteRepository::accessibleQuery($request->user())->pluck('sites.id')->all();

        return StockAlert::query()
            ->whereIn('site_id', $siteIds ?: [0])
            ->findOrFail($alert->id);
    }
}
