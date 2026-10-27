<?php

namespace App\Http\Controllers\Backend\Maintenance\Reports;

use App\DataTables\MaintenanceSiteReportDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Maintenance\Reports\MaintenanceSiteReportRequest;
use App\Modules\Maintenance\Services\Reports\MaintenanceSiteReportService;
use App\Modules\Reporting\Services\ReportExportService;

class MaintenanceSiteReportController extends Controller
{
    public function index(
        MaintenanceSiteReportRequest $request,
        MaintenanceSiteReportDataTable $dataTable,
        MaintenanceSiteReportService $reportService,
        ReportExportService $exportService,
    ) {
        $filters = $request->validated();

        if ($request->ajax()) {
            return $dataTable->ajax();
        }

        $report = $reportService->build($filters, $request->user());

        return $dataTable->render('admin.maintenance.reports.site.index', [
            'filters'       => $filters,
            'summary'       => $report['summary'],
            'sites'         => $report['sites'],
            'statusOptions' => \App\Enums\EquipmentMaintenanceStatus::options(),
            'recentExports' => $exportService->recentFor('maintenance_site', $request->user()),
        ]);
    }

    public function print(
        MaintenanceSiteReportRequest $request,
        MaintenanceSiteReportService $reportService,
    ) {
        $filters = $request->validated();

        return view('admin.maintenance.reports.site.print', [
            'filters' => $filters,
            'report'  => $reportService->build($filters, $request->user()),
        ]);
    }
}
