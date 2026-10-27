<?php

namespace App\DataTables;

use App\Models\EquipmentCategory;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class EquipmentCategoryDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('category', fn (EquipmentCategory $category): string => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($category->name).'</div>'.
                '<div class="text-[#8D9BAD]">'.e($category->code).'</div>'
            ))
            ->addColumn('description_text', fn (EquipmentCategory $category): string => e($category->description ?: '—'))
            ->addColumn('equipment_total', fn (EquipmentCategory $category): string => (string) $category->equipment_count)
            ->addColumn('status_badge', fn (EquipmentCategory $category): string => $this->statusBadge($category->status?->value ?? $category->status))
            ->addColumn('actions', fn (EquipmentCategory $category): string => auth()->user()?->can('admin.equipment.categories.update')
                ? '<a href="'.e(route('admin.equipment.categories.edit', $category)).'" class="text-[#F59E0B] font-medium">'.e(__('Edit')).'</a>'
                : '—')
            ->rawColumns(['category', 'status_badge', 'actions']);
    }

    public function query(EquipmentCategory $model)
    {
        return $model->newQuery()
            ->withCount('equipment')
            ->when($this->stringInput('filter_search') !== '', function ($query) {
                $search = $this->stringInput('filter_search');

                $query->where(function ($builder) use ($search) {
                    $builder->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($this->stringInput('filter_status') !== '', fn ($query) => $query->where('status', $this->stringInput('filter_status')))
            ->orderBy('name');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('EquipmentCategoriesTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.equipment.categories.index'),
                'data' => 'function(d) {
                    const filters = window.equipmentCategoryFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_status = filters.status || "";
                }',
            ])
            ->parameters($this->parameters(__('No equipment categories found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('category')->title(__('Category'))->orderable(false)->searchable(false),
            Column::computed('description_text')->title(__('Description'))->orderable(false)->searchable(false),
            Column::computed('equipment_total')->title(__('Equipment'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Action'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function statusBadge(?string $status): string
    {
        [$bg, $text] = match ($status) {
            'active' => ['bg-[#ECFDF5]', 'text-[#059669]'],
            'inactive' => ['bg-[#FEF2F2]', 'text-[#DC2626]'],
            default => ['bg-[#F1F5F9]', 'text-[#64748B]'],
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
