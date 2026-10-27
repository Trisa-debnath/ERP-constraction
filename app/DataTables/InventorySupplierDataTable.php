<?php

namespace App\DataTables;

use App\Models\Supplier;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class InventorySupplierDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('supplier', fn (Supplier $supplier): string => $this->supplierColumn($supplier))
            ->addColumn('contact_text', fn (Supplier $supplier): string => e($supplier->contact_person ?: '—').($supplier->phone ? ' / '.e($supplier->phone) : ''))
            ->addColumn('email_text', fn (Supplier $supplier): string => e($supplier->email ?: '—'))
            ->addColumn('tax_number_text', fn (Supplier $supplier): string => e($supplier->tax_number ?: '—'))
            ->addColumn('status_badge', fn (Supplier $supplier): string => $this->statusBadge($supplier->status?->value ?? $supplier->status))
            ->addColumn('actions', fn (Supplier $supplier): string => $this->editAction(
                'admin.inventory.suppliers.update',
                route('admin.inventory.suppliers.edit', $supplier)
            ))
            ->rawColumns(['supplier', 'status_badge', 'actions']);
    }

    public function query(Supplier $model)
    {
        return $model->newQuery()
            ->when($this->stringInput('filter_search') !== '', function ($query) {
                $search = $this->stringInput('filter_search');

                $query->where(function ($builder) use ($search) {
                    $builder->where('supplier_name', 'like', "%{$search}%")
                        ->orWhere('supplier_code', 'like', "%{$search}%")
                        ->orWhere('contact_person', 'like', "%{$search}%");
                });
            })
            ->when($this->stringInput('filter_status') !== '', fn ($query) => $query->where('status', $this->stringInput('filter_status')))
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('InventorySuppliersTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.inventory.suppliers.index'),
                'data' => 'function(d) {
                    const filters = window.inventorySupplierFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_status = filters.status || "";
                }',
            ])
            ->parameters($this->parameters(__('No suppliers found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('supplier')->title(__('Supplier'))->orderable(false)->searchable(false),
            Column::computed('contact_text')->title(__('Contact'))->orderable(false)->searchable(false),
            Column::computed('email_text')->title(__('Email'))->orderable(false)->searchable(false),
            Column::computed('tax_number_text')->title(__('Tax Number'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Action'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function supplierColumn(Supplier $supplier): string
    {
        return new HtmlString(
            '<div class="font-semibold text-[#0F172A]">'.e($supplier->supplier_name).'</div>'.
            '<div class="text-[#8D9BAD]">'.e($supplier->supplier_code).'</div>'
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
