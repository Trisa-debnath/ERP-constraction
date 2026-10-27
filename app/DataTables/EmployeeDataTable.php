<?php

namespace App\DataTables;

use App\Models\Employee;
use App\Modules\HR\Filters\EmployeeFilter;
use App\Repositories\EmployeeRepository;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class EmployeeDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('name', fn (Employee $employee): string => view('admin.employee.partials.name', compact('employee'))->render())
            ->addColumn('department_name', fn (Employee $employee): string => $employee->department?->name ?? '—')
            ->addColumn('designation_name', fn (Employee $employee): string => $employee->designation?->name ?? '—')
            ->addColumn('site_name', fn (Employee $employee): string => $employee->assignedSite?->site_name ?? '—')
            ->addColumn('status_badge', fn (Employee $employee): string => view('admin.employee.partials.status', compact('employee'))->render())
            ->addColumn('actions', fn (Employee $employee): string => view('admin.employee.partials.actions', compact('employee'))->render())
            ->rawColumns(['name', 'status_badge', 'actions']);
    }

    public function query(Employee $model)
    {
        $query = EmployeeRepository::accessibleQuery(auth()->user())
            ->select('employees.*')
            ->latest();

        return (new EmployeeFilter(request()->only(['search', 'status', 'department', 'designation', 'site'])))->apply($query);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('EmployeeTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.employees.index'),
                'data' => 'function(d) {
                    d.search = window.employeeSearch || "";
                    d.status = window.employeeStatus || "";
                    d.department = window.employeeDepartment || "";
                    d.designation = window.employeeDesignation || "";
                    d.site = window.employeeSite || "";
                }',
            ])
            ->orderBy(1, 'desc')
            ->parameters([
                'dom' => "<'dt-top-row'<'dt-length'l><'dt-filter'f>>tr<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
                'responsive' => true,
                'autoWidth' => false,
            ]);
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false),
            Column::computed('name')->title(__('Employee'))->orderable(false),
            Column::computed('department_name')->title(__('Department'))->orderable(false)->searchable(false),
            Column::computed('designation_name')->title(__('Designation'))->orderable(false)->searchable(false),
            Column::computed('site_name')->title(__('Primary Site'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Actions'))->orderable(false)->searchable(false),
        ];
    }
}
