<?php

namespace App\DataTables;

use App\Models\PurchaseReturn;
use App\Repositories\SiteRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PurchaseReturnDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('return_summary', fn (PurchaseReturn $return): string => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($return->return_number).'</div>'.
                '<div class="text-[#8D9BAD]">'.e($return->receipt?->receipt_number ?? '—').'</div>'
            ))
            ->addColumn('supplier_name', fn (PurchaseReturn $return): string => e($return->supplier?->supplier_name ?? '—'))
            ->addColumn('site_name', fn (PurchaseReturn $return): string => e($return->site?->site_name ?? '—'))
            ->addColumn('status_text', function (PurchaseReturn $return): string {
                $color = match ($return->status?->value) {
                    'draft' => 'bg-gray-100 text-gray-700',
                    'pending_approval' => 'bg-amber-100 text-amber-700',
                    'completed' => 'bg-green-100 text-green-700',
                    'cancelled' => 'bg-red-100 text-red-700',
                    default => 'bg-gray-100 text-gray-700',
                };

                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium '.$color.'">'.e($return->status?->label() ?? $return->status).'</span>';
            })
            ->addColumn('created_at_text', fn (PurchaseReturn $return): string => e($return->created_at?->format('d M Y') ?? '—'))
            ->addColumn('actions', function (PurchaseReturn $return): string {
                $actions = '<div class="flex items-center justify-end gap-3">';
                if (auth()->user()?->can('admin.purchasing.returns.show')) {
                    $actions .= '<a href="'.e(route('admin.purchasing.returns.show', $return)).'" class="text-[#F59E0B] font-medium">'.e(__('View')).'</a>';
                }
                return $actions.'</div>';
            })
            ->rawColumns(['return_summary', 'status_text', 'actions']);
    }

    public function query(PurchaseReturn $model)
    {
        $siteIds = array_keys($this->accessibleSites());

        return $model->newQuery()
            ->whereIn('site_id', $siteIds ?: [0])
            ->with(['site', 'store', 'supplier', 'receipt', 'requester'])
            ->when($this->stringInput('filter_site') !== '', fn (Builder $query) => $query->where('site_id', (int) $this->stringInput('filter_site')))
            ->when($this->stringInput('filter_search') !== '', function (Builder $query) {
                $search = $this->stringInput('filter_search');

                $query->where(function (Builder $builder) use ($search) {
                    $builder->where('return_number', 'like', "%{$search}%")
                        ->orWhereHas('receipt', fn (Builder $q) => $q->where('receipt_number', 'like', "%{$search}%"));
                });
            })
            ->latest('created_at');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('PurchaseReturnsTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.purchasing.returns.index'),
                'data' => 'function(d) {
                    const filters = window.purchaseReturnFilters || {};
                    d.filter_site = filters.site || "";
                    d.filter_search = filters.search || "";
                }',
            ])
            ->parameters($this->parameters(__('No purchase returns found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('return_summary')->title(__('Return'))->orderable(false)->searchable(false),
            Column::computed('supplier_name')->title(__('Supplier'))->orderable(false)->searchable(false),
            Column::computed('site_name')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('status_text')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('created_at_text')->title(__('Created'))->orderable(false)->searchable(false),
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
