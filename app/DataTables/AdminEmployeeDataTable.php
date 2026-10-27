<?php

namespace App\DataTables;

use App\Models\User;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class AdminEmployeeDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('name', function (User $employee): string {
                return view('admin.admin-employee.partials.name', compact('employee'))->render();
            })
            ->addColumn('role_badge', function (User $employee): string {
                return view('admin.admin-employee.partials.role_badge', compact('employee'))->render();
            })
            ->addColumn('contact', function (User $employee): string {
                return view('admin.admin-employee.partials.contact', compact('employee'))->render();
            })
            ->addColumn('status', function (User $employee): string {
                return view('admin.admin-employee.partials.status', compact('employee'))->render();
            })
            ->addColumn('actions', function (User $employee): string {
                return view('admin.admin-employee.partials.actions', compact('employee'))->render();
            })
            ->rawColumns(['name', 'role_badge', 'contact', 'status', 'actions']);
    }

    public function query(User $model)
    {
        $excludedRoles = ['customer', 'driver', 'restaurant'];

        $query = $model->newQuery()
            ->select('users.*')
            ->whereHas('roles', function ($q) use ($excludedRoles) {
                $q->whereNotIn('name', $excludedRoles);
            })
            ->with('roles')
            ->latest();

        if (request()->filled('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (request()->filled('role') && request('role') !== 'all') {
            $query->whereHas('roles', function ($q) {
                $q->where('name', request('role'));
            });
        }

        if (request()->filled('status') && request('status') !== 'all') {
            $query->where('is_active', (bool) request('status'));
        }

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('DataTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url'  => route('admin.admin-employee.index'),
                'data' => 'function(d) {
                    d.search = window.empSearch || "";
                    d.role   = window.empRole   || "all";
                    d.status = window.empStatus || "all";
                }',
            ])
            ->orderBy(1, 'desc')
            ->parameters([
                'dom' => "<'dt-top-row'<'dt-length'l><'dt-filter'f>>tr<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
                'language' => [
                    'lengthMenu'      => 'Show _MENU_ entries',
                    'search'          => '',
                    'searchPlaceholder' => 'Search...',
                    'info'            => 'Showing _START_ to _END_ of _TOTAL_ entries',
                    'infoEmpty'       => 'No entries to show',
                    'infoFiltered'    => '(filtered from _MAX_ total entries)',
                    'paginate'        => ['first' => '«', 'last' => '»', 'next' => '›', 'previous' => '‹'],
                ],
                'responsive' => true,
                'autoWidth'  => false,
            ]);
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->width(40)->orderable(false)->searchable(false),
            Column::make('name')->title(__('Name')),
            Column::computed('contact')->title(__('Contact'))->orderable(false)->searchable(false),
            Column::computed('role_badge')->title(__('Role'))->orderable(false)->searchable(false),
            Column::computed('status')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Actions'))->orderable(false)->searchable(false),
        ];
    }

    protected function filename(): string
    {
        return 'AdminEmployees_' . date('YmdHis');
    }
}
