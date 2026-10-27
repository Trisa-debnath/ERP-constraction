<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\DepartmentDataTable;
use App\Enums\RecordStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\HR\DepartmentRequest;
use App\Models\Department;
use App\Modules\HR\Services\HrMasterDataService;

class DepartmentController extends Controller
{
    public function index(DepartmentDataTable $dataTable)
    {
        return $dataTable->render('admin.department.index', [
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function create()
    {
        return view('admin.department.create', [
            'department' => new Department(['status' => RecordStatus::Active]),
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function store(DepartmentRequest $request)
    {
        $department = app(HrMasterDataService::class)->createDepartment($request->validated());

        activity()->causedBy($request->user())->performedOn($department)->event('created')->log('Created department');

        return to_route('admin.departments.index')->withSuccess(__('Department created successfully.'));
    }

    public function edit(Department $department)
    {
        return view('admin.department.edit', [
            'department' => $department,
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function update(DepartmentRequest $request, Department $department)
    {
        $department = app(HrMasterDataService::class)->updateDepartment($department, $request->validated());

        activity()->causedBy($request->user())->performedOn($department)->event('updated')->log('Updated department');

        return to_route('admin.departments.index')->withSuccess(__('Department updated successfully.'));
    }

    public function archiveToggle(Department $department)
    {
        $department = app(HrMasterDataService::class)->toggleDepartmentArchive($department);

        activity()
            ->causedBy(auth()->user())
            ->performedOn($department)
            ->event('archived')
            ->withProperties(['status' => $department->status?->value])
            ->log($department->status === RecordStatus::Archived ? 'Archived department' : 'Restored department');

        return back()->withSuccess(__('Department archive status updated.'));
    }
}
