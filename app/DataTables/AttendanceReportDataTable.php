<?php

namespace App\DataTables;

use App\Modules\Attendance\Services\AttendanceReportService;
use Illuminate\Support\Collection;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class AttendanceReportDataTable extends DataTable
{
    public function __construct(
        private readonly AttendanceReportService $attendanceReportService,
    ) {}

    public function dataTable($query)
    {
        $dataTable = datatables()
            ->collection(collect($query))
            ->addColumn('employee', fn (object $row): string => view('admin.attendance.reports.partials.employee', ['employee' => $row->employee])->render());

        foreach ($this->dayColumns() as $column) {
            $key = 'day_'.$column['day'];
            $dataTable->editColumn($key, fn (object $row): string => view('admin.attendance.reports.partials.status-cell', ['cell' => $row->{$key}])->render());
        }

        return $dataTable->rawColumns(array_merge(['employee'], $this->dayColumns()->map(fn (array $column) => 'day_'.$column['day'])->all()));
    }

    public function query(): Collection
    {
        return $this->attendanceReportService->tableRows($this->filters(), auth()->user());
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('AttendanceReportTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.attendance.reports.index'),
                'data' => 'function(d) {
                    var p = new URLSearchParams(window.location.search);
                    p.forEach(function(value, key) { d[key] = value; });
                }',
            ])
            ->parameters([
                'dom' => "<'dt-top-row'<'dt-length'l><'dt-filter'f>>tr<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
                'language' => [
                    'lengthMenu' => 'Show _MENU_ entries',
                    'search' => '',
                    'searchPlaceholder' => 'Search employee...',
                    'info' => 'Showing _START_ to _END_ of _TOTAL_ entries',
                    'infoEmpty' => 'No entries to show',
                    'infoFiltered' => '(filtered from _MAX_ total entries)',
                    'emptyTable' => __('No attendance rows found for the selected month.'),
                    'paginate' => ['first' => '«', 'last' => '»', 'next' => '›', 'previous' => '‹'],
                ],
                'responsive' => false,
                'autoWidth' => false,
                'scrollX' => true,
                'searchDelay' => 350,
                'order' => [],
                'pageLength' => 25,
            ]);
    }

    protected function getColumns(): array
    {
        $columns = [
            Column::computed('employee')->title(__('Employee'))->orderable(false),
        ];

        foreach ($this->dayColumns() as $column) {
            $columns[] = Column::make('day_'.$column['day'])
                ->title($this->dayTitle($column))
                ->orderable(false)
                ->searchable(false)
                ->addClass('text-center')
                ->width(52);
        }

        return $columns;
    }

    private function filters(): array
    {
        return $this->attendanceReportService->normalizeFilters(request()->only(['month', 'employee_id']));
    }

    private function dayColumns(): Collection
    {
        return $this->attendanceReportService->build($this->filters(), auth()->user())['days'];
    }

    private function dayTitle(array $column): string
    {
        return sprintf(
            '<div class="attendance-report-head"><span class="attendance-report-day">%s</span><span class="attendance-report-weekday">%s</span></div>',
            $column['day'],
            $column['weekday_short']
        );
    }
}
