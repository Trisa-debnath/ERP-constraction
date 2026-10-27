<?php

namespace App\DataTables;

use App\Models\StockAdjustment;
use App\Repositories\SiteRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class InventoryStockAdjustmentDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('adjustment', fn (StockAdjustment $adjustment): string => $this->adjustmentColumn($adjustment))
            ->addColumn('site_store', fn (StockAdjustment $adjustment): string => $this->siteStoreColumn($adjustment))
            ->addColumn('reason_text', fn (StockAdjustment $adjustment): string => e($adjustment->reason))
            ->addColumn('items_total', fn (StockAdjustment $adjustment): string => (string) $adjustment->items_count)
            ->addColumn('requester_name', fn (StockAdjustment $adjustment): string => e($adjustment->requester?->name ?: '—'))
            ->addColumn('status_badge', fn (StockAdjustment $adjustment): string => $this->statusBadge($adjustment->status?->value ?? $adjustment->status))
            ->addColumn('actions', fn (StockAdjustment $adjustment): string => auth()->user()?->can('admin.stock-adjustments.show')
                ? '<a href="'.e(route('admin.stock-adjustments.show', $adjustment)).'" class="text-[#F59E0B] font-medium">'.e(__('View')).'</a>'
                : '—')
            ->rawColumns(['adjustment', 'site_store', 'status_badge', 'actions']);
    }

    public function query(StockAdjustment $model)
    {
        $siteIds = SiteRepository::accessibleQuery(auth()->user())->pluck('sites.id')->all();

        return $model->newQuery()
            ->with(['site.project', 'store', 'requester', 'approver'])
            ->withCount('items')
            ->whereIn('site_id', $siteIds ?: [0])
            ->when($this->stringInput('filter_status') !== '', fn (Builder $query) => $query->where('status', $this->stringInput('filter_status')))
            ->when($this->stringInput('filter_site') !== '', fn (Builder $query) => $query->where('site_id', (int) $this->stringInput('filter_site')))
            ->when($this->stringInput('filter_search') !== '', function (Builder $query) {
                $search = $this->stringInput('filter_search');

                $query->where(function (Builder $builder) use ($search) {
                    $builder->where('adjustment_number', 'like', "%{$search}%")
                        ->orWhere('reason', 'like', "%{$search}%");
                });
            })
            ->latest('adjustment_date');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('InventoryStockAdjustmentsTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.stock-adjustments.index'),
                'data' => 'function(d) {
                    const filters = window.inventoryAdjustmentFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_site = filters.site || "";
                    d.filter_status = filters.status || "";
                }',
            ])
            ->parameters($this->parameters(__('No stock adjustment requests found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('adjustment')->title(__('Adjustment'))->orderable(false)->searchable(false),
            Column::computed('site_store')->title(__('Site / Store'))->orderable(false)->searchable(false),
            Column::computed('reason_text')->title(__('Reason'))->orderable(false)->searchable(false),
            Column::computed('items_total')->title(__('Items'))->orderable(false)->searchable(false),
            Column::computed('requester_name')->title(__('Requested By'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Action'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function adjustmentColumn(StockAdjustment $adjustment): string
    {
        return new HtmlString(
            '<div class="font-semibold text-[#0F172A]">'.e($adjustment->adjustment_number).'</div>'.
            '<div class="text-[#8D9BAD]">'.e($adjustment->adjustment_date?->format('d M Y') ?: '—').'</div>'
        );
    }

    private function siteStoreColumn(StockAdjustment $adjustment): string
    {
        return new HtmlString(
            '<div class="text-[#0F172A]">'.e($adjustment->site?->site_name ?: '—').'</div>'.
            '<div class="text-[#8D9BAD]">'.e($adjustment->store?->store_name ?: '—').'</div>'
        );
    }

    private function statusBadge(?string $status): string
    {
        [$bg, $text] = match ($status) {
            'approved' => ['bg-[#ECFDF5]', 'text-[#059669]'],
            'rejected' => ['bg-[#FEF2F2]', 'text-[#DC2626]'],
            'pending' => ['bg-[#FEF3C7]', 'text-[#B45309]'],
            default => ['bg-[#DBEAFE]', 'text-[#1D4ED8]'],
        };

        return '<span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold '.$bg.' '.$text.'">'.e($this->label($status)).'</span>';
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
