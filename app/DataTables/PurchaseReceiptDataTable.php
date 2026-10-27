<?php

namespace App\DataTables;

use App\Models\PurchaseReceipt;
use App\Repositories\SiteRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PurchaseReceiptDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('receipt_summary', fn (PurchaseReceipt $receipt): string => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($receipt->receipt_number).'</div>'.
                '<div class="text-[#8D9BAD]">'.e($receipt->supplier_invoice_number ?: '—').'</div>'
            ))
            ->addColumn('reorder_number', fn (PurchaseReceipt $receipt): string => e($receipt->purchaseRequest?->reorder_number ?: '—'))
            ->addColumn('supplier_name', fn (PurchaseReceipt $receipt): string => e($receipt->supplier?->supplier_name ?: '—'))
            ->addColumn('received_date_text', fn (PurchaseReceipt $receipt): string => e($receipt->received_date?->format('d M Y') ?: '—'))
            ->addColumn('accepted_qty', fn (PurchaseReceipt $receipt): string => number_format((float) $receipt->items_sum_accepted_quantity, 3))
            ->addColumn('actions', function (PurchaseReceipt $receipt): string {
                $actions = '<div class="flex items-center justify-end gap-3">';
                if (auth()->user()?->can('admin.purchasing.receipts.show')) {
                    $actions .= '<a href="'.e(route('admin.purchasing.receipts.show', $receipt)).'" class="text-[#F59E0B] font-medium">'.e(__('View')).'</a>';
                }
                if (auth()->user()?->can('admin.purchasing.receipts.print')) {
                    $actions .= '<a href="'.e(route('admin.purchasing.receipts.print', $receipt)).'" target="_blank" class="text-[#475467] font-medium">'.e(__('Print')).'</a>';
                }
                return $actions.'</div>';
            })
            ->rawColumns(['receipt_summary', 'actions']);
    }

    public function query(PurchaseReceipt $model)
    {
        $siteIds = array_keys($this->accessibleSites());

        return $model->newQuery()
            ->whereIn('site_id', $siteIds ?: [0])
            ->with(['site.project', 'store', 'supplier', 'purchaseRequest', 'receiver'])
            ->withSum('items', 'accepted_quantity')
            ->when($this->stringInput('filter_site') !== '', fn (Builder $query) => $query->where('site_id', (int) $this->stringInput('filter_site')))
            ->when($this->stringInput('filter_search') !== '', function (Builder $query) {
                $search = $this->stringInput('filter_search');

                $query->where(function (Builder $builder) use ($search) {
                    $builder->where('receipt_number', 'like', "%{$search}%")
                        ->orWhere('supplier_invoice_number', 'like', "%{$search}%")
                        ->orWhere('supplier_reference', 'like', "%{$search}%");
                });
            })
            ->latest('received_date');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('PurchaseReceiptsTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.purchasing.receipts.index'),
                'data' => 'function(d) {
                    const filters = window.purchaseReceiptFilters || {};
                    d.filter_site = filters.site || "";
                    d.filter_search = filters.search || "";
                }',
            ])
            ->parameters($this->parameters(__('No goods receipts found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('receipt_summary')->title(__('Receipt'))->orderable(false)->searchable(false),
            Column::computed('reorder_number')->title(__('Reorder'))->orderable(false)->searchable(false),
            Column::computed('supplier_name')->title(__('Supplier'))->orderable(false)->searchable(false),
            Column::computed('received_date_text')->title(__('Received Date'))->orderable(false)->searchable(false),
            Column::computed('accepted_qty')->title(__('Accepted Qty'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Actions'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function accessibleSites(): array
    {
        return SiteRepository::accessibleQuery(auth()->user())->orderBy('site_name')->pluck('site_name', 'sites.id')->all();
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
