<?php

namespace App\DataTables;

use App\Models\EquipmentMaintenanceRecord;
use App\Repositories\EquipmentRepository;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class EquipmentMaintenanceRecordDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('maintenance_number_text', fn (EquipmentMaintenanceRecord $record): string => e($record->maintenance_number))
            ->addColumn('equipment_name', fn (EquipmentMaintenanceRecord $record): string => e($record->equipment?->equipment_name ?? '—'))
            ->addColumn('site_name', fn (EquipmentMaintenanceRecord $record): string => e($record->site?->site_name ?? __('Unassigned')))
            ->addColumn('service_date_text', fn (EquipmentMaintenanceRecord $record): string => e($record->service_date?->format('d M Y') ?? '—'))
            ->addColumn('status_badge', fn (EquipmentMaintenanceRecord $record): string => $this->statusBadge($record->status?->value ?? $record->status))
            ->addColumn('cost_text', fn (EquipmentMaintenanceRecord $record): string => e(number_format((float) $record->maintenance_cost, 2)))
            ->addColumn('actions', fn (EquipmentMaintenanceRecord $record): string => $this->actions($record))
            ->rawColumns(['status_badge', 'actions']);
    }

    public function query(EquipmentMaintenanceRecord $model)
    {
        $equipmentIds = EquipmentRepository::accessibleQuery(auth()->user())->pluck('equipment.id');

        return $model->newQuery()
            ->with(['equipment.category', 'site.project', 'supplier', 'approver', 'approvalRequests.currentStep'])
            ->whereIn('equipment_id', $equipmentIds)
            ->when($this->stringInput('filter_status') !== '', fn ($query) => $query->where('status', $this->stringInput('filter_status')))
            ->when($this->stringInput('filter_site') !== '', fn ($query) => $query->where('site_id', (int) $this->stringInput('filter_site')))
            ->when($this->stringInput('filter_equipment') !== '', fn ($query) => $query->where('equipment_id', (int) $this->stringInput('filter_equipment')))
            ->when($this->stringInput('filter_search') !== '', function ($query) {
                $search = $this->stringInput('filter_search');

                $query->where(function ($builder) use ($search) {
                    $builder->where('maintenance_number', 'like', "%{$search}%")
                        ->orWhere('maintenance_type', 'like', "%{$search}%")
                        ->orWhere('technician_vendor_name', 'like', "%{$search}%");
                });
            })
            ->latest('service_date')
            ->latest('id');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('EquipmentMaintenanceTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.equipment.maintenance.index'),
                'data' => 'function(d) {
                    const filters = window.equipmentMaintenanceFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_status = filters.status || "";
                    d.filter_site = filters.site || "";
                    d.filter_equipment = filters.equipment || "";
                }',
            ])
            ->parameters($this->parameters(__('No maintenance records found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('maintenance_number_text')->title(__('Number'))->orderable(false)->searchable(false),
            Column::computed('equipment_name')->title(__('Equipment'))->orderable(false)->searchable(false),
            Column::computed('site_name')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('service_date_text')->title(__('Service Date'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('cost_text')->title(__('Cost'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Action'))->orderable(false)->searchable(false)->addClass('text-center'),
        ];
    }

    private function actions(EquipmentMaintenanceRecord $record): string
    {
        if (! auth()->user()?->can('admin.equipment.maintenance.show')) {
            return '—';
        }

        return '<div class="flex items-center justify-center gap-2">'.
            '<a href="'.e(route('admin.equipment.maintenance.show', $record)).'" class="text-sky-600" title="'.e(__('View')).'">'.
                '<i class="fas fa-eye text-xs"></i>'.
            '</a>'.
        '</div>';
    }

    private function statusBadge(?string $status): string
    {
        [$bg, $text] = match ($status) {
            'completed' => ['bg-[#ECFDF5]', 'text-[#059669]'],
            'cancelled' => ['bg-[#FEF2F2]', 'text-[#DC2626]'],
            'in_progress' => ['bg-[#DBEAFE]', 'text-[#1D4ED8]'],
            default => ['bg-[#FEF3C7]', 'text-[#B45309]'],
        };

        return '<span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold '.$bg.' '.$text.'">'.e(ucwords(str_replace('_', ' ', $status ?? '—'))).'</span>';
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
