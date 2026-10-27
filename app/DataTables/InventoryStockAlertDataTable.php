<?php

namespace App\DataTables;

use App\Models\StockAlert;
use App\Repositories\SiteRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class InventoryStockAlertDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('material', fn (StockAlert $alert): string => $this->materialColumn($alert))
            ->addColumn('store_summary', fn (StockAlert $alert): string => $this->storeColumn($alert))
            ->addColumn('alert_type_label', fn (StockAlert $alert): string => e($this->label($alert->alert_type?->value ?? $alert->alert_type)))
            ->addColumn('quantity_threshold', fn (StockAlert $alert): string => e($alert->quantity_on_hand.' / '.($alert->threshold_quantity ?: '—')))
            ->addColumn('detected_at_text', fn (StockAlert $alert): string => e($alert->detected_at?->format('d M Y h:i A') ?: '—'))
            ->addColumn('status_badge', fn (StockAlert $alert): string => $this->statusBadge($alert->status?->value ?? $alert->status))
            ->addColumn('actions', fn (StockAlert $alert): string => $this->actions($alert))
            ->rawColumns(['material', 'store_summary', 'status_badge', 'actions']);
    }

    public function query(StockAlert $model)
    {
        $siteIds = SiteRepository::accessibleQuery(auth()->user())->pluck('sites.id')->all();

        return $model->newQuery()
            ->with(['site.project', 'store', 'material.unit', 'acknowledgedBy'])
            ->whereIn('site_id', $siteIds ?: [0])
            ->when($this->stringInput('filter_status') !== '', fn (Builder $query) => $query->where('status', $this->stringInput('filter_status')))
            ->when($this->stringInput('filter_type') !== '', fn (Builder $query) => $query->where('alert_type', $this->stringInput('filter_type')))
            ->when($this->stringInput('filter_store') !== '', fn (Builder $query) => $query->where('store_id', (int) $this->stringInput('filter_store')))
            ->latest('detected_at');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('InventoryStockAlertsTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.stock-alerts.index'),
                'data' => 'function(d) {
                    const filters = window.inventoryAlertFilters || {};
                    d.filter_status = filters.status || "";
                    d.filter_type = filters.type || "";
                    d.filter_store = filters.store || "";
                }',
            ])
            ->parameters($this->parameters(__('No stock alerts found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('material')->title(__('Material'))->orderable(false)->searchable(false),
            Column::computed('store_summary')->title(__('Store'))->orderable(false)->searchable(false),
            Column::computed('alert_type_label')->title(__('Alert'))->orderable(false)->searchable(false),
            Column::computed('quantity_threshold')->title(__('Qty / Threshold'))->orderable(false)->searchable(false),
            Column::computed('detected_at_text')->title(__('Detected'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Actions'))->orderable(false)->searchable(false),
        ];
    }

    private function materialColumn(StockAlert $alert): string
    {
        return new HtmlString(
            '<div class="font-semibold text-[#0F172A]">'.e($alert->material?->material_name ?: '—').'</div>'.
            '<div class="text-[#8D9BAD]">'.e($alert->material?->material_code ?: '—').'</div>'
        );
    }

    private function storeColumn(StockAlert $alert): string
    {
        return new HtmlString(
            '<div class="text-[#0F172A]">'.e($alert->site?->site_name ?: '—').'</div>'.
            '<div class="text-[#8D9BAD]">'.e($alert->store?->store_name ?: '—').'</div>'
        );
    }

    private function statusBadge(?string $status): string
    {
        [$bg, $text] = match ($status) {
            'open' => ['bg-[#FEF3C7]', 'text-[#B45309]'],
            'acknowledged' => ['bg-[#DBEAFE]', 'text-[#1D4ED8]'],
            'resolved' => ['bg-[#ECFDF5]', 'text-[#059669]'],
            default => ['bg-[#F1F5F9]', 'text-[#64748B]'],
        };

        return '<span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold '.$bg.' '.$text.'">'.e($this->label($status)).'</span>';
    }

    private function actions(StockAlert $alert): string
    {
        $status = $alert->status?->value ?? $alert->status;
        $actions = '<div class="flex items-center justify-end gap-2 flex-wrap">';

        if ($status === 'open' && auth()->user()?->can('admin.purchasing.reorders.store')) {
            $actions .= '<a href="'.e(route('admin.purchasing.reorders.create', ['alert' => $alert->id])).'" class="text-[#2563EB] font-medium">'.e(__('Create Reorder')).'</a>';
        }

        if ($status === 'open' && auth()->user()?->can('admin.stock-alerts.acknowledge')) {
            $actions .= $this->patchForm(route('admin.stock-alerts.acknowledge', $alert), __('Acknowledge'), 'text-[#D97706]');
        }

        if (in_array($status, ['open', 'acknowledged'], true) && auth()->user()?->can('admin.stock-alerts.resolve')) {
            $actions .= $this->patchForm(route('admin.stock-alerts.resolve', $alert), __('Resolve'), 'text-[#059669]');
        }

        if (in_array($status, ['open', 'acknowledged'], true) && auth()->user()?->can('admin.stock-alerts.ignore')) {
            $actions .= $this->patchForm(route('admin.stock-alerts.ignore', $alert), __('Ignore'), 'text-[#64748B]');
        }

        return $actions.'</div>';
    }

    private function patchForm(string $url, string $label, string $class): string
    {
        return '<form action="'.e($url).'" method="POST">'.
            csrf_field().
            method_field('PATCH').
            '<button type="submit" class="'.e($class).' font-medium">'.e($label).'</button>'.
            '</form>';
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
