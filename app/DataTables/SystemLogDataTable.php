<?php

namespace App\DataTables;

use App\Models\SystemLog;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class SystemLogDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('user', function (SystemLog $log): string {
                return view('admin.system-log.partials.user', compact('log'))->render();
            })
            ->addColumn('action', function (SystemLog $log): string {
                return view('admin.system-log.partials.action', compact('log'))->render();
            })
            ->addColumn('method', function (SystemLog $log): string {
                return view('admin.system-log.partials.method', compact('log'))->render();
            })
            ->addColumn('status', function (SystemLog $log): string {
                return view('admin.system-log.partials.status', compact('log'))->render();
            })
            ->addColumn('created_at', function (SystemLog $log): string {
                return $log->created_at?->format('d M Y, H:i') ?? '—';
            })
            ->addColumn('actions', function (SystemLog $log): string {
                return view('admin.system-log.partials.actions', compact('log'))->render();
            })
            ->rawColumns(['user', 'action', 'method', 'status', 'actions']);
    }

    public function query(SystemLog $model)
    {
        $query = $model->newQuery()
            ->select('system_logs.*')
            ->with('user')
            ->latest();

        if (request()->filled('method')) {
            $query->where('method', request('method'));
        }

        if (request()->filled('user_type')) {
            $query->where('user_type', request('user_type'));
        }

        if (request()->filled('status')) {
            $query->where('response_status', request('status'));
        }

        if (request()->filled('search')) {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->where('url', 'like', "%{$search}%")
                  ->orWhere('route_name', 'like', "%{$search}%")
                  ->orWhere('ip', 'like', "%{$search}%");
            });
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
                'url'  => route('admin.system-log.index'),
                'data' => 'function(d) {
                    d.method    = window.currentMethod    || "";
                    d.user_type = window.currentUserType  || "";
                    d.status    = window.currentStatus    || "";
                    d.search    = window.currentSearch    || "";
                }',
            ])
            ->orderBy(1, 'desc')
            ->parameters([
                'dom' => "<'dt-top-row'<'dt-length'l><'dt-filter'f>>tr<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
                'language' => [
                    'lengthMenu'      => 'Show _MENU_ entries',
                    'search'          => '',
                    'searchPlaceholder' => 'Search URL, route, IP…',
                    'info'            => 'Showing _START_ to _END_ of _TOTAL_ entries',
                    'infoEmpty'       => 'No entries to show',
                    'infoFiltered'    => '(filtered from _MAX_ total entries)',
                    'paginate'        => ['first' => '«', 'last' => '»', 'next' => '›', 'previous' => '‹'],
                ],
                'responsive' => true,
                'autoWidth'  => false,
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')
                ->title('#')->searchable(false)->orderable(false)->width(40)->addClass('text-center'),
            Column::computed('user')->title(__('User'))->searchable(false)->orderable(false),
            Column::computed('method')->title(__('Method'))->searchable(false)->orderable(false)->width(90),
            Column::computed('action')->title(__('Route / URL'))->searchable(false)->orderable(false),
            Column::computed('status')->title(__('Status'))->searchable(false)->orderable(false)->width(90),
            Column::make('ip')->title(__('IP'))->width(130),
            Column::make('created_at')->title(__('Time'))->width(160),
            Column::computed('actions')->title(__('Actions'))
                ->searchable(false)->orderable(false)->exportable(false)->printable(false)->width(80),
        ];
    }

    protected function filename(): string
    {
        return 'SystemLogs_' . date('YmdHis');
    }
}
