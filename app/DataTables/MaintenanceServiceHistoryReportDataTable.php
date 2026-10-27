<?php

namespace App\DataTables;

use App\Models\EquipmentMaintenanceRecord;
use App\Repositories\EquipmentRepository;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class MaintenanceServiceHistoryReportDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('equipment_summary', fn (EquipmentMaintenanceRecord $r): HtmlString => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($r->equipment?->equipment_name ?? '—').'</div>'.
                '<div class="text-[#8D9BAD] text-xs">'.e($r->maintenance_number).'</div>'
            ))
            ->addColumn('site_name', fn (EquipmentMaintenanceRecord $r): string => e($r->site?->site_name ?? '—'))
            ->addColumn('service_date_fmt', fn (EquipmentMaintenanceRecord $r): string => e($r->service_date?->format('d M Y') ?? '—'))
            ->addColumn('service_type', fn (EquipmentMaintenanceRecord $r): string => e(str($r->maintenance_type ?? 'other')->replace('_', ' ')->title()->toString()))
            ->addColumn('technician', fn (EquipmentMaintenanceRecord $r): string => e($r->technician_vendor_name ?? '—'))
            ->addColumn('cost_fmt', fn (EquipmentMaintenanceRecord $r): string => e(number_format((float) $r->maintenance_cost, 2)))
            ->addColumn('status_badge', fn (EquipmentMaintenanceRecord $r): HtmlString => new HtmlString($this->statusBadge($r->status?->value ?? $r->status)))
            ->addColumn('remarks_short', fn (EquipmentMaintenanceRecord $r): string => e(str($r->remarks ?? '—')->limit(60)->toString()))
            ->rawColumns(['equipment_summary', 'status_badge']);
    }

    public function query(EquipmentMaintenanceRecord $model)
    {
        return EquipmentMaintenanceRecord::query()
            ->with(['equipment.category', 'site', 'approver'])
            ->whereHas('equipment', fn ($q) => $q->whereIn('equipment.id', EquipmentRepository::accessibleQuery(auth()->user())->select('equipment.id')))
            ->when($this->stringInput('site_id') !== '', fn ($q) => $q->where('site_id', (int) $this->stringInput('site_id')))
            ->when($this->stringInput('equipment_id') !== '', fn ($q) => $q->where('equipment_id', (int) $this->stringInput('equipment_id')))
            ->when($this->stringInput('status') !== '', fn ($q) => $q->where('status', $this->stringInput('status')))
            ->when($this->stringInput('date_from') !== '', fn ($q) => $q->whereDate('service_date', '>=', $this->stringInput('date_from')))
            ->when($this->stringInput('date_to') !== '', fn ($q) => $q->whereDate('service_date', '<=', $this->stringInput('date_to')))
            ->latest('service_date')->latest('id');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('MaintenanceServiceHistoryTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.maintenance.reports.service-history.index'),
                'data' => 'function(d) {
                    var p = new URLSearchParams(window.location.search);
                    d.site_id = p.get("site_id") || "";
                    d.equipment_id = p.get("equipment_id") || "";
                    d.status = p.get("status") || "";
                    d.date_from = p.get("date_from") || "";
                    d.date_to = p.get("date_to") || "";
                }',
            ])
            ->parameters($this->parameters(__('No service history found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('equipment_summary')->title(__('Equipment'))->orderable(false)->searchable(false),
            Column::computed('site_name')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('service_date_fmt')->title(__('Service Date'))->orderable(false)->searchable(false),
            Column::computed('service_type')->title(__('Service Type'))->orderable(false)->searchable(false),
            Column::computed('technician')->title(__('Technician / Vendor'))->orderable(false)->searchable(false),
            Column::computed('cost_fmt')->title(__('Cost'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('remarks_short')->title(__('Remarks'))->orderable(false)->searchable(false),
        ];
    }

    private function statusBadge(?string $status): string
    {
        $colors = [
            'completed'   => 'border-[#BBF7D0] bg-[#F0FDF4] text-[#166534]',
            'in_progress' => 'border-[#BFDBFE] bg-[#EFF6FF] text-[#1D4ED8]',
            'scheduled'   => 'border-[#DDD6FE] bg-[#F5F3FF] text-[#7C3AED]',
            'pending'     => 'border-[#FDE68A] bg-[#FFFBEB] text-[#92400E]',
            'cancelled'   => 'border-[#FECACA] bg-[#FEF2F2] text-[#B91C1C]',
        ];
        $class = $colors[$status ?? ''] ?? 'border-[#E2E8F0] bg-[#F8FAFC] text-[#475467]';
        $label = \App\Enums\EquipmentMaintenanceStatus::options()[$status] ?? ucwords(str_replace('_', ' ', $status ?? '—'));

        return '<span class="inline-flex items-center rounded-full border px-2.5 py-1 text-xs font-medium '.$class.'">'.e($label).'</span>';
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
