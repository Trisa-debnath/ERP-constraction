<?php

namespace App\DataTables;

use App\Modules\Equipment\Services\Reports\EquipmentUtilizationReportService;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class EquipmentUtilizationReportDataTable extends DataTable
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
            ->addColumn('available_hours', fn (array $row): string => e($row['available_hours']))
            ->addColumn('used_hours', fn (array $row): string => e($row['used_hours']))
            ->addColumn('idle_hours', fn (array $row): string => e($row['idle_hours']))
            ->addColumn('utilization_pct', fn (array $row): HtmlString => new HtmlString(
                $this->utilizationBadge($row['utilization_pct'])
            ))
            ->rawColumns(['equipment_summary', 'utilization_pct']);
    }

    public function query()
    {
        $filters = [
            'site_id'      => $this->stringInput('site_id') ?: null,
            'equipment_id' => $this->stringInput('equipment_id') ?: null,
            'date_from'    => $this->stringInput('date_from') ?: null,
            'date_to'      => $this->stringInput('date_to') ?: null,
        ];

        $service = app(EquipmentUtilizationReportService::class);
        $report  = $service->build($filters, auth()->user());

        return $report['equipmentData'];
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('EquipmentUtilizationReportTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.equipment.reports.utilization.index'),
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
            Column::computed('available_hours')->title(__('Available Hours'))->orderable(false)->searchable(false),
            Column::computed('used_hours')->title(__('Used Hours'))->orderable(false)->searchable(false),
            Column::computed('idle_hours')->title(__('Idle Hours'))->orderable(false)->searchable(false),
            Column::computed('utilization_pct')->title(__('Utilization %'))->orderable(false)->searchable(false),
        ];
    }

    private function utilizationBadge(float $pct): string
    {
        if ($pct >= 70) {
            $class = 'border-[#BBF7D0] bg-[#F0FDF4] text-[#166534]';
        } elseif ($pct >= 30) {
            $class = 'border-[#FDE68A] bg-[#FFFBEB] text-[#92400E]';
        } else {
            $class = 'border-[#FECACA] bg-[#FEF2F2] text-[#B91C1C]';
        }

        return '<span class="inline-flex items-center rounded-full border px-2.5 py-1 text-xs font-medium '.$class.'">'.e($pct).'%</span>';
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
