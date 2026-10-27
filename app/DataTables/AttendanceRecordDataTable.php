<?php

namespace App\DataTables;

use App\Models\AttendanceRecord;
use App\Modules\Attendance\Filters\AttendanceRecordFilter;
use App\Repositories\AttendanceRecordRepository;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class AttendanceRecordDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('employee_name', fn (AttendanceRecord $record): string => view('admin.attendance.records.partials.employee', compact('record'))->render())
            ->addColumn('site_name', fn (AttendanceRecord $record): string => $record->site?->site_name ?? '—')
            ->addColumn('shift_name', fn (AttendanceRecord $record): string => $record->shift?->name ?? '—')
            ->addColumn('attendance_date_text', fn (AttendanceRecord $record): string => $record->attendance_date?->format('d M Y') ?? '—')
            ->addColumn('time_window', fn (AttendanceRecord $record): string => view('admin.attendance.records.partials.time-window', compact('record'))->render())
            ->addColumn('status_badge', fn (AttendanceRecord $record): string => view('admin.attendance.records.partials.status', compact('record'))->render())
            ->addColumn('actions', fn (AttendanceRecord $record): string => view('admin.attendance.records.partials.actions', compact('record'))->render())
            ->rawColumns(['employee_name', 'time_window', 'status_badge', 'actions']);
    }

    public function query(AttendanceRecord $model)
    {
        $query = AttendanceRecordRepository::accessibleQuery(auth()->user())
            ->select('attendance_records.*')
            ->latest('attendance_date')
            ->latest('id');

        return (new AttendanceRecordFilter(request()->only([
            'search',
            'site',
            'employee',
            'shift',
            'status',
            'source',
            'date_from',
            'date_to',
        ])))->apply($query);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('AttendanceRecordTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.attendance.records.index'),
                'data' => 'function(d) {
                    d.search = window.attendanceSearch || "";
                    d.site = window.attendanceSite || "";
                    d.employee = window.attendanceEmployee || "";
                    d.shift = window.attendanceShift || "";
                    d.status = window.attendanceStatus || "";
                    d.source = window.attendanceSource || "";
                    d.date_from = window.attendanceDateFrom || "";
                    d.date_to = window.attendanceDateTo || "";
                }',
            ])
            ->orderBy(4, 'desc')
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
            Column::computed('employee_name')->title(__('Employee'))->orderable(false),
            Column::computed('site_name')->title(__('Site'))->orderable(false)->searchable(false),
            Column::computed('shift_name')->title(__('Shift'))->orderable(false)->searchable(false),
            Column::computed('attendance_date_text')->title(__('Date'))->name('attendance_date'),
            Column::computed('time_window')->title(__('Check In / Out'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::make('working_minutes')->title(__('Working Min')),
            Column::make('overtime_minutes')->title(__('OT Min')),
            Column::make('source')->title(__('Source')),
            Column::computed('actions')->title(__('Actions'))->orderable(false)->searchable(false),
        ];
    }
}
