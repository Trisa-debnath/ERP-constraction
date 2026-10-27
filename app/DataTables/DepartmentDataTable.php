<?php

namespace App\DataTables;

use App\Models\Department;
use App\Modules\HR\Filters\DepartmentFilter;
use App\Repositories\DepartmentRepository;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class DepartmentDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('name', fn (Department $department): string => view('admin.department.partials.name', compact('department'))->render())
            ->addColumn('status_badge', fn (Department $department): string => view('admin.department.partials.status', compact('department'))->render())
            ->addColumn('actions', fn (Department $department): string => view('admin.department.partials.actions', compact('department'))->render())
            ->rawColumns(['name', 'status_badge', 'actions']);
    }

    public function query(Department $model)
    {
        $query = DepartmentRepository::query()->latest();

        return (new DepartmentFilter(request()->only(['search', 'status'])))->apply($query);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('DepartmentTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.departments.index'),
                'data' => 'function(d) {
                    d.search = window.departmentSearch || "";
                    d.status = window.departmentStatus || "";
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
            Column::computed('name')->title(__('Department'))->orderable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Actions'))->orderable(false)->searchable(false),
        ];
    }
}
