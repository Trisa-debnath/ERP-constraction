<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\DesignationDataTable;
use App\Enums\RecordStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\HR\DesignationRequest;
use App\Models\Department;
use App\Models\Designation;
use App\Modules\HR\Services\HrMasterDataService;

class DesignationController extends Controller
{
    public function index(DesignationDataTable $dataTable)
    {
        return $dataTable->render('admin.designation.index', [
            'statuses' => RecordStatus::options(),
            'departments' => Department::query()->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.designation.create', [
            'designation' => new Designation(['status' => RecordStatus::Active]),
            'statuses' => RecordStatus::options(),
            'departments' => Department::query()->orderBy('name')->get(),
        ]);
    }

    public function store(DesignationRequest $request)
    {
        $designation = app(HrMasterDataService::class)->createDesignation($request->validated());

        activity()->causedBy($request->user())->performedOn($designation)->event('created')->log('Created designation');

        return to_route('admin.designations.index')->withSuccess(__('Designation created successfully.'));
    }

    public function edit(Designation $designation)
    {
        return view('admin.designation.edit', [
            'designation' => $designation->load('department'),
            'statuses' => RecordStatus::options(),
            'departments' => Department::query()->orderBy('name')->get(),
        ]);
    }

    public function update(DesignationRequest $request, Designation $designation)
    {
        $designation = app(HrMasterDataService::class)->updateDesignation($designation, $request->validated());

        activity()->causedBy($request->user())->performedOn($designation)->event('updated')->log('Updated designation');

        return to_route('admin.designations.index')->withSuccess(__('Designation updated successfully.'));
    }

    public function archiveToggle(Designation $designation)
    {
        $designation = app(HrMasterDataService::class)->toggleDesignationArchive($designation);

        activity()
            ->causedBy(auth()->user())
            ->performedOn($designation)
            ->event('archived')
            ->withProperties(['status' => $designation->status?->value])
            ->log($designation->status === RecordStatus::Archived ? 'Archived designation' : 'Restored designation');

        return back()->withSuccess(__('Designation archive status updated.'));
    }
}
