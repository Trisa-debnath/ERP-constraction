<?php

namespace App\DataTables;

use App\Enums\NotificationType;
use App\Models\UserNotification;
use App\Repositories\SiteRepository;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class NotificationDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('title_col', function (UserNotification $notification): string {
                return view('admin.notifications.partials.title', compact('notification'))->render();
            })
            ->addColumn('type_badge', function (UserNotification $notification): string {
                return view('admin.notifications.partials.type', compact('notification'))->render();
            })
            ->addColumn('scope', function (UserNotification $notification): string {
                return view('admin.notifications.partials.scope', compact('notification'))->render();
            })
            ->addColumn('priority_badge', function (UserNotification $notification): string {
                return view('admin.notifications.partials.priority', compact('notification'))->render();
            })
            ->addColumn('read_badge', function (UserNotification $notification): string {
                return view('admin.notifications.partials.read_status', compact('notification'))->render();
            })
            ->addColumn('date', fn (UserNotification $notification): string => $notification->created_at?->format('d M Y, h:i A') ?? '—')
            ->addColumn('actions', function (UserNotification $notification): string {
                return view('admin.notifications.partials.actions', compact('notification'))->render();
            })
            ->rawColumns(['title_col', 'type_badge', 'scope', 'priority_badge', 'read_badge', 'actions'])
            ->filterColumn('title_col', function ($query, $keyword) {
                $query->where(function (Builder $q) use ($keyword) {
                    $q->where('title', 'like', "%{$keyword}%")
                        ->orWhere('message', 'like', "%{$keyword}%");
                });
            });
    }

    public function query(UserNotification $model)
    {
        $user = auth()->user();
        $siteIds = SiteRepository::accessibleQuery($user)->pluck('sites.id')->all();

        return UserNotification::query()
            ->with(['site.project'])
            ->where('user_id', $user->id)
            ->where(function (Builder $query) use ($siteIds) {
                $query->whereNull('site_id')
                    ->orWhereIn('site_id', $siteIds ?: [0]);
            })
            ->when(request()->filled('site_id'), fn (Builder $q) => $q->where('site_id', (int) request()->integer('site_id')))
            ->when(request()->filled('type'), fn (Builder $q) => $q->where('type', request()->string('type')->toString()))
            ->when(request()->string('read')->toString() === 'unread', fn (Builder $q) => $q->whereNull('read_at'))
            ->when(request()->string('read')->toString() === 'read', fn (Builder $q) => $q->whereNotNull('read_at'))
            ->latest('created_at');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('NotificationDataTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.notifications.index'),
                'data' => 'function(d) {
                    d.site_id = window.notifSiteId || "";
                    d.type    = window.notifType || "";
                    d.read    = window.notifRead || "";
                }',
            ])
            ->orderBy(6, 'desc')
            ->parameters([
                'dom' => "<'dt-top-row'<'dt-length'l><'dt-filter'f>>tr<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
                'language' => [
                    'lengthMenu' => 'Show _MENU_ entries',
                    'search' => '',
                    'searchPlaceholder' => 'Search title or message…',
                    'info' => 'Showing _START_ to _END_ of _TOTAL_ entries',
                    'infoEmpty' => 'No entries to show',
                    'infoFiltered' => '(filtered from _MAX_ total entries)',
                    'paginate' => ['first' => '«', 'last' => '»', 'next' => '›', 'previous' => '‹'],
                ],
                'responsive' => true,
                'autoWidth' => false,
            ]);
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->width(40)->orderable(false)->searchable(false),
            Column::computed('title_col')->title(__('Notification'))->orderable(false),
            Column::computed('type_badge')->title(__('Type'))->orderable(false)->searchable(false),
            Column::computed('scope')->title(__('Scope'))->orderable(false)->searchable(false),
            Column::computed('priority_badge')->title(__('Priority'))->orderable(false)->searchable(false),
            Column::computed('read_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::make('created_at')->title(__('Date'))->searchable(false)->visible(false),
            Column::computed('date')->title(__('Date'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Actions'))->orderable(false)->searchable(false),
        ];
    }
}
