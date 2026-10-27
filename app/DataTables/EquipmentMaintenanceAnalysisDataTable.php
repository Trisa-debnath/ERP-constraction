<?php

namespace App\DataTables;

use App\Models\EquipmentMaintenanceRecord;
use App\Repositories\EquipmentRepository;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class EquipmentMaintenanceAnalysisDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('maintenance_summary', fn (EquipmentMaintenanceRecord $r): HtmlString => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($r->maintenance_number).'</div>'.
                '<div class="text-[#8D9BAD]">'.e($r->equipment?->equipment_name ?? '—').'</div>'.
                '<div class="text-[#8D9BAD] capitalize">'.e(ucwords(str_replace('_', ' ', $r->maintenance_type ?? 'Other'))).'</div>'
            ))
            ->addColumn('site_info', fn (EquipmentMaintenanceRecord $r): HtmlString => new HtmlString(
                '<div class="font-medium text-[#0F172A]">'.e($r->site?->site_name ?? __('Unassigned')).'</div>'.
                '<div class="text-[#8D9BAD] text-xs">'.e($r->site?->project?->project_name ?? __('No project')).'</div>'
            ))
            ->addColumn('date_window', fn (EquipmentMaintenanceRecord $r): HtmlString => new HtmlString(
                e($r->service_date?->format('d M Y') ?? '—').
                '<br><span class="text-[#8D9BAD]">'.e($r->completed_at?->format('d M Y') ?? __('Not completed')).'</span>'
            ))
            ->addColumn('cost_text', fn (EquipmentMaintenanceRecord $r): string => e(number_format((float) $r->maintenance_cost, 2)))
            ->addColumn('status_badge', fn (EquipmentMaintenanceRecord $r): HtmlString => new HtmlString(
                $this->statusBadge($r->status?->value ?? $r->status)
            ))
            ->rawColumns(['maintenance_summary', 'site_info', 'date_window', 'status_badge']);
    }

    public function query(EquipmentMaintenanceRecord $model)
    {
        $equipmentIds = EquipmentRepository::accessibleQuery(auth()->user())->pluck('equipment.id');

        return $model->newQuery()
            ->with(['equipment.category', 'site.project'])
            ->whereIn('equipment_id', $equipmentIds)
            ->when($this->stringInput('site_id') !== '', fn ($q) => $q->where('site_id', (int) $this->stringInput('site_id')))
            ->when($this->stringInput('equipment_id') !== '', fn ($q) => $q->where('equipment_id', (int) $this->stringInput('equipment_id')))
            ->when($this->stringInput('status') !== '', fn ($q) => $q->where('status', $this->stringInput('status')))
            ->when($this->stringInput('date_from') !== '', fn ($q) => $q->whereDate('service_date', '>=', $this->stringInput('date_from')))
            ->when($this->stringInput('date_to') !== '', fn ($q) => $q->whereDate('service_date', '<=', $this->stringInput('date_to')))
            ->latest('service_date')
            ->latest('id');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('EquipmentMaintenanceAnalysisTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.equipment.reports.maintenance.index'),
                'data' => 'function(d) {
                    var p = new URLSearchParams(window.location.search);
                    d.site_id = p.get("site_id") || "";
                    d.equipment_id = p.get("equipment_id") || "";
                    d.status = p.get("status") || "";
                    d.date_from = p.get("date_from") || "";
                    d.date_to = p.get("date_to") || "";
                }',
            ])
            ->parameters($this->parameters(__('No maintenance records found for the current filters.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('maintenance_summary')->title(__('Maintenance'))->orderable(false)->searchable(false),
            Column::computed('site_info')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('date_window')->title(__('Start / End'))->orderable(false)->searchable(false),
            Column::computed('cost_text')->title(__('Cost'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
        ];
    }

    private function statusBadge(?string $status): string
    {
        $colors = [
            'completed'   => 'border-[#BBF7D0] bg-[#F0FDF4] text-[#166534]',
            'cancelled'   => 'border-[#FECACA] bg-[#FEF2F2] text-[#B91C1C]',
            'in_progress' => 'border-[#BFDBFE] bg-[#EFF6FF] text-[#1D4ED8]',
        ];
        $class = $colors[$status ?? ''] ?? 'border-[#FDE68A] bg-[#FFFBEB] text-[#92400E]';

        return '<span class="inline-flex items-center rounded-full border px-2.5 py-1 text-xs font-medium '.$class.'">'.e(ucwords(str_replace('_', ' ', $status ?? '—'))).'</span>';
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
