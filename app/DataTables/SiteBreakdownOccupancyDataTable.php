<?php

namespace App\DataTables;

use App\Modules\Occupancy\Services\OccupancyReportService;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class SiteBreakdownOccupancyDataTable extends DataTable
{
    public function __construct(
        private readonly OccupancyReportService $occupancyReportService,
    ) {}

    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addIndexColumn()
            ->editColumn('allocated_from', fn ($row) => $this->date($row->allocated_from))
            ->editColumn('expected_release_date', fn ($row) => $this->date($row->expected_release_date))
            ->editColumn('occupant_type', fn ($row) => $this->occupancyReportService->occupantTypeLabel($row->occupant_type))
            ->editColumn('occupant_status', fn ($row) => $this->occupancyReportService->recordStatusLabel($row->occupant_status))
            ->filterColumn('occupant_type', function ($query, $keyword) {
                $query->where('report_occupants.type', 'like', '%'.$keyword.'%');
            })
            ->filterColumn('occupant_status', function ($query, $keyword) {
                $query->where('report_occupants.status', 'like', '%'.$keyword.'%');
            });
    }

    public function query()
    {
        return $this->occupancyReportService->siteBreakdownTableQuery($this->filters(), auth()->user());
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('SiteBreakdownOccupancyReportTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.occupancy.reports.site-breakdown.index'),
                'data' => 'function(d) {
                    var p = new URLSearchParams(window.location.search);
                    d.site_id = p.get("site_id") || "";
                    d.occupant_type = p.get("occupant_type") || "";
                    d.occupant_status = p.get("occupant_status") || "";
                    d.date_from = p.get("date_from") || "";
                    d.date_to = p.get("date_to") || "";
                    d.search = p.get("search") || "";
                }',
            ])
            ->parameters($this->parameters(__('No active occupancy allocations found for the current filters.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::make('site_name')->title(__('Site')),
            Column::make('project_name')->title(__('Project')),
            Column::make('occupant_type')->title(__('Occupant Type')),
            Column::make('occupant_name')->title(__('Occupant Name')),
            Column::make('occupant_code')->title(__('Occupant Code')),
            Column::make('contact_number')->title(__('Contact Number')),
            Column::make('allocation_area')->title(__('Allocation Area')),
            Column::make('allocated_from')->title(__('Allocated From')),
            Column::make('expected_release_date')->title(__('Expected Release Date')),
            Column::make('occupant_status')->title(__('Status')),
        ];
    }

    private function filters(): array
    {
        return collect(['site_id', 'occupant_type', 'occupant_status', 'date_from', 'date_to', 'search'])
            ->mapWithKeys(fn (string $key) => [$key => $this->input($key)])
            ->all();
    }

    private function input(string $key): ?string
    {
        $value = request()->input($key);

        if (! is_scalar($value)) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private function date(mixed $value): string
    {
        return filled($value) ? \Illuminate\Support\Carbon::parse($value)->format('d M Y') : '—';
    }

    private function parameters(string $emptyTable): array
    {
        return [
            'dom' => "B<'dt-top-row'<'dt-length'l><'dt-filter'f>>tr<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
            'buttons' => ['colvis'],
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
            'searchDelay' => 350,
            'stateSave' => true,
            'order' => [[1, 'asc'], [4, 'asc']],
        ];
    }
}
