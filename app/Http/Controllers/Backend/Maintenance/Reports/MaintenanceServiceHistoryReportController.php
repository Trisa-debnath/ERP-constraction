<?php

namespace App\Http\Controllers\Backend\Maintenance\Reports;

use App\DataTables\MaintenanceServiceHistoryReportDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Maintenance\Reports\MaintenanceServiceHistoryReportRequest;
use App\Modules\Maintenance\Services\Reports\MaintenanceServiceHistoryReportService;
use App\Modules\Reporting\Services\ReportExportService;
use App\Repositories\EquipmentRepository;

class MaintenanceServiceHistoryReportController extends Controller
{
    public function index(
        MaintenanceServiceHistoryReportRequest $request,
        MaintenanceServiceHistoryReportDataTable $dataTable,
        MaintenanceServiceHistoryReportService $reportService,
        ReportExportService $exportService,
    ) {
        $filters = $request->validated();

        if ($request->ajax()) {
            return $dataTable->ajax();
        }

        $report = $reportService->build($filters, $request->user());

        return $dataTable->render('admin.maintenance.reports.service-history.index', [
            'filters'          => $filters,
            'summary'          => $report['summary'],
            'sites'            => $report['sites'],
            'equipmentOptions' => EquipmentRepository::accessibleQuery($request->user())->orderBy('equipment_name')->pluck('equipment_name', 'equipment.id')->all(),
            'statusOptions'    => \App\Enums\EquipmentMaintenanceStatus::options(),
            'recentExports'    => $exportService->recentFor('maintenance_service_history', $request->user()),
        ]);
    }

    public function print(
        MaintenanceServiceHistoryReportRequest $request,
        MaintenanceServiceHistoryReportService $reportService,
    ) {
        $filters = $request->validated();

        return view('admin.maintenance.reports.service-history.print', [
            'filters' => $filters,
            'report'  => $reportService->build($filters, $request->user()),
        ]);
    }
}
