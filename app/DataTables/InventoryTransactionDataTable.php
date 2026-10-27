<?php

namespace App\DataTables;

use App\Models\InventoryTransaction;
use App\Repositories\SiteRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class InventoryTransactionDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('transaction', fn (InventoryTransaction $transaction): string => $this->transactionColumn($transaction))
            ->addColumn('material', fn (InventoryTransaction $transaction): string => $this->materialColumn($transaction))
            ->addColumn('site_store', fn (InventoryTransaction $transaction): string => $this->siteStoreColumn($transaction))
            ->addColumn('type_label', fn (InventoryTransaction $transaction): string => e($this->label($transaction->transaction_type?->value ?? $transaction->transaction_type)))
            ->addColumn('quantity_flow', fn (InventoryTransaction $transaction): string => e($transaction->quantity_in.' / '.$transaction->quantity_out))
            ->addColumn('balance_text', fn (InventoryTransaction $transaction): string => e($transaction->balance_before.' → '.$transaction->balance_after))
            ->addColumn('cost_text', fn (InventoryTransaction $transaction): string => e(($transaction->unit_cost ?: '—').' / '.($transaction->total_cost ?: '—')))
            ->addColumn('actor_text', fn (InventoryTransaction $transaction): string => $this->actorColumn($transaction))
            ->addColumn('party_text', fn (InventoryTransaction $transaction): string => $this->partyColumn($transaction))
            ->rawColumns(['transaction', 'material', 'site_store', 'actor_text', 'party_text']);
    }

    public function query(InventoryTransaction $model)
    {
        $siteIds = SiteRepository::accessibleQuery(auth()->user())->pluck('sites.id')->all();

        return $model->newQuery()
            ->with(['site.project', 'store', 'material.unit', 'creator', 'approver', 'supplier', 'employee'])
            ->whereIn('site_id', $siteIds ?: [0])
            ->when($this->stringInput('filter_site') !== '', fn (Builder $query) => $query->where('site_id', (int) $this->stringInput('filter_site')))
            ->when($this->stringInput('filter_store') !== '', fn (Builder $query) => $query->where('store_id', (int) $this->stringInput('filter_store')))
            ->when($this->stringInput('filter_material') !== '', fn (Builder $query) => $query->where('material_id', (int) $this->stringInput('filter_material')))
            ->when($this->stringInput('filter_type') !== '', fn (Builder $query) => $query->where('transaction_type', $this->stringInput('filter_type')))
            ->when($this->stringInput('filter_search') !== '', function (Builder $query) {
                $search = $this->stringInput('filter_search');

                $query->where(function (Builder $builder) use ($search) {
                    $builder->where('transaction_number', 'like', "%{$search}%")
                        ->orWhere('remarks', 'like', "%{$search}%")
                        ->orWhereHas('material', fn (Builder $materialQuery) => $materialQuery
                            ->where('material_name', 'like', "%{$search}%")
                            ->orWhere('material_code', 'like', "%{$search}%"));
                });
            })
            ->latest('transaction_date');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('InventoryTransactionsTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.inventory.transactions.index'),
                'data' => 'function(d) {
                    const filters = window.inventoryTransactionFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_site = filters.site || "";
                    d.filter_store = filters.store || "";
                    d.filter_material = filters.material || "";
                    d.filter_type = filters.type || "";
                }',
            ])
            ->parameters($this->parameters(__('No ledger transactions found yet.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('transaction')->title(__('Transaction'))->orderable(false)->searchable(false),
            Column::computed('material')->title(__('Material'))->orderable(false)->searchable(false),
            Column::computed('site_store')->title(__('Site / Store'))->orderable(false)->searchable(false),
            Column::computed('type_label')->title(__('Type'))->orderable(false)->searchable(false),
            Column::computed('quantity_flow')->title(__('In / Out'))->orderable(false)->searchable(false),
            Column::computed('balance_text')->title(__('Balance'))->orderable(false)->searchable(false),
            Column::computed('cost_text')->title(__('Unit / Total Cost'))->orderable(false)->searchable(false),
            Column::computed('actor_text')->title(__('Actor'))->orderable(false)->searchable(false),
            Column::computed('party_text')->title(__('Supplier / Employee'))->orderable(false)->searchable(false),
        ];
    }

    private function transactionColumn(InventoryTransaction $transaction): string
    {
        return new HtmlString(
            '<div class="font-semibold text-[#0F172A]">'.e($transaction->transaction_number).'</div>'.
            '<div class="text-[#8D9BAD]">'.e($transaction->transaction_date?->format('d M Y h:i A') ?: '—').'</div>'
        );
    }

    private function materialColumn(InventoryTransaction $transaction): string
    {
        return new HtmlString(
            '<div class="text-[#0F172A]">'.e($transaction->material?->material_name ?: '—').'</div>'.
            '<div class="text-[#8D9BAD]">'.e($transaction->material?->material_code ?: '—').'</div>'
        );
    }

    private function siteStoreColumn(InventoryTransaction $transaction): string
    {
        return new HtmlString(
            '<div class="text-[#0F172A]">'.e($transaction->site?->site_name ?: '—').'</div>'.
            '<div class="text-[#8D9BAD]">'.e($transaction->store?->store_name ?: '—').'</div>'
        );
    }

    private function actorColumn(InventoryTransaction $transaction): string
    {
        return new HtmlString(
            '<div class="text-[#0F172A]">'.e($transaction->creator?->name ?: '—').'</div>'.
            '<div class="text-[#8D9BAD]">'.e($transaction->approver?->name ?: __('Pending approval')).'</div>'
        );
    }

    private function partyColumn(InventoryTransaction $transaction): string
    {
        return new HtmlString(
            '<div class="text-[#0F172A]">'.e($transaction->supplier?->supplier_name ?: '—').'</div>'.
            '<div class="text-[#8D9BAD]">'.e($transaction->employee?->name ?: '—').'</div>'
        );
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
