<?php

namespace App\DataTables;

use App\Models\SiteMaterialStock;
use App\Repositories\SiteRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class InventoryStockDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('material', fn (SiteMaterialStock $stock): string => $this->materialColumn($stock))
            ->addColumn('site_store', fn (SiteMaterialStock $stock): string => $this->siteStoreColumn($stock))
            ->addColumn('store_name', fn (SiteMaterialStock $stock): string => e($stock->store?->store_name ?: '—'))
            ->addColumn('quantity_on_hand_badge', fn (SiteMaterialStock $stock): string => $this->quantityOnHandColumn($stock))
            ->addColumn('quantity_reserved_text', fn (SiteMaterialStock $stock): string => e((string) $stock->quantity_reserved))
            ->addColumn('reorder_max_text', fn (SiteMaterialStock $stock): string => e($stock->reorder_level.' / '.($stock->maximum_stock_level ?: '—')))
            ->addColumn('average_cost_text', fn (SiteMaterialStock $stock): string => e((string) $stock->average_cost))
            ->addColumn('last_movement_text', fn (SiteMaterialStock $stock): string => e($stock->last_transaction_at?->format('d M Y h:i A') ?: '—'))
            ->rawColumns(['material', 'site_store', 'quantity_on_hand_badge']);
    }

    public function query(SiteMaterialStock $model)
    {
        $siteIds = $this->accessibleSiteIds();

        return $model->newQuery()
            ->with(['site.project', 'store', 'material.category', 'material.unit'])
            ->whereIn('site_id', $siteIds ?: [0])
            ->when($this->stringInput('filter_site') !== '', fn (Builder $query) => $query->where('site_id', (int) $this->stringInput('filter_site')))
            ->when($this->stringInput('filter_store') !== '', fn (Builder $query) => $query->where('store_id', (int) $this->stringInput('filter_store')))
            ->when($this->stringInput('filter_status') !== '', function (Builder $query) {
                $status = $this->stringInput('filter_status');

                if ($status === 'out') {
                    $query->where('quantity_on_hand', '<=', 0);
                } elseif ($status === 'low') {
                    $query->whereColumn('quantity_on_hand', '<=', 'reorder_level')->where('reorder_level', '>', 0);
                } elseif ($status === 'excess') {
                    $query->whereNotNull('maximum_stock_level')->whereColumn('quantity_on_hand', '>', 'maximum_stock_level');
                }
            })
            ->when($this->stringInput('filter_search') !== '', function (Builder $query) {
                $search = $this->stringInput('filter_search');

                $query->whereHas('material', function (Builder $builder) use ($search) {
                    $builder->where('material_name', 'like', "%{$search}%")
                        ->orWhere('material_code', 'like', "%{$search}%");
                });
            })
            ->latest('last_transaction_at');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('InventoryStocksTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.inventory.stocks.index'),
                'data' => 'function(d) {
                    const filters = window.inventoryStockFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_site = filters.site || "";
                    d.filter_store = filters.store || "";
                    d.filter_status = filters.status || "";
                }',
            ])
            ->parameters($this->parameters(__('No stock balances found yet.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('material')->title(__('Material'))->orderable(false)->searchable(false),
            Column::computed('site_store')->title(__('Project / Site'))->orderable(false)->searchable(false),
            Column::computed('store_name')->title(__('Store'))->orderable(false)->searchable(false),
            Column::computed('quantity_on_hand_badge')->title(__('On Hand'))->orderable(false)->searchable(false),
            Column::computed('quantity_reserved_text')->title(__('Reserved'))->orderable(false)->searchable(false),
            Column::computed('reorder_max_text')->title(__('Reorder / Max'))->orderable(false)->searchable(false),
            Column::computed('average_cost_text')->title(__('Average Cost'))->orderable(false)->searchable(false),
            Column::computed('last_movement_text')->title(__('Last Movement'))->orderable(false)->searchable(false),
        ];
    }

    private function materialColumn(SiteMaterialStock $stock): string
    {
        $unit = $stock->material?->unit?->symbol ? ' / '.$stock->material->unit->symbol : '';

        return new HtmlString(
            '<div class="font-semibold text-[#0F172A]">'.e($stock->material?->material_name ?: '—').'</div>'.
            '<div class="text-[#8D9BAD]">'.e(($stock->material?->material_code ?: '—').$unit).'</div>'
        );
    }

    private function siteStoreColumn(SiteMaterialStock $stock): string
    {
        return new HtmlString(
            '<div class="text-[#0F172A]">'.e($stock->site?->project?->project_name ?: '—').'</div>'.
            '<div class="text-[#8D9BAD]">'.e($stock->site?->site_name ?: '—').'</div>'
        );
    }

    private function quantityOnHandColumn(SiteMaterialStock $stock): string
    {
        $isOut = (float) $stock->quantity_on_hand <= 0;
        $isLow = ! $isOut && (float) $stock->reorder_level > 0 && (float) $stock->quantity_on_hand <= (float) $stock->reorder_level;
        $isExcess = $stock->maximum_stock_level !== null && (float) $stock->quantity_on_hand > (float) $stock->maximum_stock_level;

        $class = $isOut ? 'text-[#DC2626]' : ($isLow ? 'text-[#D97706]' : ($isExcess ? 'text-[#2563EB]' : 'text-[#0F172A]'));

        return '<span class="font-semibold '.$class.'">'.e((string) $stock->quantity_on_hand).'</span>';
    }

    private function accessibleSiteIds(): array
    {
        return SiteRepository::accessibleQuery(auth()->user())->pluck('sites.id')->all();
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
