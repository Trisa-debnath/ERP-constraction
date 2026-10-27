<?php

namespace App\Http\Controllers\Backend\Inventory;

use App\DataTables\InventoryUnitDataTable;
use App\Enums\RecordStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Inventory\UnitOfMeasureRequest;
use App\Models\UnitOfMeasure;
use App\Modules\Inventory\Services\InventoryCatalogService;

class UnitOfMeasureController extends Controller
{
    public function __construct(private readonly InventoryCatalogService $inventoryCatalogService) {}

    public function index(InventoryUnitDataTable $dataTable)
    {
        return $dataTable->render('admin.inventory.units.index', [
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function create()
    {
        return view('admin.inventory.units.create', [
            'unit' => new UnitOfMeasure(['status' => RecordStatus::Active, 'precision_scale' => 3]),
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function store(UnitOfMeasureRequest $request)
    {
        $unit = $this->inventoryCatalogService->createUnit($request->validated());

        activity()->causedBy($request->user())->performedOn($unit)->event('created')->log('Created inventory unit');

        return to_route('admin.inventory.units.index')->withSuccess(__('Unit created successfully.'));
    }

    public function edit(UnitOfMeasure $unit)
    {
        return view('admin.inventory.units.edit', [
            'unit' => $unit,
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function update(UnitOfMeasureRequest $request, UnitOfMeasure $unit)
    {
        $unit = $this->inventoryCatalogService->updateUnit($unit, $request->validated());

        activity()->causedBy($request->user())->performedOn($unit)->event('updated')->log('Updated inventory unit');

        return to_route('admin.inventory.units.index')->withSuccess(__('Unit updated successfully.'));
    }
}
