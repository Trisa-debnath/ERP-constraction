<?php

namespace App\Http\Controllers\Backend\Maintenance\Reports;

use App\DataTables\MaintenanceUpcomingReportDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Maintenance\Reports\MaintenanceUpcomingReportRequest;
use App\Modules\Maintenance\Services\Reports\MaintenanceUpcomingReportService;
use App\Modules\Reporting\Services\ReportExportService;
use App\Repositories\EquipmentRepository;

class MaintenanceUpcomingReportController extends Controller
{
    public function index(
        MaintenanceUpcomingReportRequest $request,
        MaintenanceUpcomingReportDataTable $dataTable,
        MaintenanceUpcomingReportService $reportService,
        ReportExportService $exportService,
    ) {
        $filters = $request->validated();

        if ($request->ajax()) {
            return $dataTable->ajax();
        }

        $report = $reportService->build($filters, $request->user());

        return $dataTable->render('admin.maintenance.reports.upcoming.index', [
            'filters'          => $filters,
            'summary'          => $report['summary'],
            'sites'            => $report['sites'],
            'equipmentOptions' => EquipmentRepository::accessibleQuery($request->user())->orderBy('equipment_name')->pluck('equipment_name', 'equipment.id')->all(),
            'recentExports'    => $exportService->recentFor('maintenance_upcoming', $request->user()),
        ]);
    }

    public function print(
        MaintenanceUpcomingReportRequest $request,
        MaintenanceUpcomingReportService $reportService,
    ) {
        $filters = $request->validated();

        return view('admin.maintenance.reports.upcoming.print', [
            'filters' => $filters,
            'report'  => $reportService->build($filters, $request->user()),
        ]);
    }
}
