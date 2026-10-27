<?php

namespace App\DataTables;

use App\Models\Occupant;
use App\Modules\Occupancy\Filters\OccupantFilter;
use App\Repositories\OccupantRepository;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class OccupantDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('name', fn (Occupant $occupant): string => view('admin.occupancy.occupants.partials.name', compact('occupant'))->render())
            ->addColumn('type_label', fn (Occupant $occupant): string => $occupant->type?->name ? str($occupant->type->name)->replace('_', ' ')->title()->toString() : '—')
            ->addColumn('site_name', fn (Occupant $occupant): string => $occupant->activeAllocation?->site?->site_name ?? '—')
            ->addColumn('occupancy_state_badge', fn (Occupant $occupant): string => view('admin.occupancy.occupants.partials.occupancy-state', compact('occupant'))->render())
            ->addColumn('record_status_badge', fn (Occupant $occupant): string => view('admin.occupancy.occupants.partials.record-status', compact('occupant'))->render())
            ->addColumn('actions', fn (Occupant $occupant): string => view('admin.occupancy.occupants.partials.actions', compact('occupant'))->render())
            ->rawColumns(['name', 'occupancy_state_badge', 'record_status_badge', 'actions']);
    }

    public function query(Occupant $model)
    {
        $query = OccupantRepository::accessibleQuery(auth()->user())
            ->select('occupants.*')
            ->latest();

        return (new OccupantFilter(request()->only(['search', 'type', 'status', 'site', 'occupancy_state'])))->apply($query);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('OccupantTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.occupancy.occupants.index'),
                'data' => 'function(d) {
                    d.search = window.occupantSearch || "";
                    d.type = window.occupantType || "";
                    d.status = window.occupantStatus || "";
                    d.site = window.occupantSite || "";
                    d.occupancy_state = window.occupantOccupancyState || "";
                }',
            ])
            ->orderBy(1, 'desc')
            ->parameters([
                'dom' => "<'dt-top-row'<'dt-length'l><'dt-filter'f>>tr<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
                'responsive' => true,
                'autoWidth' => false,
            ]);
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false),
            Column::computed('name')->title(__('Occupant'))->orderable(false),
            Column::computed('type_label')->title(__('Type'))->orderable(false)->searchable(false),
            Column::computed('site_name')->title(__('Active Site'))->orderable(false)->searchable(false),
            Column::computed('occupancy_state_badge')->title(__('Occupancy State'))->orderable(false)->searchable(false),
            Column::computed('record_status_badge')->title(__('Record Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Actions'))->orderable(false)->searchable(false),
        ];
    }
}
