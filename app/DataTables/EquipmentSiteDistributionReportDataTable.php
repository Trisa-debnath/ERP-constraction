<?php

namespace App\DataTables;

use App\Modules\Equipment\Services\Reports\EquipmentSiteDistributionReportService;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class EquipmentSiteDistributionReportDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->collection($query)
            ->addIndexColumn()
            ->addColumn('site_name', fn (array $row): HtmlString => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($row['site']).'</div>'.
                '<div class="text-[#8D9BAD] text-xs">'.e(__('Total')).': '.e($row['total']).'</div>'
            ))
            ->addColumn('working', fn (array $row): HtmlString => new HtmlString(
                '<span class="inline-flex items-center rounded-full border border-[#A7F3D0] bg-[#ECFDF5] px-2.5 py-1 text-xs font-medium text-[#065F46]">'.e($row['working']).'</span>'
            ))
            ->addColumn('maintenance', fn (array $row): HtmlString => new HtmlString(
                '<span class="inline-flex items-center rounded-full border border-[#FDE68A] bg-[#FFFBEB] px-2.5 py-1 text-xs font-medium text-[#92400E]">'.e($row['maintenance']).'</span>'
            ))
            ->addColumn('available', fn (array $row): HtmlString => new HtmlString(
                '<span class="inline-flex items-center rounded-full border border-[#BBF7D0] bg-[#F0FDF4] px-2.5 py-1 text-xs font-medium text-[#166534]">'.e($row['available']).'</span>'
            ))
            ->addColumn('in_transit', fn (array $row): HtmlString => new HtmlString(
                '<span class="inline-flex items-center rounded-full border border-[#DDD6FE] bg-[#F5F3FF] px-2.5 py-1 text-xs font-medium text-[#7C3AED]">'.e($row['in_transit']).'</span>'
            ))
            ->rawColumns(['site_name', 'working', 'maintenance', 'available', 'in_transit']);
    }

    public function query(EquipmentSiteDistributionReportService $service): Collection
    {
        $filters = [
            'site_id'     => $this->stringInput('site_id') ?: null,
            'category_id' => $this->stringInput('category_id') ?: null,
        ];

        $report = $service->build($filters, auth()->user());

        return $report['rows'];
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('EquipmentSiteDistributionTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.equipment.reports.distribution.index'),
                'data' => 'function(d) {
                    var p = new URLSearchParams(window.location.search);
                    d.site_id = p.get("site_id") || "";
                    d.category_id = p.get("category_id") || "";
                }',
            ])
            ->parameters($this->parameters(__('No site distribution data found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('site_name')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('working')->title(__('Working'))->orderable(false)->searchable(false),
            Column::computed('maintenance')->title(__('Maintenance'))->orderable(false)->searchable(false),
            Column::computed('available')->title(__('Available'))->orderable(false)->searchable(false),
            Column::computed('in_transit')->title(__('In Transit'))->orderable(false)->searchable(false),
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
