<?php

namespace App\DataTables;

use App\Models\User;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class UserDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->editColumn('name', function (User $user): string {
                return view('admin.user.partials.name', compact('user'))->render();
            })
            ->addColumn('roles', function (User $user): string {
                return view('admin.user.partials.roles', compact('user'))->render();
            })
            ->addColumn('status', function (User $user): string {
                return view('admin.user.partials.status', compact('user'))->render();
            })
            ->editColumn('last_login_at', function (User $user): string {
                return view('admin.user.partials.last_login', compact('user'))->render();
            })
            ->addColumn('actions', function (User $user): string {
                return view('admin.user.partials.actions', compact('user'))->render();
            })
            ->rawColumns(['name', 'roles', 'status', 'last_login_at', 'actions']);
    }

    public function query(User $model)
    {
        return $model->newQuery()
            ->select('users.*')
            ->with('roles')
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('DataTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1, 'desc')
            ->parameters([
                'dom' => "<'dt-top-row'<'dt-length'l><'dt-filter'f>>tr<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
                'language' => [
                    'lengthMenu' => 'Show _MENU_ entries',
                    'search' => '',
                    'searchPlaceholder' => 'Search users...',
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
            Column::make('name')
                ->title(__('User')),
            Column::computed('roles')
                ->title(__('Roles'))
                ->searchable(false)
                ->orderable(false),
            Column::computed('status')
                ->title(__('Status'))
                ->searchable(false)
                ->orderable(false),
            Column::make('last_login_at')
                ->title(__('Last Login')),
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
        return 'Users_'.date('YmdHis');
    }
}
