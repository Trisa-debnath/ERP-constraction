<?php

namespace App\Http\Controllers\Backend\Maintenance\Reports;

use App\DataTables\MaintenanceDowntimeReportDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Maintenance\Reports\MaintenanceDowntimeReportRequest;
use App\Modules\Maintenance\Services\Reports\MaintenanceDowntimeReportService;
use App\Modules\Reporting\Services\ReportExportService;
use App\Repositories\EquipmentRepository;

class MaintenanceDowntimeReportController extends Controller
{
    public function index(
        MaintenanceDowntimeReportRequest $request,
        MaintenanceDowntimeReportDataTable $dataTable,
        MaintenanceDowntimeReportService $reportService,
        ReportExportService $exportService,
    ) {
        $filters = $request->validated();

        if ($request->ajax()) {
            return $dataTable->ajax();
        }

        $report = $reportService->build($filters, $request->user());

        return $dataTable->render('admin.maintenance.reports.downtime.index', [
            'filters'          => $filters,
            'summary'          => $report['summary'],
            'siteDowntime'     => $report['siteDowntime'],
            'equipmentDowntime' => $report['equipmentDowntime'],
            'sites'            => $report['sites'],
            'equipmentOptions' => EquipmentRepository::accessibleQuery($request->user())->orderBy('equipment_name')->pluck('equipment_name', 'equipment.id')->all(),
            'recentExports'    => $exportService->recentFor('maintenance_downtime', $request->user()),
        ]);
    }

    public function print(
        MaintenanceDowntimeReportRequest $request,
        MaintenanceDowntimeReportService $reportService,
    ) {
        $filters = $request->validated();

        return view('admin.maintenance.reports.downtime.print', [
            'filters' => $filters,
            'report'  => $reportService->build($filters, $request->user()),
        ]);
    }
}
