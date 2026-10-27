<?php

namespace App\DataTables;

use App\Enums\EquipmentStatus;
use App\Models\Equipment;
use App\Repositories\EquipmentRepository;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class EquipmentStatusReportDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('equipment_summary', fn (Equipment $e): HtmlString => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($e->equipment_name).'</div>'.
                '<div class="text-[#8D9BAD]">'.e($e->equipment_code ?? '—').'</div>'.
                '<div class="text-[#8D9BAD]">'.e($e->category?->category_name ?? __('No category')).'</div>'
            ))
            ->addColumn('current_site', fn (Equipment $e): HtmlString => new HtmlString(
                '<div class="font-medium text-[#0F172A]">'.e($e->assignedSite?->site_name ?? '—').'</div>'.
                '<div class="text-[#8D9BAD] text-xs">'.e($e->assignedSite?->project?->project_name ?? __('No project')).'</div>'
            ))
            ->addColumn('status_badge', fn (Equipment $e): HtmlString => new HtmlString(
                $this->statusBadge($e->working_status?->value ?? $e->working_status)
            ))
            ->addColumn('last_activity', fn (Equipment $e): string => e($e->updated_at?->format('d M Y') ?? '—'))
            ->rawColumns(['equipment_summary', 'current_site', 'status_badge']);
    }

    public function query(Equipment $model)
    {
        return EquipmentRepository::accessibleQuery(auth()->user())
            ->with(['category', 'assignedSite.project'])
            ->when($this->stringInput('site_id') !== '', fn ($q) => $q->where('assigned_site_id', (int) $this->stringInput('site_id')))
            ->when($this->stringInput('equipment_id') !== '', fn ($q) => $q->where('equipment.id', (int) $this->stringInput('equipment_id')))
            ->when($this->stringInput('status') !== '', fn ($q) => $q->where('working_status', $this->stringInput('status')))
            ->when($this->stringInput('date_from') !== '', fn ($q) => $q->whereDate('equipment.updated_at', '>=', $this->stringInput('date_from')))
            ->when($this->stringInput('date_to') !== '', fn ($q) => $q->whereDate('equipment.updated_at', '<=', $this->stringInput('date_to')))
            ->latest('equipment.updated_at');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('EquipmentStatusReportTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.equipment.reports.status.index'),
                'data' => 'function(d) {
                    var p = new URLSearchParams(window.location.search);
                    d.site_id = p.get("site_id") || "";
                    d.equipment_id = p.get("equipment_id") || "";
                    d.status = p.get("status") || "";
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
            Column::computed('current_site')->title(__('Current Site'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('last_activity')->title(__('Last Activity'))->orderable(false)->searchable(false),
        ];
    }

    private function statusBadge(?string $status): string
    {
        $colors = [
            'available'         => 'border-[#BBF7D0] bg-[#F0FDF4] text-[#166534]',
            'assigned_to_site'  => 'border-[#BFDBFE] bg-[#EFF6FF] text-[#1D4ED8]',
            'in_use'            => 'border-[#A7F3D0] bg-[#ECFDF5] text-[#065F46]',
            'in_transit'        => 'border-[#DDD6FE] bg-[#F5F3FF] text-[#7C3AED]',
            'dispatched'        => 'border-[#DDD6FE] bg-[#F5F3FF] text-[#7C3AED]',
            'under_maintenance' => 'border-[#FDE68A] bg-[#FFFBEB] text-[#92400E]',
            'out_of_service'    => 'border-[#FECACA] bg-[#FEF2F2] text-[#B91C1C]',
        ];
        $class = $colors[$status ?? ''] ?? 'border-[#E2E8F0] bg-[#F8FAFC] text-[#475467]';
        $label = EquipmentStatus::options()[$status] ?? ucwords(str_replace('_', ' ', $status ?? '—'));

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
