<?php

namespace App\DataTables;

use App\Models\Site;
use App\Modules\Sites\Filters\SiteFilter;
use App\Repositories\SiteRepository;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class SiteDataTable extends DataTable
{
    protected string $archivedState = 'no';

    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('name', function (Site $site): string {
                return view('admin.site.partials.name', compact('site'))->render();
            })
            ->addColumn('project_name', fn (Site $site): string => $site->project?->project_name ?? '—')
            ->addColumn('manager', fn (Site $site): string => $site->assignedSiteManager?->name ?? '—')
            ->addColumn('status_badge', function (Site $site): string {
                return view('admin.site.partials.status', compact('site'))->render();
            })
            ->addColumn('active_badge', function (Site $site): string {
                return view('admin.site.partials.active', compact('site'))->render();
            })
            ->addColumn('actions', function (Site $site): string {
                return view('admin.site.partials.actions', compact('site'))->render();
            })
            ->rawColumns(['name', 'status_badge', 'active_badge', 'actions']);
    }

    public function query(Site $model)
    {
        $this->archivedState = request('archived', 'no');

        $query = SiteRepository::accessibleIndexQuery(auth()->user())
            ->select('sites.*')
            ->latest();

        return (new SiteFilter(array_merge(
            request()->only(['search', 'status', 'project', 'active']),
            ['archived' => $this->archivedState]
        )))->apply($query);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('DataTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.sites.index'),
                'data' => 'function(d) {
                    d.search = window.siteSearch || "";
                    d.status = window.siteStatus || "";
                    d.project = window.siteProject || "";
                    d.active = window.siteActive || "";
                    d.archived = window.siteArchived || "'.$this->archivedState.'";
                }',
            ])
            ->orderBy(1, 'desc')
            ->parameters([
                'dom' => "<'dt-top-row'<'dt-length'l><'dt-filter'f>>tr<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
                'language' => [
                    'lengthMenu' => 'Show _MENU_ entries',
                    'search' => '',
                    'searchPlaceholder' => 'Search...',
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
            Column::computed('DT_RowIndex')->title('#')->width(40)->addClass('text-center')->orderable(false)->searchable(false),
            Column::computed('name')->title(__('Site'))->width(260)->orderable(false),
            Column::computed('project_name')->title(__('Project'))->width(240)->orderable(false)->searchable(false),
            Column::computed('manager')->title(__('Site Manager'))->width(160)->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->width(100)->addClass('text-center')->orderable(false)->searchable(false),
            Column::computed('active_badge')->title(__('Active'))->width(90)->addClass('text-center')->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Actions'))->width(80)->addClass('text-center')->orderable(false)->searchable(false),
        ];
    }
}
