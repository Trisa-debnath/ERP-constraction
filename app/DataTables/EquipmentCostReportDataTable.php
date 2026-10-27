<?php

namespace App\DataTables;

use App\Modules\Equipment\Services\Reports\EquipmentCostReportService;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class EquipmentCostReportDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->collection($query)
            ->addIndexColumn()
            ->addColumn('equipment_summary', fn (array $row): HtmlString => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($row['equipment']->equipment_name).'</div>'.
                '<div class="text-[#8D9BAD] text-xs">'.e($row['equipment']->equipment_code ?? '—').'</div>'.
                '<div class="text-[#8D9BAD] text-xs">'.e($row['equipment']->category?->category_name ?? '—').'</div>'
            ))
            ->addColumn('site', fn (array $row): string => e($row['equipment']->assignedSite?->site_name ?? '—'))
            ->addColumn('purchase_cost_fmt', fn (array $row): string => number_format($row['purchase_cost'], 2))
            ->addColumn('maintenance_cost_fmt', fn (array $row): string => number_format($row['maintenance_cost'], 2))
            ->addColumn('total_cost_fmt', fn (array $row): HtmlString => new HtmlString(
                '<span class="font-semibold text-[#0F172A]">'.e(number_format($row['total_cost'], 2)).'</span>'
            ))
            ->rawColumns(['equipment_summary', 'total_cost_fmt']);
    }

    public function query()
    {
        $filters = [
            'site_id'      => $this->stringInput('site_id') ?: null,
            'equipment_id' => $this->stringInput('equipment_id') ?: null,
            'date_from'    => $this->stringInput('date_from') ?: null,
            'date_to'      => $this->stringInput('date_to') ?: null,
        ];

        $service = app(EquipmentCostReportService::class);
        $report  = $service->build($filters, auth()->user());

        return $report['costData'];
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('EquipmentCostReportTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.equipment.reports.cost.index'),
                'data' => 'function(d) {
                    var p = new URLSearchParams(window.location.search);
                    d.site_id = p.get("site_id") || "";
                    d.equipment_id = p.get("equipment_id") || "";
                    d.date_from = p.get("date_from") || "";
                    d.date_to = p.get("date_to") || "";
                }',
            ])
            ->parameters($this->parameters(__('No equipment found for the current filters.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('equipment_summary')->title(__('Equipment'))->orderable(false)->searchable(false),
            Column::computed('site')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('purchase_cost_fmt')->title(__('Purchase Cost'))->orderable(false)->searchable(false),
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
