<?php

namespace App\DataTables;

use App\Models\Site;
use App\Repositories\SiteRepository;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class SiteOverviewDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addColumn('card_html', fn (Site $site): string => view('admin.site.partials.overview-card', compact('site'))->render())
            ->rawColumns(['card_html']);
    }

    public function query(Site $model): Builder
    {
        $filters = $this->filters();

        return SiteRepository::accessibleQuery(auth()->user())
            ->with([
                'project',
                'assignedSiteManager',
                'statusHistories' => fn ($query) => $query->latest()->limit(3),
            ])
            ->when($filters['search'] !== '', function (Builder $builder) use ($filters) {
                $search = $filters['search'];

                $builder->where(function (Builder $query) use ($search) {
                    $query->where('site_name', 'like', "%{$search}%")
                        ->orWhere('site_code', 'like', "%{$search}%")
                        ->orWhere('site_address', 'like', "%{$search}%");
                });
            })
            ->when($filters['project'] !== '', fn (Builder $builder) => $builder->where('project_id', $filters['project']))
            ->when($filters['status'] !== '', fn (Builder $builder) => $builder->where('status', $filters['status']))
            ->when($filters['active'] !== '', fn (Builder $builder) => $builder->where('is_active', $filters['active'] === '1'))
            ->when($filters['archived'] === 'yes', fn (Builder $builder) => $builder->whereNotNull('archived_at'))
            ->when($filters['archived'] !== 'yes', fn (Builder $builder) => $builder->whereNull('archived_at'))
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        $filters = $this->filters();

        return $this->builder()
            ->setTableId('SiteOverviewTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.sites.overview'),
                'data' => 'function(d) {'.
                    'd.search = '.json_encode($filters['search']).';'.
                    'd.project = '.json_encode($filters['project']).';'.
                    'd.status = '.json_encode($filters['status']).';'.
                    'd.active = '.json_encode($filters['active']).';'.
                    'd.archived = '.json_encode($filters['archived']).';'.
                '}',
            ])
            ->parameters([
                'dom' => "rt<'dt-bottom-row mt-4 flex items-center justify-between gap-4 flex-wrap'<'dt-info'i><'dt-pagination'p>>",
                'paging' => true,
                'pageLength' => 9,
                'lengthChange' => false,
                'searching' => false,
                'ordering' => false,
                'info' => true,
                'responsive' => true,
                'autoWidth' => false,
                'pagingType' => 'simple_numbers',
                'language' => [
                    'info' => 'Showing _START_ to _END_ of _TOTAL_ sites',
                    'infoEmpty' => 'No sites to show',
                    'emptyTable' => __('No sites found'),
                    'zeroRecords' => __('No sites found'),
                    'paginate' => ['first' => '«', 'last' => '»', 'next' => '›', 'previous' => '‹'],
                ],
            ]);
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('card_html')->title('')->orderable(false)->searchable(false),
        ];
    }

    private function filters(): array
    {
        return [
            'search' => $this->stringInput('search'),
            'project' => $this->stringInput('project'),
            'status' => $this->stringInput('status'),
            'active' => $this->stringInput('active'),
            'archived' => $this->stringInput('archived', 'no'),
        ];
    }

    private function stringInput(string $key, string $default = ''): string
    {
        $value = request()->input($key, $default);

        return is_scalar($value) ? trim((string) $value) : $default;
    }
}
