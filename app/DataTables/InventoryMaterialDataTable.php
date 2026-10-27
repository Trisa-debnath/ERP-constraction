<?php

namespace App\DataTables;

use App\Models\Material;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class InventoryMaterialDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('material', fn (Material $material): string => $this->materialColumn($material))
            ->addColumn('category_name', fn (Material $material): string => e($material->category?->name ?: '—'))
            ->addColumn('unit_name', fn (Material $material): string => e($material->unit?->name.($material->unit?->symbol ? ' ('.$material->unit->symbol.')' : '') ?: '—'))
            ->addColumn('thresholds', fn (Material $material): string => e($material->default_reorder_level.' / '.($material->maximum_stock_level ?: '—')))
            ->addColumn('purchase_cost_value', fn (Material $material): string => e((string) $material->purchase_cost))
            ->addColumn('status_badge', fn (Material $material): string => $this->statusBadge($material->status?->value ?? $material->status))
            ->addColumn('actions', fn (Material $material): string => $this->editAction(
                'admin.inventory.materials.update',
                route('admin.inventory.materials.edit', $material)
            ))
            ->rawColumns(['material', 'status_badge', 'actions']);
    }

    public function query(Material $model)
    {
        return $model->newQuery()
            ->with(['category', 'unit'])
            ->when($this->stringInput('filter_search') !== '', function ($query) {
                $search = $this->stringInput('filter_search');

                $query->where(function ($builder) use ($search) {
                    $builder->where('material_name', 'like', "%{$search}%")
                        ->orWhere('material_code', 'like', "%{$search}%");
                });
            })
            ->when($this->stringInput('filter_status') !== '', fn ($query) => $query->where('status', $this->stringInput('filter_status')))
            ->when($this->stringInput('filter_category') !== '', fn ($query) => $query->where('category_id', (int) $this->stringInput('filter_category')))
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('InventoryMaterialsTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.inventory.materials.index'),
                'data' => 'function(d) {
                    const filters = window.inventoryMaterialFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_status = filters.status || "";
                    d.filter_category = filters.category || "";
                }',
            ])
            ->parameters($this->parameters(__('No materials found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('material')->title(__('Material'))->orderable(false)->searchable(false),
            Column::computed('category_name')->title(__('Category'))->orderable(false)->searchable(false),
            Column::computed('unit_name')->title(__('Unit'))->orderable(false)->searchable(false),
            Column::computed('thresholds')->title(__('Reorder / Max'))->orderable(false)->searchable(false),
            Column::computed('purchase_cost_value')->title(__('Purchase Cost'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Action'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function materialColumn(Material $material): string
    {
        return new HtmlString(
            '<div class="font-semibold text-[#0F172A]">'.e($material->material_name).'</div>'.
            '<div class="text-[#8D9BAD]">'.e($material->material_code).'</div>'
        );
    }

    private function statusBadge(?string $status): string
    {
        [$bg, $text] = match ($status) {
            'active' => ['bg-[#ECFDF5]', 'text-[#059669]'],
            'inactive' => ['bg-[#FEF2F2]', 'text-[#DC2626]'],
            default => ['bg-[#F1F5F9]', 'text-[#64748B]'],
        };

        return '<span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold '.$bg.' '.$text.'">'.e($this->label($status)).'</span>';
    }

    private function editAction(string $permission, string $url): string
    {
        if (! auth()->user()?->can($permission)) {
            return '—';
        }

        return '<a href="'.e($url).'" class="text-[#F59E0B] font-medium">'.e(__('Edit')).'</a>';
    }

    private function label(?string $value): string
    {
        return $value ? ucwords(str_replace('_', ' ', $value)) : '—';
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
