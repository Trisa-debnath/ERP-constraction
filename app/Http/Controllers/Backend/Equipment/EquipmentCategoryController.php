<?php

namespace App\Http\Controllers\Backend\Equipment;

use App\DataTables\EquipmentCategoryDataTable;
use App\Enums\RecordStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Equipment\EquipmentCategoryRequest;
use App\Models\EquipmentCategory;
use App\Modules\Equipment\Services\EquipmentService;

class EquipmentCategoryController extends Controller
{
    public function __construct(private readonly EquipmentService $equipmentService) {}

    public function index(EquipmentCategoryDataTable $dataTable)
    {
        return $dataTable->render('admin.equipment.categories.index', [
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function create()
    {
        return view('admin.equipment.categories.create', [
            'category' => new EquipmentCategory(['status' => RecordStatus::Active]),
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function store(EquipmentCategoryRequest $request)
    {
        $category = $this->equipmentService->createCategory($request->validated());

        activity()->causedBy($request->user())->performedOn($category)->event('created')->log('Created equipment category');

        return to_route('admin.equipment.categories.index')->withSuccess(__('Equipment category created successfully.'));
    }

    public function edit(EquipmentCategory $category)
    {
        return view('admin.equipment.categories.edit', [
            'category' => $category,
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function update(EquipmentCategoryRequest $request, EquipmentCategory $category)
    {
        $category = $this->equipmentService->updateCategory($category, $request->validated());

        activity()->causedBy($request->user())->performedOn($category)->event('updated')->log('Updated equipment category');

        return to_route('admin.equipment.categories.index')->withSuccess(__('Equipment category updated successfully.'));
    }
}
