<?php

namespace App\Http\Controllers\Backend\Equipment\Reports;

use App\DataTables\EquipmentSiteDistributionReportDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Equipment\Reports\EquipmentSiteDistributionReportRequest;
use App\Modules\Equipment\Services\Reports\EquipmentSiteDistributionReportService;
use App\Modules\Reporting\Services\ReportExportService;

class EquipmentSiteDistributionReportController extends Controller
{
    public function index(
        EquipmentSiteDistributionReportRequest $request,
        EquipmentSiteDistributionReportDataTable $dataTable,
        EquipmentSiteDistributionReportService $reportService,
        ReportExportService $exportService,
    ) {
        $filters = $request->validated();

        if ($request->ajax()) {
            return $dataTable->ajax();
        }

        $report = $reportService->build($filters, $request->user());

        return $dataTable->render('admin.equipment.reports.distribution.index', [
            'filters'       => $filters,
            'summary'       => $report['summary'],
            'sites'         => $report['sites'],
            'categories'    => $report['categories'],
            'recentExports' => $exportService->recentFor('equipment_distribution', $request->user()),
        ]);
    }

    public function print(
        EquipmentSiteDistributionReportRequest $request,
        EquipmentSiteDistributionReportService $reportService,
    ) {
        $filters = $request->validated();

        return view('admin.equipment.reports.distribution.print', [
            'filters' => $filters,
            'report'  => $reportService->build($filters, $request->user()),
        ]);
    }
}
