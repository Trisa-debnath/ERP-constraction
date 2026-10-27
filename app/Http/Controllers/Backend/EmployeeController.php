<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\EmployeeDataTable;
use App\Enums\RecordStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\HR\StoreEmployeeRequest;
use App\Http\Requests\Backend\HR\UpdateEmployeeAssignmentsRequest;
use App\Http\Requests\Backend\HR\UpdateEmployeeRequest;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\Site;
use App\Modules\HR\Services\HrMasterDataService;
use App\Repositories\EmployeeRepository;
use App\Repositories\UserRepository;

class EmployeeController extends Controller
{
    public function index(EmployeeDataTable $dataTable)
    {
        return $dataTable->render('admin.employee.index', [
            'statuses' => RecordStatus::options(),
            'departments' => Department::query()->orderBy('name')->get(),
            'designations' => Designation::query()->orderBy('name')->get(),
            'sites' => Site::query()->active()->orderBy('site_name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.employee.create', $this->formData(new Employee(['status' => RecordStatus::Active])));
    }

    public function store(StoreEmployeeRequest $request)
    {
        $employee = app(HrMasterDataService::class)->createEmployee($request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($employee)->event('created')->log('Created employee');

        return to_route('admin.employees.index')->withSuccess(__('Employee created successfully.'));
    }

    public function show(Employee $employee)
    {
        $employee = EmployeeRepository::accessibleFindOrFail(auth()->user(), $employee->id);
        $employee->load('attachments.uploader');

        return view('admin.employee.show', [
            'employee' => $employee,
        ]);
    }

    public function edit(Employee $employee)
    {
        $employee = EmployeeRepository::accessibleFindOrFail(auth()->user(), $employee->id);

        return view('admin.employee.edit', $this->formData($employee));
    }

    public function editAssignments(Employee $employee)
    {
        $employee = EmployeeRepository::accessibleFindOrFail(auth()->user(), $employee->id);

        return view('admin.employee.assignments', $this->formData($employee));
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        $employee = EmployeeRepository::accessibleFindOrFail($request->user(), $employee->id);
        $employee = app(HrMasterDataService::class)->updateEmployee($employee, $request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($employee)->event('updated')->log('Updated employee');

        return to_route('admin.employees.index')->withSuccess(__('Employee updated successfully.'));
    }

    public function updateAssignments(UpdateEmployeeAssignmentsRequest $request, Employee $employee)
    {
        $employee = EmployeeRepository::accessibleFindOrFail($request->user(), $employee->id);
        $employee = app(HrMasterDataService::class)->updateEmployeeAssignments($employee, $request->validated(), (int) $request->user()->id);

        activity()->causedBy($request->user())->performedOn($employee)->event('updated-assignments')->log('Updated employee site assignments');

        return to_route('admin.employees.show', $employee)->withSuccess(__('Employee site assignments updated successfully.'));
    }

    public function archiveToggle(Employee $employee)
    {
        $employee = EmployeeRepository::accessibleFindOrFail(auth()->user(), $employee->id);
        $employee = app(HrMasterDataService::class)->toggleEmployeeArchive($employee, (int) auth()->id());

        activity()
            ->causedBy(auth()->user())
            ->performedOn($employee)
            ->event('archived')
            ->withProperties(['status' => $employee->status?->value])
            ->log($employee->status === RecordStatus::Archived ? 'Archived employee' : 'Restored employee');

        return back()->withSuccess(__('Employee archive status updated.'));
    }

    private function formData(Employee $employee): array
    {
        $employee->loadMissing(['department', 'designation', 'user', 'siteAssignments.site', 'siteAssignments.designation']);

        return [
            'employee' => $employee,
            'statuses' => RecordStatus::options(),
            'departments' => Department::query()->orderBy('name')->get(),
            'designations' => Designation::query()->orderBy('name')->get(),
            'sites' => Site::query()->active()->orderBy('site_name')->get(),
            'users' => UserRepository::query()->orderBy('name')->get(),
        ];
    }
}
