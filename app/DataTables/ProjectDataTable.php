<?php

namespace App\DataTables;

use App\Models\Project;
use App\Modules\Projects\Filters\ProjectFilter;
use App\Repositories\ProjectRepository;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ProjectDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('name', function (Project $project): string {
                return view('admin.project.partials.name', compact('project'))->render();
            })
            ->addColumn('status_badge', function (Project $project): string {
                return view('admin.project.partials.status', compact('project'))->render();
            })
            ->addColumn('manager', fn (Project $project): string => $project->projectManager?->name ?? '—')
            ->addColumn('site_count', fn (Project $project): int => $project->sites_count)
            ->addColumn('actions', function (Project $project): string {
                return view('admin.project.partials.actions', compact('project'))->render();
            })
            ->rawColumns(['name', 'status_badge', 'actions']);
    }

    public function query(Project $model)
    {
        $query = ProjectRepository::accessibleQuery(auth()->user())
            ->select('projects.*')
            ->withCount('sites')
            ->latest();

        return (new ProjectFilter(request()->only(['search', 'status', 'archived'])))->apply($query);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('DataTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.projects.index'),
                'data' => 'function(d) {
                    d.search = window.projectSearch || "";
                    d.status = window.projectStatus || "";
                    d.archived = window.projectArchived || "";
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
            Column::computed('name')->title(__('Project'))->width(320)->orderable(false),
            Column::computed('manager')->title(__('Project Manager'))->width(220)->orderable(false)->searchable(false),
            Column::computed('site_count')->title(__('Sites'))->width(90)->addClass('text-center')->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->width(110)->addClass('text-center')->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Actions'))->width(90)->addClass('text-center')->orderable(false)->searchable(false),
        ];
    }
}
