<?php

namespace App\DataTables;

use App\Models\PurchaseReorderRequest;
use App\Repositories\SiteRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class PurchaseReorderDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('request_summary', fn (PurchaseReorderRequest $purchaseRequest): string => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($purchaseRequest->reorder_number).'</div>'.
                '<div class="text-[#8D9BAD]">'.e($purchaseRequest->created_at?->format('d M Y h:i A') ?: '—').'</div>'
            ))
            ->addColumn('site_store', fn (PurchaseReorderRequest $purchaseRequest): string => new HtmlString(
                '<div>'.e($purchaseRequest->site?->site_name ?? '—').'</div>'.
                '<div class="text-[#8D9BAD]">'.e($purchaseRequest->store?->store_name ?? '—').'</div>'
            ))
            ->addColumn('requester_name', fn (PurchaseReorderRequest $purchaseRequest): string => e($purchaseRequest->requester?->name ?? '—'))
            ->addColumn('required_date_text', fn (PurchaseReorderRequest $purchaseRequest): string => e($purchaseRequest->required_date?->format('d M Y') ?: '—'))
            ->addColumn('items_total', fn (PurchaseReorderRequest $purchaseRequest): string => (string) $purchaseRequest->items_count)
            ->addColumn('status_badge', fn (PurchaseReorderRequest $purchaseRequest): string => $this->statusBadge($purchaseRequest->status?->value ?? $purchaseRequest->status))
            ->addColumn('actions', fn (PurchaseReorderRequest $purchaseRequest): string => $this->actions($purchaseRequest))
            ->rawColumns(['request_summary', 'site_store', 'status_badge', 'actions']);
    }

    public function query(PurchaseReorderRequest $model)
    {
        $siteIds = array_keys($this->accessibleSites());

        return $model->newQuery()
            ->whereIn('site_id', $siteIds ?: [0])
            ->with(['site.project', 'store', 'requester', 'authorizer'])
            ->withCount('items')
            ->when($this->stringInput('filter_status') !== '', fn (Builder $query) => $query->where('status', $this->stringInput('filter_status')))
            ->when($this->stringInput('filter_site') !== '', fn (Builder $query) => $query->where('site_id', (int) $this->stringInput('filter_site')))
            ->when($this->stringInput('filter_search') !== '', function (Builder $query) {
                $search = $this->stringInput('filter_search');

                $query->where(function (Builder $builder) use ($search) {
                    $builder->where('reorder_number', 'like', "%{$search}%")
                        ->orWhere('remarks', 'like', "%{$search}%");
                });
            })
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('PurchaseReordersTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.purchasing.reorders.index'),
                'data' => 'function(d) {
                    const filters = window.purchaseReorderFilters || {};
                    d.filter_site = filters.site || "";
                    d.filter_status = filters.status || "";
                    d.filter_search = filters.search || "";
                }',
            ])
            ->parameters($this->parameters(__('No reorder requests found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('request_summary')->title(__('Request'))->orderable(false)->searchable(false),
            Column::computed('site_store')->title(__('Site / Store'))->orderable(false)->searchable(false),
            Column::computed('requester_name')->title(__('Requester'))->orderable(false)->searchable(false),
            Column::computed('required_date_text')->title(__('Required Date'))->orderable(false)->searchable(false),
            Column::computed('items_total')->title(__('Items'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Actions'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function actions(PurchaseReorderRequest $purchaseRequest): string
    {
        $actions = '<div class="flex items-center justify-end gap-3">';
        if (auth()->user()?->can('admin.purchasing.reorders.show')) {
            $actions .= '<a href="'.e(route('admin.purchasing.reorders.show', $purchaseRequest)).'" class="text-[#F59E0B] font-medium">'.e(__('View')).'</a>';
        }

        $status = $purchaseRequest->status?->value ?? $purchaseRequest->status;

        if (in_array($status, ['approved', 'purchased'], true) && auth()->user()?->can('admin.purchasing.receipts.store')) {
            $actions .= '<a href="'.e(route('admin.purchasing.receipts.create', ['purchase_request_id' => $purchaseRequest->id])).'" class="text-[#059669] font-medium">'.e(__('Receive')).'</a>';
        }

        return $actions.'</div>';
    }

    private function accessibleSites(): array
    {
        return SiteRepository::accessibleQuery(auth()->user())->orderBy('site_name')->pluck('site_name', 'sites.id')->all();
    }

    private function statusBadge(?string $status): string
    {
        [$bg, $text] = match ($status) {
            'approved', 'purchased', 'closed' => ['bg-[#ECFDF5]', 'text-[#059669]'],
            'rejected' => ['bg-[#FEF2F2]', 'text-[#DC2626]'],
            'draft' => ['bg-[#F1F5F9]', 'text-[#64748B]'],
            default => ['bg-[#FEF3C7]', 'text-[#B45309]'],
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
