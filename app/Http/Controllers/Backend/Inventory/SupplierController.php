<?php

namespace App\Http\Controllers\Backend\Inventory;

use App\DataTables\InventorySupplierDataTable;
use App\Enums\RecordStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Inventory\SupplierRequest;
use App\Models\Supplier;
use App\Modules\Inventory\Services\InventoryCatalogService;

class SupplierController extends Controller
{
    public function __construct(private readonly InventoryCatalogService $inventoryCatalogService) {}

    public function index(InventorySupplierDataTable $dataTable)
    {
        return $dataTable->render('admin.inventory.suppliers.index', [
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function create()
    {
        return view('admin.inventory.suppliers.create', [
            'supplier' => new Supplier(['status' => RecordStatus::Active]),
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function store(SupplierRequest $request)
    {
        $supplier = $this->inventoryCatalogService->createSupplier($request->validated());

        activity()->causedBy($request->user())->performedOn($supplier)->event('created')->log('Created supplier');

        return to_route('admin.inventory.suppliers.index')->withSuccess(__('Supplier created successfully.'));
    }

    public function edit(Supplier $supplier)
    {
        return view('admin.inventory.suppliers.edit', [
            'supplier' => $supplier,
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function update(SupplierRequest $request, Supplier $supplier)
    {
        $supplier = $this->inventoryCatalogService->updateSupplier($supplier, $request->validated());

        activity()->causedBy($request->user())->performedOn($supplier)->event('updated')->log('Updated supplier');

        return to_route('admin.inventory.suppliers.index')->withSuccess(__('Supplier updated successfully.'));
    }
}
