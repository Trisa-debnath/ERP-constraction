<?php

namespace App\DataTables;

use App\Models\Designation;
use App\Modules\HR\Filters\DesignationFilter;
use App\Repositories\DesignationRepository;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class DesignationDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('name', fn (Designation $designation): string => view('admin.designation.partials.name', compact('designation'))->render())
            ->addColumn('department_name', fn (Designation $designation): string => $designation->department?->name ?? '—')
            ->addColumn('status_badge', fn (Designation $designation): string => view('admin.designation.partials.status', compact('designation'))->render())
            ->addColumn('actions', fn (Designation $designation): string => view('admin.designation.partials.actions', compact('designation'))->render())
            ->rawColumns(['name', 'status_badge', 'actions']);
    }

    public function query(Designation $model)
    {
        $query = DesignationRepository::queryWithRelations()->latest();

        return (new DesignationFilter(request()->only(['search', 'status', 'department'])))->apply($query);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('DesignationTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.designations.index'),
                'data' => 'function(d) {
                    d.search = window.designationSearch || "";
                    d.status = window.designationStatus || "";
                    d.department = window.designationDepartment || "";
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
            Column::computed('name')->title(__('Designation'))->orderable(false),
            Column::computed('department_name')->title(__('Department'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Actions'))->orderable(false)->searchable(false),
        ];
    }
}
