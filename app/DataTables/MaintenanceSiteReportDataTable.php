<?php

namespace App\DataTables;

use App\Modules\Maintenance\Services\Reports\MaintenanceSiteReportService;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class MaintenanceSiteReportDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->collection($query)
            ->addIndexColumn()
            ->addColumn('site_name', fn (array $row): HtmlString => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($row['site']).'</div>'
            ))
            ->addColumn('total', fn (array $row): int => $row['total'])
            ->addColumn('completed', fn (array $row): HtmlString => new HtmlString(
                '<span class="text-[#166534] font-semibold">'.e($row['completed']).'</span>'
            ))
            ->addColumn('pending', fn (array $row): HtmlString => new HtmlString(
                '<span class="text-[#92400E] font-semibold">'.e($row['pending']).'</span>'
            ))
            ->addColumn('in_progress', fn (array $row): HtmlString => new HtmlString(
                '<span class="text-[#1D4ED8] font-semibold">'.e($row['in_progress']).'</span>'
            ))
            ->addColumn('cost_fmt', fn (array $row): string => e(number_format($row['maintenance_cost'], 2)))
            ->rawColumns(['site_name', 'completed', 'pending', 'in_progress']);
    }

    public function query()
    {
        $filters = [
            'site_id'   => $this->stringInput('site_id') ?: null,
            'status'    => $this->stringInput('status') ?: null,
            'date_from' => $this->stringInput('date_from') ?: null,
            'date_to'   => $this->stringInput('date_to') ?: null,
        ];

        return app(MaintenanceSiteReportService::class)
            ->build($filters, auth()->user())['siteData'];
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('MaintenanceSiteReportTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.maintenance.reports.site.index'),
                'data' => 'function(d) {
                    var p = new URLSearchParams(window.location.search);
                    d.site_id = p.get("site_id") || "";
                    d.status = p.get("status") || "";
                    d.date_from = p.get("date_from") || "";
                    d.date_to = p.get("date_to") || "";
                }',
            ])
            ->parameters($this->parameters(__('No site maintenance data found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('site_name')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('total')->title(__('Total'))->orderable(false)->searchable(false),
            Column::computed('completed')->title(__('Completed'))->orderable(false)->searchable(false),
            Column::computed('pending')->title(__('Pending'))->orderable(false)->searchable(false),
            Column::computed('in_progress')->title(__('In Progress'))->orderable(false)->searchable(false),
            Column::computed('cost_fmt')->title(__('Maintenance Cost'))->orderable(false)->searchable(false),
        ];
    }

    private function parameters(string $emptyTable): array
    {
        return [
            'dom' => "<'dt-top-row'<'dt-length'l><'dt-filter'f>>tr<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
            'language' => [
                'lengthMenu' => 'Show _MENU_ entries',
                'search' => '',
                'searchPlaceholder' => 'Search...',
                'info' => 'Showing _START_ to _END_ of _TOTAL_ entries',
                'infoEmpty' => 'No entries to show',
                'infoFiltered' => '(filtered from _MAX_ total entries)',
                'emptyTable' => $emptyTable,
                'paginate' => ['first' => '«', 'last' => '»', 'next' => '›', 'previous' => '‹'],
            ],
            'responsive' => true,
            'autoWidth' => false,
            'order' => [],
        ];
    }

    private function stringInput(string $key): string
    {
        $value = request()->input($key);
        return is_scalar($value) ? trim((string) $value) : '';
    }
}
