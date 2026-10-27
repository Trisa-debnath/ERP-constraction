<?php

namespace App\DataTables;

use App\Modules\Maintenance\Services\Reports\MaintenanceDowntimeReportService;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class MaintenanceDowntimeReportDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->collection($query)
            ->addIndexColumn()
            ->addColumn('equipment_summary', fn (array $row): HtmlString => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($row['record']->equipment?->equipment_name ?? '—').'</div>'.
                '<div class="text-[#8D9BAD] text-xs">'.e($row['record']->maintenance_number).'</div>'
            ))
            ->addColumn('site_name', fn (array $row): string => e($row['record']->site?->site_name ?? '—'))
            ->addColumn('downtime_hours', fn (array $row): string => e($row['downtime_hrs'].' hrs'))
            ->addColumn('downtime_days', fn (array $row): string => e($row['downtime_days'].' days'))
            ->addColumn('reason', fn (array $row): string => e($row['reason']))
            ->addColumn('start_date', fn (array $row): string => e($row['record']->started_at?->format('d M Y') ?? '—'))
            ->addColumn('end_date', fn (array $row): HtmlString => new HtmlString(
                $row['is_completed']
                    ? e($row['record']->completed_at?->format('d M Y') ?? '—')
                    : '<span class="inline-flex items-center rounded-full border border-[#FDE68A] bg-[#FFFBEB] px-2.5 py-1 text-xs font-medium text-[#92400E]">'.__('Ongoing').'</span>'
            ))
            ->rawColumns(['equipment_summary', 'end_date']);
    }

    public function query()
    {
        $filters = [
            'site_id'      => $this->stringInput('site_id') ?: null,
            'equipment_id' => $this->stringInput('equipment_id') ?: null,
            'date_from'    => $this->stringInput('date_from') ?: null,
            'date_to'      => $this->stringInput('date_to') ?: null,
        ];

        return app(MaintenanceDowntimeReportService::class)
            ->build($filters, auth()->user())['downtimeData'];
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('MaintenanceDowntimeReportTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.maintenance.reports.downtime.index'),
                'data' => 'function(d) {
                    var p = new URLSearchParams(window.location.search);
                    d.site_id = p.get("site_id") || "";
                    d.equipment_id = p.get("equipment_id") || "";
                    d.date_from = p.get("date_from") || "";
                    d.date_to = p.get("date_to") || "";
                }',
            ])
            ->parameters($this->parameters(__('No downtime records found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('equipment_summary')->title(__('Equipment'))->orderable(false)->searchable(false),
            Column::computed('site_name')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('downtime_hours')->title(__('Downtime Hours'))->orderable(false)->searchable(false),
            Column::computed('downtime_days')->title(__('Downtime Days'))->orderable(false)->searchable(false),
            Column::computed('reason')->title(__('Reason'))->orderable(false)->searchable(false),
            Column::computed('start_date')->title(__('Start Date'))->orderable(false)->searchable(false),
            Column::computed('end_date')->title(__('End Date'))->orderable(false)->searchable(false),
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
