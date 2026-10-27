<?php

namespace App\Http\Controllers\Backend\Maintenance\Reports;

use App\DataTables\MaintenanceSummaryReportDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Maintenance\Reports\MaintenanceSummaryReportRequest;
use App\Modules\Maintenance\Services\Reports\MaintenanceSummaryReportService;
use App\Modules\Reporting\Services\ReportExportService;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;

class MaintenanceSummaryReportController extends Controller
{
    public function index(
        MaintenanceSummaryReportRequest $request,
        MaintenanceSummaryReportDataTable $dataTable,
        MaintenanceSummaryReportService $reportService,
        ReportExportService $exportService,
    ) {
        $filters = $request->validated();

        if ($request->ajax()) {
            return $dataTable->ajax();
        }

        $report = $reportService->build($filters, $request->user());

        return $dataTable->render('admin.maintenance.reports.summary.index', [
            'filters'          => $filters,
            'summary'          => $report['summary'],
            'statusBreakdown'  => $report['statusBreakdown'],
            'siteBreakdown'    => $report['siteBreakdown'],
            'sites'            => $report['sites'],
            'equipmentOptions' => EquipmentRepository::accessibleQuery($request->user())->orderBy('equipment_name')->pluck('equipment_name', 'equipment.id')->all(),
            'statusOptions'    => \App\Enums\EquipmentMaintenanceStatus::options(),
            'recentExports'    => $exportService->recentFor('maintenance_summary', $request->user()),
        ]);
    }

    public function print(
        MaintenanceSummaryReportRequest $request,
        MaintenanceSummaryReportService $reportService,
    ) {
        $filters = $request->validated();

        return view('admin.maintenance.reports.summary.print', [
            'filters' => $filters,
            'report'  => $reportService->build($filters, $request->user()),
        ]);
    }
}
