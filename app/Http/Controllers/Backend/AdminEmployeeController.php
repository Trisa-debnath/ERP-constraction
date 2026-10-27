<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\AdminEmployeeDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\AdminEmployee\StoreAdminEmployeeRequest;
use App\Http\Requests\Backend\AdminEmployee\UpdateAdminEmployeeRequest;
use App\Repositories\AdminEmployeeRepository;

class AdminEmployeeController extends Controller
{
    /**
     * List all admin-side employees.
     */
    public function index(AdminEmployeeDataTable $dataTable)
    {
        $total   = AdminEmployeeRepository::queryEmployees()->count();
        $active  = AdminEmployeeRepository::queryEmployees()->where('is_active', true)->count();
        $roles   = AdminEmployeeRepository::assignableRoles();

        return $dataTable->render('admin.admin-employee.index', compact('total', 'active', 'roles'));
    }

    /**
     * Show the create form.
     */
    public function create()
    {
        $roles = AdminEmployeeRepository::assignableRoles();

        return view('admin.admin-employee.create', compact('roles'));
    }

    /**
     * Store a new employee.
     */
    public function store(StoreAdminEmployeeRequest $request)
    {
        AdminEmployeeRepository::storeByRequest($request);

        return redirect()->route('admin.admin-employee.index')
            ->withSuccess(__('Employee created successfully.'));
    }

    /**
     * Show the edit form.
     */
    public function edit(int $employee)
    {
        $user  = AdminEmployeeRepository::queryEmployees()->findOrFail($employee);
        $roles = AdminEmployeeRepository::assignableRoles();

        return view('admin.admin-employee.edit', compact('user', 'roles'));
    }

    /**
     * Update an existing employee.
     */
    public function update(UpdateAdminEmployeeRequest $request, int $employee)
    {
        AdminEmployeeRepository::updateByRequest($request, $employee);

        return redirect()->route('admin.admin-employee.index')
            ->withSuccess(__('Employee updated successfully.'));
    }

    /**
     * Delete an employee (cannot delete yourself or system Admin).
     */
    public function destroy(int $employee)
    {
        $user = AdminEmployeeRepository::queryEmployees()->findOrFail($employee);

        if ($user->id === auth()->id()) {
            return back()->withError(__('You cannot delete your own account.'));
        }

        if ($user->hasRole('admin') && $user->roles->count() === 1) {
            // Extra guard — do not delete the primary admin
            return back()->withError(__('The primary admin account cannot be deleted.'));
        }

        $user->delete();

        return redirect()->route('admin.admin-employee.index')
            ->withSuccess(__('Employee deleted successfully.'));
    }
}
