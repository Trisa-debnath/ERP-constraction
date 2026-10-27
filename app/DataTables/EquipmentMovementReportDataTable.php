<?php

namespace App\DataTables;

use App\Models\EquipmentMovement;
use App\Repositories\EquipmentRepository;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class EquipmentMovementReportDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('movement_summary', fn (EquipmentMovement $m): HtmlString => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($m->movement_number).'</div>'.
                '<div class="text-[#8D9BAD]">'.e($m->equipment?->equipment_name ?? '—').'</div>'.
                '<div class="text-[#8D9BAD]">'.e($m->equipment?->equipment_code ?? '—').'</div>'
            ))
            ->addColumn('route_summary', fn (EquipmentMovement $m): HtmlString => new HtmlString(
                '<div class="font-medium text-[#0F172A]">'.e($m->sourceSite?->site_name ?? '—').'</div>'.
                '<div class="text-[#8D9BAD]">&#8594; '.e($m->destinationSite?->site_name ?? '—').'</div>'
            ))
            ->addColumn('date_window', fn (EquipmentMovement $m): HtmlString => new HtmlString(
                e($m->movement_date?->format('d M Y') ?? '—').
                '<br><span class="text-[#8D9BAD]">'.e($m->received_at?->format('d M Y') ?? __('Not received')).'</span>'
            ))
            ->addColumn('status_badge', fn (EquipmentMovement $m): HtmlString => new HtmlString(
                $this->statusBadge($m->status?->value ?? $m->status)
            ))
            ->rawColumns(['movement_summary', 'route_summary', 'date_window', 'status_badge']);
    }

    public function query(EquipmentMovement $model)
    {
        $user = auth()->user();

        return EquipmentRepository::accessibleMovementQuery($user)
            ->when($this->stringInput('date_from') !== '', fn ($q) => $q->whereDate('movement_date', '>=', $this->stringInput('date_from')))
            ->when($this->stringInput('date_to') !== '', fn ($q) => $q->whereDate('movement_date', '<=', $this->stringInput('date_to')))
            ->when($this->stringInput('equipment_id') !== '', fn ($q) => $q->where('equipment_id', (int) $this->stringInput('equipment_id')))
            ->when($this->stringInput('status') !== '', fn ($q) => $q->where('status', $this->stringInput('status')))
            ->when($this->stringInput('site_id') !== '', function ($q) {
                $siteId = (int) $this->stringInput('site_id');
                $q->where(fn ($inner) => $inner->where('source_site_id', $siteId)->orWhere('destination_site_id', $siteId));
            })
            ->latest('movement_date')
            ->latest('id');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('EquipmentMovementReportTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.equipment.reports.movement.index'),
                'data' => 'function(d) {
                    var p = new URLSearchParams(window.location.search);
                    d.site_id = p.get("site_id") || "";
                    d.equipment_id = p.get("equipment_id") || "";
                    d.status = p.get("status") || "";
                    d.date_from = p.get("date_from") || "";
                    d.date_to = p.get("date_to") || "";
                }',
            ])
            ->parameters($this->parameters(__('No movement records found for the current filters.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('movement_summary')->title(__('Movement'))->orderable(false)->searchable(false),
            Column::computed('route_summary')->title(__('Route'))->orderable(false)->searchable(false),
            Column::computed('date_window')->title(__('Dispatch / Arrival'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
        ];
    }

    private function statusBadge(?string $status): string
    {
        $colors = [
            'completed'  => 'border-[#BBF7D0] bg-[#F0FDF4] text-[#166534]',
            'cancelled'  => 'border-[#FECACA] bg-[#FEF2F2] text-[#B91C1C]',
            'in_transit' => 'border-[#BFDBFE] bg-[#EFF6FF] text-[#1D4ED8]',
            'dispatched' => 'border-[#DDD6FE] bg-[#F5F3FF] text-[#7C3AED]',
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
