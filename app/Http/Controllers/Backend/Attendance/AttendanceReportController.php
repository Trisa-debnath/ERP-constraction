<?php

namespace App\Http\Controllers\Backend\Attendance;

use App\DataTables\AttendanceReportDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Attendance\AttendanceReportRequest;
use App\Modules\Attendance\Services\AttendanceReportService;
use App\Modules\Attendance\Services\AttendanceService;
use App\Modules\Reporting\Services\ReportExportService;

class AttendanceReportController extends Controller
{
    public function index(
        AttendanceReportRequest $request,
        AttendanceReportDataTable $dataTable,
        ReportExportService $reportExportService,
        AttendanceReportService $attendanceReportService
    )
    {
        $validated = $attendanceReportService->normalizeFilters($request->validated());

        if ($request->ajax()) {
            return $dataTable->ajax();
        }

        $report = $attendanceReportService->build($validated, $request->user());
        $employees = app(AttendanceService::class)->accessibleEmployees($request->user());

        return $dataTable->render('admin.attendance.reports.index', [
            'filters' => $validated,
            'report' => $report,
            'employees' => $employees,
            'recentExports' => $reportExportService->recentFor('attendance', $request->user()),
        ]);
    }
}
