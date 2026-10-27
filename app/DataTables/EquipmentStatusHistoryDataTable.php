<?php

namespace App\DataTables;

use App\Models\EquipmentStatusHistory;
use App\Repositories\EquipmentRepository;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class EquipmentStatusHistoryDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('changed_time', fn (EquipmentStatusHistory $history): string => e($history->changed_at?->format('d M Y, h:i A') ?? '—'))
            ->addColumn('equipment_summary', fn (EquipmentStatusHistory $history): HtmlString => new HtmlString(
                '<div class="font-semibold text-[#0F172A]">'.e($history->equipment?->equipment_name ?? '—').'</div>'.
                '<div class="text-[#8D9BAD]">'.e($history->equipment?->equipment_code ?? '—').'</div>'
            ))
            ->addColumn('action_type', fn (EquipmentStatusHistory $history): string => e(str($history->action_type)->replace('_', ' ')->title()))
            ->addColumn('status_change', fn (EquipmentStatusHistory $history): HtmlString => new HtmlString(
                '<div class="capitalize">'.
                e($history->from_status?->value ? str($history->from_status->value)->replace('_', ' ')->title() : __('Initial')).
                ' &rarr; '.
                e($history->to_status?->value ? str($history->to_status->value)->replace('_', ' ')->title() : __('No change')).
                '</div>'
            ))
            ->addColumn('site_name', fn (EquipmentStatusHistory $history): string => e($history->site?->site_name ?? __('No site context')))
            ->addColumn('changed_by', fn (EquipmentStatusHistory $history): string => e($history->changedBy?->name ?? __('System')))
            ->rawColumns(['equipment_summary', 'status_change']);
    }

    public function query(EquipmentStatusHistory $model)
    {
        $equipmentIds = EquipmentRepository::accessibleQuery(auth()->user())->pluck('equipment.id');

        return $model->newQuery()
            ->with(['equipment.category', 'site.project', 'changedBy'])
            ->whereIn('equipment_id', $equipmentIds)
            ->when($this->stringInput('filter_search') !== '', function ($query) {
                $search = $this->stringInput('filter_search');

                $query->whereHas('equipment', function ($equipmentQuery) use ($search) {
                    $equipmentQuery->where('equipment_name', 'like', "%{$search}%")
                        ->orWhere('equipment_code', 'like', "%{$search}%");
                });
            })
            ->when($this->stringInput('filter_equipment') !== '', fn ($query) => $query->where('equipment_id', (int) $this->stringInput('filter_equipment')))
            ->when($this->stringInput('filter_site') !== '', fn ($query) => $query->where('site_id', (int) $this->stringInput('filter_site')))
            ->when($this->stringInput('filter_status') !== '', fn ($query) => $query->where('to_status', $this->stringInput('filter_status')))
            ->latest('changed_at');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('EquipmentStatusHistoryTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.equipment.status-history.index'),
                'data' => 'function(d) {
                    const filters = window.equipmentStatusHistoryFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_equipment = filters.equipment || "";
                    d.filter_site = filters.site || "";
                    d.filter_status = filters.status || "";
                }',
            ])
            ->parameters($this->parameters(__('No status history recorded yet.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('changed_time')->title(__('Changed At'))->orderable(false)->searchable(false),
            Column::computed('equipment_summary')->title(__('Equipment'))->orderable(false)->searchable(false),
            Column::computed('action_type')->title(__('Action'))->orderable(false)->searchable(false),
            Column::computed('status_change')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('site_name')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('changed_by')->title(__('Changed By'))->orderable(false)->searchable(false),
        ];
    }

    // private function actions(EquipmentStatusHistory $history): string
    // {
    //     $actions = '<div class="inline-flex items-center gap-3">';

    //     if (auth()->user()?->can('admin.equipment.assets.show') && $history->equipment) {
    //         $actions .= '<a href="'.e(route('admin.equipment.assets.show', $history->equipment)).'" class="text-[#0F766E] font-medium">'.e(__('View Equipment')).'</a>';
    //     }

    //     return $actions.'</div>';
    // }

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
