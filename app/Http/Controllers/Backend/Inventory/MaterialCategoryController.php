<?php

namespace App\Http\Controllers\Backend\Inventory;

use App\DataTables\InventoryCategoryDataTable;
use App\Enums\RecordStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Inventory\MaterialCategoryRequest;
use App\Models\MaterialCategory;
use App\Modules\Inventory\Services\InventoryCatalogService;

class MaterialCategoryController extends Controller
{
    public function __construct(private readonly InventoryCatalogService $inventoryCatalogService) {}

    public function index(InventoryCategoryDataTable $dataTable)
    {
        return $dataTable->render('admin.inventory.categories.index', [
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function create()
    {
        return view('admin.inventory.categories.create', [
            'category' => new MaterialCategory(['status' => RecordStatus::Active]),
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function store(MaterialCategoryRequest $request)
    {
        $category = $this->inventoryCatalogService->createCategory($request->validated());

        activity()->causedBy($request->user())->performedOn($category)->event('created')->log('Created material category');

        return to_route('admin.inventory.categories.index')->withSuccess(__('Material category created successfully.'));
    }

    public function edit(MaterialCategory $category)
    {
        return view('admin.inventory.categories.edit', [
            'category' => $category,
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function update(MaterialCategoryRequest $request, MaterialCategory $category)
    {
        $category = $this->inventoryCatalogService->updateCategory($category, $request->validated());

        activity()->causedBy($request->user())->performedOn($category)->event('updated')->log('Updated material category');

        return to_route('admin.inventory.categories.index')->withSuccess(__('Material category updated successfully.'));
    }
}
