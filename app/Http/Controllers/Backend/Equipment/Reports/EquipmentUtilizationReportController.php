<?php

namespace App\Http\Controllers\Backend\Equipment\Reports;

use App\DataTables\EquipmentUtilizationReportDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Equipment\Reports\EquipmentUtilizationReportRequest;
use App\Modules\Equipment\Services\Reports\EquipmentUtilizationReportService;
use App\Modules\Reporting\Services\ReportExportService;
use App\Repositories\EquipmentRepository;

class EquipmentUtilizationReportController extends Controller
{
    public function index(
        EquipmentUtilizationReportRequest $request,
        EquipmentUtilizationReportDataTable $dataTable,
        EquipmentUtilizationReportService $reportService,
        ReportExportService $exportService,
    ) {
        $filters = $request->validated();

        if ($request->ajax()) {
            return $dataTable->ajax();
        }

        $report = $reportService->build($filters, $request->user());

        return $dataTable->render('admin.equipment.reports.utilization.index', [
            'filters'          => $filters,
            'summary'          => $report['summary'],
            'siteSummary'      => $report['siteSummary'],
            'sites'            => $report['sites'],
            'date_from'        => $report['date_from'],
            'date_to'          => $report['date_to'],
            'equipmentOptions' => EquipmentRepository::accessibleQuery($request->user())->orderBy('equipment_name')->pluck('equipment_name', 'equipment.id')->all(),
            'recentExports'    => $exportService->recentFor('equipment_utilization', $request->user()),
        ]);
    }

    public function print(
        EquipmentUtilizationReportRequest $request,
        EquipmentUtilizationReportService $reportService,
    ) {
        $filters = $request->validated();

        return view('admin.equipment.reports.utilization.print', [
            'filters' => $filters,
            'report'  => $reportService->build($filters, $request->user()),
        ]);
    }
}
