<?php

namespace App\Http\Controllers\Backend\Equipment\Reports;

use App\DataTables\EquipmentCostReportDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Equipment\Reports\EquipmentCostReportRequest;
use App\Modules\Equipment\Services\Reports\EquipmentCostReportService;
use App\Modules\Reporting\Services\ReportExportService;
use App\Repositories\EquipmentRepository;

class EquipmentCostReportController extends Controller
{
    public function index(
        EquipmentCostReportRequest $request,
        EquipmentCostReportDataTable $dataTable,
        EquipmentCostReportService $reportService,
        ReportExportService $exportService,
    ) {
        $filters = $request->validated();

        if ($request->ajax()) {
            return $dataTable->ajax();
        }

        $report = $reportService->build($filters, $request->user());

        return $dataTable->render('admin.equipment.reports.cost.index', [
            'filters'          => $filters,
            'summary'          => $report['summary'],
            'siteCostData'     => $report['siteCostData'],
            'sites'            => $report['sites'],
            'equipmentOptions' => EquipmentRepository::accessibleQuery($request->user())->orderBy('equipment_name')->pluck('equipment_name', 'equipment.id')->all(),
            'recentExports'    => $exportService->recentFor('equipment_cost', $request->user()),
        ]);
    }

    public function print(
        EquipmentCostReportRequest $request,
        EquipmentCostReportService $reportService,
    ) {
        $filters = $request->validated();

        return view('admin.equipment.reports.cost.print', [
            'filters' => $filters,
            'report'  => $reportService->build($filters, $request->user()),
        ]);
    }
}
