<?php

namespace App\DataTables;

use App\Models\Role;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class RoleDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->editColumn('name', function (Role $role): string {
                return '<p class="text-[#0F1B2D] font-semibold">'.e(ucfirst($role->name)).'</p>';
            })
            ->addColumn('type', function (Role $role): string {
                return view('admin.role.partials.type', compact('role'))->render();
            })
            ->addColumn('actions', function (Role $role): string {
                return view('admin.role.partials.actions', compact('role'))->render();
            })
            ->rawColumns(['name', 'type', 'actions']);
    }

    public function query(Role $model)
    {
        return $model->newQuery()
            ->select('roles.*')
            ->where('guard_name', 'web')
            ->withCount('permissions')
            ->orderBy('name');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('DataTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->parameters([
                'dom' => "<'dt-top-row'<'dt-length'l><'dt-filter'f>>tr<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
                'language' => [
                    'lengthMenu' => 'Show _MENU_ entries',
                    'search' => '',
                    'searchPlaceholder' => 'Search roles...',
                    'info' => 'Showing _START_ to _END_ of _TOTAL_ entries',
                    'infoEmpty' => 'No entries to show',
                    'infoFiltered' => '(filtered from _MAX_ total entries)',
                    'paginate' => [
                        'first' => '«',
                        'last' => '»',
                        'next' => '›',
                        'previous' => '‹',
                    ],
                ],
                'responsive' => true,
                'autoWidth' => false,
            ]);
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')
                ->title('#')
                ->searchable(false)
                ->orderable(false)
                ->width(50)
                ->addClass('text-center'),
            Column::make('name')->title(__('Role')),
            Column::computed('type')
                ->title(__('Type'))
                ->searchable(false)
                ->orderable(false),
            Column::make('permissions_count')->title(__('Permissions')),
            Column::computed('actions')
                ->title(__('Actions'))
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false),
        ];
    }

    protected function filename(): string
    {
        return 'Roles_'.date('YmdHis');
    }
}
