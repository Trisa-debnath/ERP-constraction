<?php

namespace App\DataTables;

use App\Models\UnitOfMeasure;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class InventoryUnitDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('unit', fn (UnitOfMeasure $unit): string => $this->unitColumn($unit))
            ->addColumn('precision_value', fn (UnitOfMeasure $unit): string => (string) $unit->precision_scale)
            ->addColumn('materials_total', fn (UnitOfMeasure $unit): string => (string) $unit->materials_count)
            ->addColumn('status_badge', fn (UnitOfMeasure $unit): string => $this->statusBadge($unit->status?->value ?? $unit->status))
            ->addColumn('actions', fn (UnitOfMeasure $unit): string => $this->editAction(
                'admin.inventory.units.update',
                route('admin.inventory.units.edit', $unit)
            ))
            ->rawColumns(['unit', 'status_badge', 'actions']);
    }

    public function query(UnitOfMeasure $model)
    {
        return $model->newQuery()
            ->withCount('materials')
            ->when($this->stringInput('filter_search') !== '', function ($query) {
                $search = $this->stringInput('filter_search');

                $query->where(function ($builder) use ($search) {
                    $builder->where('name', 'like', "%{$search}%")
                        ->orWhere('symbol', 'like', "%{$search}%");
                });
            })
            ->when($this->stringInput('filter_status') !== '', fn ($query) => $query->where('status', $this->stringInput('filter_status')))
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('InventoryUnitsTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.inventory.units.index'),
                'data' => 'function(d) {
                    const filters = window.inventoryUnitFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_status = filters.status || "";
                }',
            ])
            ->parameters($this->parameters(__('No units found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('unit')->title(__('Unit'))->orderable(false)->searchable(false),
            Column::computed('precision_value')->title(__('Precision'))->orderable(false)->searchable(false),
            Column::computed('materials_total')->title(__('Materials'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Action'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function unitColumn(UnitOfMeasure $unit): string
    {
        return new HtmlString(
            '<div class="font-semibold text-[#0F172A]">'.e($unit->name).'</div>'.
            '<div class="text-[#8D9BAD]">'.e($unit->symbol).'</div>'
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
