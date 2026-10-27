<?php

namespace App\DataTables;

use App\Modules\Maintenance\Services\Reports\MaintenanceCostReportService;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class MaintenanceCostReportDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->collection($query)
            ->addIndexColumn()
            ->addColumn('equipment_name', fn (array $row): string => e($row['equipment']))
            ->addColumn('site_name', fn (array $row): string => e($row['site']))
            ->addColumn('records_count', fn (array $row): int => $row['records'])
            ->addColumn('maintenance_cost_fmt', fn (array $row): string => e(number_format($row['maintenance_cost'], 2)))
            ->addColumn('total_cost_fmt', fn (array $row): HtmlString => new HtmlString(
                '<span class="font-semibold text-[#0F172A]">'.e(number_format($row['total_cost'], 2)).'</span>'
            ))
            ->rawColumns(['total_cost_fmt']);
    }

    public function query()
    {
        $filters = [
            'site_id'      => $this->stringInput('site_id') ?: null,
            'equipment_id' => $this->stringInput('equipment_id') ?: null,
            'date_from'    => $this->stringInput('date_from') ?: null,
            'date_to'      => $this->stringInput('date_to') ?: null,
        ];

        return app(MaintenanceCostReportService::class)
            ->build($filters, auth()->user())['equipmentCosts'];
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('MaintenanceCostReportTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.maintenance.reports.cost.index'),
                'data' => 'function(d) {
                    var p = new URLSearchParams(window.location.search);
                    d.site_id = p.get("site_id") || "";
                    d.equipment_id = p.get("equipment_id") || "";
                    d.date_from = p.get("date_from") || "";
                    d.date_to = p.get("date_to") || "";
                }',
            ])
            ->parameters($this->parameters(__('No cost data found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('equipment_name')->title(__('Equipment'))->orderable(false)->searchable(false),
            Column::computed('site_name')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('records_count')->title(__('Records'))->orderable(false)->searchable(false),
            Column::computed('maintenance_cost_fmt')->title(__('Maintenance Cost'))->orderable(false)->searchable(false),
            Column::computed('total_cost_fmt')->title(__('Total Cost'))->orderable(false)->searchable(false),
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
