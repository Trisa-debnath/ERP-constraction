<?php

namespace App\DataTables;

use App\Models\EquipmentMaintenancePlan;
use App\Repositories\EquipmentRepository;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class EquipmentMaintenancePlanDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('plan_summary', fn (EquipmentMaintenancePlan $plan): HtmlString => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($plan->plan_name).'</div>'.
                '<div class="text-[#8D9BAD]">'.e($plan->maintenance_type).'</div>'
            ))
            ->addColumn('equipment_name', fn (EquipmentMaintenancePlan $plan): string => e($plan->equipment?->equipment_name ?? '—'))
            ->addColumn('site_name', fn (EquipmentMaintenancePlan $plan): string => e($plan->site?->site_name ?? $plan->equipment?->assignedSite?->site_name ?? __('Unassigned')))
            ->addColumn('trigger_text', fn (EquipmentMaintenancePlan $plan): string => e($plan->trigger_type ? \App\Enums\EquipmentMaintenanceTriggerType::options()[$plan->trigger_type->value] ?? $plan->trigger_type->value : '—'))
            ->addColumn('next_due', fn (EquipmentMaintenancePlan $plan): HtmlString => new HtmlString(
                '<div>'.e($plan->next_due_date?->format('d M Y') ?? __('No date')).'</div>'.
                '<div class="text-[#8D9BAD]">'.e(__('Mileage')).': '.e($plan->next_due_mileage !== null ? number_format((float) $plan->next_due_mileage, 2) : '—').'</div>'.
                '<div class="text-[#8D9BAD]">'.e(__('Hour Meter')).': '.e($plan->next_due_hour_meter !== null ? number_format((float) $plan->next_due_hour_meter, 2) : '—').'</div>'
            ))
            ->addColumn('status_badge', fn (EquipmentMaintenancePlan $plan): string => $this->statusBadge($plan->is_active))
            ->addColumn('actions', fn (EquipmentMaintenancePlan $plan): string => $this->actions($plan))
            ->rawColumns(['plan_summary', 'next_due', 'status_badge', 'actions']);
    }

    public function query(EquipmentMaintenancePlan $model)
    {
        $equipmentIds = EquipmentRepository::accessibleQuery(auth()->user())->pluck('equipment.id');

        return $model->newQuery()
            ->with(['equipment.category', 'equipment.assignedSite.project', 'site.project', 'records'])
            ->whereIn('equipment_id', $equipmentIds)
            ->when($this->stringInput('filter_search') !== '', function ($query) {
                $search = $this->stringInput('filter_search');

                $query->where(function ($builder) use ($search) {
                    $builder->where('plan_name', 'like', "%{$search}%")
                        ->orWhere('maintenance_type', 'like', "%{$search}%")
                        ->orWhereHas('equipment', function ($equipmentQuery) use ($search) {
                            $equipmentQuery->where('equipment_name', 'like', "%{$search}%")
                                ->orWhere('equipment_code', 'like', "%{$search}%");
                        });
                });
            })
            ->when($this->stringInput('filter_site') !== '', fn ($query) => $query->where('site_id', (int) $this->stringInput('filter_site')))
            ->when($this->stringInput('filter_equipment') !== '', fn ($query) => $query->where('equipment_id', (int) $this->stringInput('filter_equipment')))
            ->when($this->stringInput('filter_trigger') !== '', fn ($query) => $query->where('trigger_type', $this->stringInput('filter_trigger')))
            ->when($this->stringInput('filter_status') !== '', fn ($query) => $query->where('is_active', $this->stringInput('filter_status') === 'active'))
            ->latest('id');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('EquipmentMaintenancePlansTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.equipment.maintenance-plans.index'),
                'data' => 'function(d) {
                    const filters = window.equipmentMaintenancePlanFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_site = filters.site || "";
                    d.filter_equipment = filters.equipment || "";
                    d.filter_trigger = filters.trigger || "";
                    d.filter_status = filters.status || "";
                }',
            ])
            ->parameters($this->parameters(__('No maintenance plans found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('plan_summary')->title(__('Plan'))->orderable(false)->searchable(false),
            Column::computed('equipment_name')->title(__('Equipment'))->orderable(false)->searchable(false),
            Column::computed('site_name')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('trigger_text')->title(__('Trigger'))->orderable(false)->searchable(false),
            Column::computed('next_due')->title(__('Next Due'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Action'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function actions(EquipmentMaintenancePlan $plan): string
    {
        $actions = '<div class="inline-flex items-center gap-3">';

        if (auth()->user()?->can('admin.equipment.assets.show') && $plan->equipment) {
            $actions .= '<a href="'.e(route('admin.equipment.assets.show', $plan->equipment)).'" class="text-[#0F766E] font-medium">'.e(__('View Equipment')).'</a>';
        }

        if (auth()->user()?->can('admin.equipment.maintenance.store') && $plan->equipment) {
            $actions .= '<a href="'.e(route('admin.equipment.maintenance.create', ['equipment_id' => $plan->equipment_id])).'" class="text-[#FF6A00] font-medium">'.e(__('Create Record')).'</a>';
        }

        return $actions.'</div>';
    }

    private function statusBadge(bool $isActive): string
    {
        [$bg, $text, $label] = $isActive
            ? ['bg-[#ECFDF5]', 'text-[#059669]', __('Active')]
            : ['bg-[#FEF2F2]', 'text-[#DC2626]', __('Inactive')];

        return '<span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold '.$bg.' '.$text.'">'.e($label).'</span>';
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
