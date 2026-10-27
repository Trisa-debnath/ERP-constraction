<?php

namespace App\Http\Controllers\Backend\Inventory;

use App\DataTables\InventoryMaterialDataTable;
use App\Enums\RecordStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Inventory\MaterialRequest;
use App\Models\Material;
use App\Models\MaterialCategory;
use App\Models\UnitOfMeasure;
use App\Modules\Inventory\Services\InventoryCatalogService;

class MaterialController extends Controller
{
    public function __construct(private readonly InventoryCatalogService $inventoryCatalogService) {}

    public function index(InventoryMaterialDataTable $dataTable)
    {
        return $dataTable->render('admin.inventory.materials.index', [
            'statuses' => RecordStatus::options(),
            'categories' => MaterialCategory::query()->orderBy('name')->pluck('name', 'id')->all(),
        ]);
    }

    public function create()
    {
        return view('admin.inventory.materials.create', $this->formData(new Material([
            'status' => RecordStatus::Active,
            'default_reorder_level' => '0.000',
            'purchase_cost' => '0.0000',
        ])));
    }

    public function store(MaterialRequest $request)
    {
        $material = $this->inventoryCatalogService->createMaterial($request->validated());

        activity()->causedBy($request->user())->performedOn($material)->event('created')->log('Created material');

        return to_route('admin.inventory.materials.index')->withSuccess(__('Material created successfully.'));
    }

    public function edit(Material $material)
    {
        return view('admin.inventory.materials.edit', $this->formData($material->loadMissing(['category', 'unit'])));
    }

    public function update(MaterialRequest $request, Material $material)
    {
        $material = $this->inventoryCatalogService->updateMaterial($material, $request->validated());

        activity()->causedBy($request->user())->performedOn($material)->event('updated')->log('Updated material');

        return to_route('admin.inventory.materials.index')->withSuccess(__('Material updated successfully.'));
    }

    private function formData(Material $material): array
    {
        return [
            'material' => $material,
            'statuses' => RecordStatus::options(),
            'categories' => MaterialCategory::query()->orderBy('name')->pluck('name', 'id')->all(),
            'units' => UnitOfMeasure::query()->orderBy('name')->get()->mapWithKeys(fn (UnitOfMeasure $unit) => [
                $unit->id => "{$unit->name} ({$unit->symbol})",
            ])->all(),
        ];
    }
}
