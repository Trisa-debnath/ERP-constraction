<?php

namespace App\DataTables;

use App\Models\EquipmentAssignment;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class EquipmentAssignmentDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('equipment_summary', fn (EquipmentAssignment $item): HtmlString => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($item->equipment?->equipment_name ?? '—').'</div>'.
                '<div class="text-[#8D9BAD]">'.e($item->equipment?->equipment_code ?? '—').'</div>'.
                '<div class="text-[#8D9BAD]">'.e($item->equipment?->category?->name ?? __('No category')).'</div>'
            ))
            ->addColumn('assigned_site', fn (EquipmentAssignment $item): HtmlString => new HtmlString(
                '<div class="font-medium text-[#0F172A]">'.e($item->site?->site_name ?? '—').'</div>'.
                '<div class="text-[#8D9BAD]">'.e($item->site?->project?->project_name ?? __('No project')).'</div>'
            ))
            ->addColumn('assignment_window', fn (EquipmentAssignment $item): string =>
                e($item->assigned_from?->format('d M Y, h:i A') ?? '—').
                '<br><span class="text-[#8D9BAD]">'.e($item->assigned_to?->format('d M Y, h:i A') ?? __('Active assignment')).'</span>'
            )
            ->addColumn('handover', fn (EquipmentAssignment $item): string =>
                e(__('Received')).': '.e($item->receivedBy?->name ?? '—').
                '<br>'.e(__('Assigned By')).': '.e($item->assignedBy?->name ?? '—')
            )
            ->addColumn('condition', fn (EquipmentAssignment $item): string => new HtmlString(
                '<div class="capitalize">'.e(__('On Assign')).': '.e(str($item->condition_on_assignment?->value ?? '—')->replace('_', ' ')).'</div>'.
                '<div class="capitalize text-[#8D9BAD]">'.e(__('On Return')).': '.e(str($item->condition_on_return?->value ?? '—')->replace('_', ' ')).'</div>'
            ))
            ->addColumn('meters', fn (EquipmentAssignment $item): string =>
                e(__('Mileage')).': '.e($item->start_mileage !== null ? number_format((float) $item->start_mileage, 2) : '—').' -> '.e($item->end_mileage !== null ? number_format((float) $item->end_mileage, 2) : '—').
                '<br>'.e(__('Hour Meter')).': '.e($item->start_hour_meter !== null ? number_format((float) $item->start_hour_meter, 2) : '—').' -> '.e($item->end_hour_meter !== null ? number_format((float) $item->end_hour_meter, 2) : '—')
            )
            ->addColumn('actions', fn (EquipmentAssignment $item): string => $this->actions($item))
            ->rawColumns(['equipment_summary', 'assigned_site', 'assignment_window', 'handover', 'condition', 'meters', 'actions']);
    }

    public function query(EquipmentAssignment $model)
    {
        $query = $model->newQuery()
            ->with([
                'equipment.category',
                'equipment.assignedSite.project',
                'site.project',
                'assignedBy',
                'receivedBy',
            ])
            ->when($this->stringInput('filter_search') !== '', function ($query) {
                $search = $this->stringInput('filter_search');

                $query->whereHas('equipment', function ($equipmentQuery) use ($search) {
                    $equipmentQuery->where('equipment_name', 'like', "%{$search}%")
                        ->orWhere('equipment_code', 'like', "%{$search}%");
                });
            })
            ->when($this->stringInput('filter_equipment') !== '', fn ($query) => $query->where('equipment_id', (int) $this->stringInput('filter_equipment')))
            ->when($this->stringInput('filter_site') !== '', fn ($query) => $query->where('site_id', (int) $this->stringInput('filter_site')))
            ->when($this->stringInput('filter_condition') !== '', fn ($query) => $query->where('condition_on_assignment', $this->stringInput('filter_condition')))
            ->latest('assigned_from');

        if (auth()->user()?->isSuperAdministrator()) {
            return $query;
        }

        return $query->whereHas('site.siteAccesses', function ($siteAccessQuery) {
            $siteAccessQuery->where('user_id', auth()->id())
                ->where(function ($dateQuery) {
                    $dateQuery->whereNull('starts_at')
                        ->orWhere('starts_at', '<=', now()->toDateString());
                })
                ->where(function ($dateQuery) {
                    $dateQuery->whereNull('ends_at')
                        ->orWhere('ends_at', '>=', now()->toDateString());
                });
        });
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('EquipmentAssignmentsTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.equipment.assignments.index'),
                'data' => 'function(d) {
                    const filters = window.equipmentAssignmentFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_equipment = filters.equipment || "";
                    d.filter_site = filters.site || "";
                    d.filter_condition = filters.condition || "";
                }',
            ])
            ->parameters($this->parameters(__('No site assignments recorded yet.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('equipment_summary')->title(__('Equipment'))->orderable(false)->searchable(false),
            Column::computed('assigned_site')->title(__('Assigned Site'))->orderable(false)->searchable(false),
            Column::computed('assignment_window')->title(__('Assignment Window'))->orderable(false)->searchable(false),
            Column::computed('handover')->title(__('Handover'))->orderable(false)->searchable(false),
            Column::computed('condition')->title(__('Condition'))->orderable(false)->searchable(false),
            Column::computed('meters')->title(__('Meter Snapshot'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Action'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function actions(EquipmentAssignment $item): string
    {
        $actions = '<div class="inline-flex items-center gap-3">';

        if (auth()->user()?->can('admin.equipment.assets.assignments.store')) {
            $actions .= '<a href="'.e(route('admin.equipment.assets.assignments.create', ['equipment_id' => $item->equipment_id])).'" class="text-[#FF6A00] font-medium">'.e(__('Reassign')).'</a>';
        }

        return $actions.'</div>';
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
