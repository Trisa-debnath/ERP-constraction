<?php

namespace App\DataTables;

use App\Models\MaterialTransfer;
use App\Repositories\SiteRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class MaterialTransferDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('transfer_summary', fn (MaterialTransfer $transfer): string => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($transfer->transfer_number).'</div>'.
                '<div class="text-[#8D9BAD]">'.e(Str::limit($transfer->remarks, 48)).'</div>'
            ))
            ->addColumn('route_summary', fn (MaterialTransfer $transfer): string => new HtmlString(
                '<div>'.e(($transfer->sourceSite?->site_name ?? '—').' / '.($transfer->sourceStore?->store_name ?? '—')).'</div>'.
                '<div class="text-[#8D9BAD]">'.e(__('to')).' '.e(($transfer->destinationSite?->site_name ?? '—').' / '.($transfer->destinationStore?->store_name ?? '—')).'</div>'
            ))
            ->addColumn('requester_name', fn (MaterialTransfer $transfer): string => e($transfer->requester?->name ?: '—'))
            ->addColumn('transfer_date_text', fn (MaterialTransfer $transfer): string => e($transfer->transfer_date?->format('d M Y') ?: '—'))
            ->addColumn('status_badge', fn (MaterialTransfer $transfer): string => $this->statusBadge($transfer->status?->value ?? $transfer->status))
            ->addColumn('dispatch_receive', fn (MaterialTransfer $transfer): string => e($transfer->items->sum('quantity_dispatched').' / '.$transfer->items->sum('quantity_received')))
            ->addColumn('actions', fn (MaterialTransfer $transfer): string => auth()->user()?->can('admin.material-transfers.show')
                ? '<a href="'.e(route('admin.material-transfers.show', $transfer)).'" class="text-[#F59E0B] font-medium">'.e(__('Open')).'</a>'
                : 'N/A')
            ->rawColumns(['transfer_summary', 'route_summary', 'status_badge', 'actions']);
    }

    public function query(MaterialTransfer $model)
    {
        $siteIds = array_keys($this->accessibleSites());

        return $model->newQuery()
            ->where(function (Builder $query) use ($siteIds) {
                $query->whereIn('source_site_id', $siteIds ?: [0])
                    ->orWhereIn('destination_site_id', $siteIds ?: [0]);
            })
            ->with(['sourceSite.project', 'sourceStore', 'destinationSite.project', 'destinationStore', 'requester', 'items.material'])
            ->when($this->stringInput('filter_status') !== '', fn (Builder $query) => $query->where('status', $this->stringInput('filter_status')))
            ->when($this->stringInput('filter_site') !== '', function (Builder $query) {
                $siteId = (int) $this->stringInput('filter_site');
                $query->where(fn (Builder $builder) => $builder->where('source_site_id', $siteId)->orWhere('destination_site_id', $siteId));
            })
            ->when($this->stringInput('filter_search') !== '', function (Builder $query) {
                $search = $this->stringInput('filter_search');

                $query->where(function (Builder $builder) use ($search) {
                    $builder->where('transfer_number', 'like', "%{$search}%")
                        ->orWhere('remarks', 'like', "%{$search}%");
                });
            })
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('MaterialTransfersTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.material-transfers.index'),
                'data' => 'function(d) {
                    const filters = window.materialTransferFilters || {};
                    d.filter_site = filters.site || "";
                    d.filter_status = filters.status || "";
                    d.filter_search = filters.search || "";
                }',
            ])
            ->parameters($this->parameters(__('No material transfers matched your filters.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('transfer_summary')->title(__('Transfer Number'))->orderable(false)->searchable(false),
            Column::computed('route_summary')->title(__('Route'))->orderable(false)->searchable(false),
            Column::computed('requester_name')->title(__('Requester'))->orderable(false)->searchable(false),
            Column::computed('transfer_date_text')->title(__('Transfer Date'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('dispatch_receive')->title(__('Dispatched / Received'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Action'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function accessibleSites(): array
    {
        return SiteRepository::accessibleQuery(auth()->user())->orderBy('site_name')->pluck('site_name', 'sites.id')->all();
    }

    private function statusBadge(?string $status): string
    {
        [$bg, $text] = match ($status) {
            'completed' => ['bg-[#ECFDF5]', 'text-[#059669]'],
            'rejected', 'cancelled' => ['bg-[#FEF2F2]', 'text-[#DC2626]'],
            'in_transit', 'partially_received' => ['bg-[#DBEAFE]', 'text-[#1D4ED8]'],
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
