<?php

namespace App\DataTables;

use App\Models\InventoryTransaction;
use App\Modules\Reporting\Services\InventoryReportService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class InventoryReportDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('transaction', fn (InventoryTransaction $transaction): HtmlString => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($transaction->transaction_number ?: '—').'</div>'.
                '<div class="text-[#8D9BAD]">'.e($transaction->transaction_date?->format('d M Y, h:i A') ?: '—').'</div>'
            ))
            ->addColumn('site_store', fn (InventoryTransaction $transaction): HtmlString => new HtmlString(
                '<div class="font-medium text-[#0F172A]">'.e($transaction->site?->site_name ?: '—').'</div>'.
                '<div class="text-[#8D9BAD]">'.e($transaction->store?->store_name ?: '—').'</div>'
            ))
            ->addColumn('material', fn (InventoryTransaction $transaction): HtmlString => new HtmlString(
                '<div class="font-medium text-[#0F172A]">'.e($transaction->material?->material_name ?: '—').'</div>'.
                '<div class="text-[#8D9BAD]">'.e($transaction->material?->material_code ?: '—').'</div>'
            ))
            ->addColumn('type_label', fn (InventoryTransaction $transaction): string => e($this->label($transaction->transaction_type?->value ?? $transaction->transaction_type)))
            ->addColumn('quantity_in_text', fn (InventoryTransaction $transaction): string => e(number_format((float) $transaction->quantity_in, 3)))
            ->addColumn('quantity_out_text', fn (InventoryTransaction $transaction): string => e(number_format((float) $transaction->quantity_out, 3)))
            ->rawColumns(['transaction', 'site_store', 'material']);
    }

    public function query(InventoryTransaction $model): Builder
    {
        return app(InventoryReportService::class)
            ->transactionQuery($this->filters(), auth()->user())
            ->with(['site.project', 'store', 'material'])
            ->latest('transaction_date')
            ->latest('id');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('InventoryReportTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.reports.inventory.index'),
                'data' => 'function(d) {
                    var p = new URLSearchParams(window.location.search);
                    d.site_id = p.get("site_id") || "";
                    d.store_id = p.get("store_id") || "";
                    d.material_id = p.get("material_id") || "";
                    d.transaction_type = p.get("transaction_type") || "";
                    d.transfer_status = p.get("transfer_status") || "";
                    d.date_from = p.get("date_from") || "";
                    d.date_to = p.get("date_to") || "";
                }',
            ])
            ->parameters($this->parameters(__('No transactions found for the current filters.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('transaction')->title(__('Transaction'))->orderable(false)->searchable(false),
            Column::computed('site_store')->title(__('Site / Store'))->orderable(false)->searchable(false),
            Column::computed('material')->title(__('Material'))->orderable(false)->searchable(false),
            Column::computed('type_label')->title(__('Type'))->name('transaction_type'),
            Column::computed('quantity_in_text')->title(__('In'))->searchable(false),
            Column::computed('quantity_out_text')->title(__('Out'))->searchable(false),
        ];
    }

    private function filters(): array
    {
        return [
            'site_id' => $this->nullableStringInput('site_id'),
            'store_id' => $this->nullableStringInput('store_id'),
            'material_id' => $this->nullableStringInput('material_id'),
            'transaction_type' => $this->nullableStringInput('transaction_type'),
            'transfer_status' => $this->nullableStringInput('transfer_status'),
            'date_from' => $this->nullableStringInput('date_from'),
            'date_to' => $this->nullableStringInput('date_to'),
        ];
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
            'order' => [[4, 'desc']],
        ];
    }

    private function nullableStringInput(string $key): ?string
    {
        $value = request()->input($key);

        if (! is_scalar($value)) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }
}
