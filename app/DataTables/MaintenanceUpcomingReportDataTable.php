<?php

namespace App\DataTables;

use App\Modules\Maintenance\Services\Reports\MaintenanceUpcomingReportService;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class MaintenanceUpcomingReportDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->collection($query)
            ->addIndexColumn()
            ->addColumn('equipment_summary', fn (array $item): HtmlString => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($item['equipment']?->equipment_name ?? '—').'</div>'.
                '<div class="text-[#8D9BAD] text-xs">'.e($item['equipment']?->equipment_code ?? '—').'</div>'
            ))
            ->addColumn('site_name', fn (array $item): string => e($item['site']))
            ->addColumn('next_due', fn (array $item): string => e($item['next_due']))
            ->addColumn('days_remaining_badge', fn (array $item): HtmlString => new HtmlString(
                $this->daysRemainingBadge($item['days_remaining'], $item['is_overdue'])
            ))
            ->addColumn('service_type', fn (array $item): string => e($item['service_type']))
            ->addColumn('source', fn (array $item): string => e($item['source']))
            ->rawColumns(['equipment_summary', 'days_remaining_badge']);
    }

    public function query()
    {
        $filters = [
            'site_id'      => $this->stringInput('site_id') ?: null,
            'equipment_id' => $this->stringInput('equipment_id') ?: null,
        ];

        return app(MaintenanceUpcomingReportService::class)
            ->build($filters, auth()->user())['upcomingItems'];
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('MaintenanceUpcomingReportTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.maintenance.reports.upcoming.index'),
                'data' => 'function(d) {
                    var p = new URLSearchParams(window.location.search);
                    d.site_id = p.get("site_id") || "";
                    d.equipment_id = p.get("equipment_id") || "";
                }',
            ])
            ->parameters($this->parameters(__('No upcoming maintenance found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('equipment_summary')->title(__('Equipment'))->orderable(false)->searchable(false),
            Column::computed('site_name')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('next_due')->title(__('Next Due Date'))->orderable(false)->searchable(false),
            Column::computed('days_remaining_badge')->title(__('Days Remaining'))->orderable(false)->searchable(false),
            Column::computed('service_type')->title(__('Service Type'))->orderable(false)->searchable(false),
            Column::computed('source')->title(__('Source'))->orderable(false)->searchable(false),
        ];
    }

    private function daysRemainingBadge(?int $days, bool $isOverdue): string
    {
        if ($isOverdue) {
            return '<span class="inline-flex items-center rounded-full border border-[#FECACA] bg-[#FEF2F2] px-2.5 py-1 text-xs font-medium text-[#B91C1C]">'.__('Overdue').'</span>';
        }
        if ($days === null) {
            return '<span class="text-[#8D9BAD] text-xs">—</span>';
        }
        if ($days <= 7) {
            $class = 'border-[#FDE68A] bg-[#FFFBEB] text-[#92400E]';
        } elseif ($days <= 30) {
            $class = 'border-[#BFDBFE] bg-[#EFF6FF] text-[#1D4ED8]';
        } else {
            $class = 'border-[#BBF7D0] bg-[#F0FDF4] text-[#166534]';
        }

        return '<span class="inline-flex items-center rounded-full border px-2.5 py-1 text-xs font-medium '.$class.'">'.$days.' '.__('days').'</span>';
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
