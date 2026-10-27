<?php

namespace App\DataTables;

use App\Enums\ProjectSiteReportType;
use App\Modules\Reporting\Services\ProjectSiteReportService;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ProjectSiteReportDataTable extends DataTable
{
    public function __construct(
        private readonly ProjectSiteReportService $projectSiteReportService,
    ) {}

    public function dataTable($query)
    {
        return datatables()
            ->collection(collect($query))
            ->addIndexColumn();
    }

    public function query(): \Illuminate\Support\Collection
    {
        return $this->projectSiteReportService->tableRows($this->type(), $this->filters(), auth()->user());
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId(str($this->type()->value)->studly().'ProjectSiteReportTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.reports.project-site.index'),
                'data' => 'function(d) {
                    var p = new URLSearchParams(window.location.search);
                    p.forEach(function(value, key) { d[key] = value; });
                }',
            ])
            ->parameters([
                'dom' => "B<'dt-top-row'<'dt-length'l><'dt-filter'f>>tr<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
                'buttons' => ['colvis'],
                'language' => [
                    'lengthMenu' => 'Show _MENU_ entries',
                    'search' => '',
                    'searchPlaceholder' => 'Search...',
                    'info' => 'Showing _START_ to _END_ of _TOTAL_ entries',
                    'infoEmpty' => 'No entries to show',
                    'infoFiltered' => '(filtered from _MAX_ total entries)',
                    'emptyTable' => __('No rows found for the current filters.'),
                    'paginate' => ['first' => '«', 'last' => '»', 'next' => '›', 'previous' => '‹'],
                ],
                'responsive' => true,
                'autoWidth' => false,
                'searchDelay' => 350,
                'order' => [],
            ]);
    }

    protected function getColumns(): array
    {
        $columns = [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
        ];

        foreach ($this->projectSiteReportService->build($this->type(), $this->filters(), auth()->user())['columns'] as $column) {
            $columns[] = Column::make($column['key'])->title(__($column['label']));
        }

        return $columns;
    }

    private function type(): ProjectSiteReportType
    {
        $value = request()->input('report');

        return is_string($value) ? (ProjectSiteReportType::tryFrom($value) ?? ProjectSiteReportType::default()) : ProjectSiteReportType::default();
    }

    private function filters(): array
    {
        return collect([
            'report',
            'project_id',
            'site_id',
            'site_manager_id',
            'status',
            'delay_status',
            'date_from',
            'date_to',
        ])->mapWithKeys(function (string $key) {
            $value = request()->input($key);

            if (! is_scalar($value)) {
                return [$key => null];
            }

            $value = trim((string) $value);

            return [$key => $value === '' ? null : $value];
        })->all();
    }
}
