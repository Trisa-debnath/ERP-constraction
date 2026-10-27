<?php

namespace App\DataTables;

use App\Models\Equipment;
use App\Repositories\EquipmentRepository;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class EquipmentAssetDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('equipment_summary', fn (Equipment $item): string => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($item->equipment_name).'</div>'.
                '<div class="text-[#8D9BAD]">'.e($item->equipment_code).'</div>'
            ))
            ->addColumn('category_type', fn (Equipment $item): string => new HtmlString(
                '<div>'.e($item->category?->name ?? '—').'</div>'.
                '<div class="text-[#8D9BAD]">'.e($item->equipment_type ?: '—').'</div>'
            ))
            ->addColumn('current_site', fn (Equipment $item): string => new HtmlString(
                '<div>'.e($item->assignedSite?->site_name ?? __('Unassigned')).'</div>'.
                '<div class="text-[#8D9BAD]">'.e($item->current_location ?: '—').'</div>'
            ))
            ->addColumn('status_summary', fn (Equipment $item): string => new HtmlString(
                '<div class="capitalize">'.e(str($item->working_status?->value ?? $item->working_status)->replace('_', ' ')).'</div>'.
                '<div class="text-[#8D9BAD] capitalize">'.e(str($item->condition_status?->value ?? $item->condition_status)->replace('_', ' ')).'</div>'
            ))
            ->addColumn('meters', fn (Equipment $item): string => new HtmlString(
                '<div>'.e(__('Mileage')).': '.e(number_format((float) $item->current_mileage, 2)).'</div>'.
                '<div class="text-[#8D9BAD]">'.e(__('Hour Meter')).': '.e(number_format((float) $item->current_hour_meter, 2)).'</div>'
            ))
            ->addColumn('documents_total', fn (Equipment $item): string => (string) $item->attachments_count)
            ->addColumn('actions', fn (Equipment $item): string => $this->actions($item))
            ->rawColumns(['equipment_summary', 'category_type', 'current_site', 'status_summary', 'meters', 'actions']);
    }

    public function query(Equipment $model)
    {
        return EquipmentRepository::accessibleQuery(auth()->user())
            ->when($this->stringInput('filter_search') !== '', function ($query) {
                $search = $this->stringInput('filter_search');

                $query->where(function ($builder) use ($search) {
                    $builder->where('equipment_name', 'like', "%{$search}%")
                        ->orWhere('equipment_code', 'like', "%{$search}%")
                        ->orWhere('serial_number', 'like', "%{$search}%")
                        ->orWhere('registration_number', 'like', "%{$search}%");
                });
            })
            ->when($this->stringInput('filter_category') !== '', fn ($query) => $query->where('category_id', (int) $this->stringInput('filter_category')))
            ->when($this->stringInput('filter_site') !== '', fn ($query) => $query->where('assigned_site_id', (int) $this->stringInput('filter_site')))
            ->when($this->stringInput('filter_working_status') !== '', fn ($query) => $query->where('working_status', $this->stringInput('filter_working_status')))
            ->when($this->stringInput('filter_ownership_type') !== '', fn ($query) => $query->where('ownership_type', $this->stringInput('filter_ownership_type')))
            ->when($this->stringInput('filter_status') !== '', fn ($query) => $query->where('status', $this->stringInput('filter_status')))
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('EquipmentAssetsTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.equipment.assets.index'),
                'data' => 'function(d) {
                    const filters = window.equipmentAssetFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_category = filters.category || "";
                    d.filter_site = filters.site || "";
                    d.filter_working_status = filters.working_status || "";
                    d.filter_ownership_type = filters.ownership_type || "";
                    d.filter_status = filters.status || "";
                }',
            ])
            ->parameters($this->parameters(__('No equipment records found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('equipment_summary')->title(__('Equipment'))->orderable(false)->searchable(false),
            Column::computed('category_type')->title(__('Category / Type'))->orderable(false)->searchable(false),
            Column::computed('current_site')->title(__('Current Site'))->orderable(false)->searchable(false),
            Column::computed('status_summary')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('meters')->title(__('Meters'))->orderable(false)->searchable(false),
            Column::computed('documents_total')->title(__('Documents'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Action'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function actions(Equipment $item): string
    {
        $actions = '<div class="inline-flex items-center gap-3">';

        if (auth()->user()?->can('admin.equipment.assets.show')) {
            $actions .= '<a href="'.e(route('admin.equipment.assets.show', $item)).'" class="text-[#0F766E] font-medium">'.e(__('View')).'</a>';
        }

        if (auth()->user()?->can('admin.equipment.assets.update')) {
            $actions .= '<a href="'.e(route('admin.equipment.assets.edit', $item)).'" class="text-[#F59E0B] font-medium">'.e(__('Edit')).'</a>';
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
