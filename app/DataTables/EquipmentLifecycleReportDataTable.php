<?php

namespace App\DataTables;

use App\Modules\Equipment\Services\Reports\EquipmentLifecycleReportService;
use Illuminate\Support\Collection;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class EquipmentLifecycleReportDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->collection($query)
            ->addIndexColumn()
            ->addColumn('event_summary', fn (array $entry): HtmlString => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.
                    e(isset($entry['date'])
                        ? (is_string($entry['date']) ? $entry['date'] : $entry['date']?->format('d M Y, h:i A'))
                        : '—').
                '</div>'.
                '<div class="mt-1">'.$this->typeBadge($entry['type'] ?? '—').'</div>'
            ))
            ->addColumn('event_details', fn (array $entry): HtmlString => new HtmlString(
                '<div class="font-medium text-[#0F172A]">'.e($entry['description']).'</div>'.
                '<div class="text-[#8D9BAD]">'.e($entry['site']).'</div>'
            ))
            ->addColumn('event_reference', fn (array $entry): string => e($entry['reference']))
            ->rawColumns(['event_summary', 'event_details']);
    }

    public function query(EquipmentLifecycleReportService $service): Collection
    {
        $filters = [
            'equipment_id' => $this->stringInput('equipment_id') ?: null,
            'date_from'    => $this->stringInput('date_from') ?: null,
            'date_to'      => $this->stringInput('date_to') ?: null,
        ];

        $report = $service->build($filters, auth()->user());

        return $report['timeline'];
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('EquipmentLifecycleTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.equipment.reports.lifecycle.index'),
                'data' => 'function(d) {
                    var p = new URLSearchParams(window.location.search);
                    d.equipment_id = p.get("equipment_id") || "";
                    d.date_from = p.get("date_from") || "";
                    d.date_to = p.get("date_to") || "";
                }',
            ])
            ->parameters($this->parameters(__('Select an equipment to view its lifecycle timeline.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('event_summary')->title(__('Date / Type'))->orderable(false)->searchable(false),
            Column::computed('event_details')->title(__('Details'))->orderable(false)->searchable(false),
            Column::computed('event_reference')->title(__('Reference'))->orderable(false)->searchable(false),
        ];
    }

    private function typeBadge(string $type): string
    {
        $colors = [
            'Assignment'  => 'border-[#BFDBFE] bg-[#EFF6FF] text-[#1D4ED8]',
            'Return'      => 'border-[#DDD6FE] bg-[#F5F3FF] text-[#7C3AED]',
            'Maintenance' => 'border-[#FDE68A] bg-[#FFFBEB] text-[#92400E]',
            'Movement'    => 'border-[#BBF7D0] bg-[#F0FDF4] text-[#166534]',
            'Status'      => 'border-[#E2E8F0] bg-[#F8FAFC] text-[#475467]',
        ];
        $class = $colors[$type] ?? 'border-[#E2E8F0] bg-[#F8FAFC] text-[#475467]';

        return '<span class="inline-flex items-center rounded-full border px-2.5 py-1 text-xs font-medium '.$class.'">'.e($type).'</span>';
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
