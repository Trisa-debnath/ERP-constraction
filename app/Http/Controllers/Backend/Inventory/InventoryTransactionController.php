<?php

namespace App\Http\Controllers\Backend\Inventory;

use App\DataTables\InventoryTransactionDataTable;
use App\Enums\InventoryTransactionType;
use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\SiteStore;
use App\Repositories\SiteRepository;
use Illuminate\Http\Request;

class InventoryTransactionController extends Controller
{
    public function index(Request $request, InventoryTransactionDataTable $dataTable)
    {
        $siteIds = SiteRepository::accessibleQuery($request->user())->pluck('sites.id')->all();

        return $dataTable->render('admin.inventory.transactions.index', [
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->pluck('site_name', 'sites.id')->all(),
            'stores' => SiteStore::query()->whereIn('site_id', $siteIds ?: [0])->orderBy('store_name')->pluck('store_name', 'id')->all(),
            'materials' => Material::query()->active()->orderBy('material_name')->pluck('material_name', 'id')->all(),
            'types' => InventoryTransactionType::options(),
        ]);
    }
}
