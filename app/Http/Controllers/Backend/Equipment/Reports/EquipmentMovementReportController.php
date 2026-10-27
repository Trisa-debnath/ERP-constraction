<?php

namespace App\Http\Controllers\Backend\Equipment\Reports;

use App\DataTables\EquipmentMovementReportDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Equipment\Reports\EquipmentMovementReportRequest;
use App\Modules\Equipment\Services\Reports\EquipmentMovementReportService;
use App\Modules\Reporting\Services\ReportExportService;
use App\Repositories\EquipmentRepository;

class EquipmentMovementReportController extends Controller
{
    public function index(
        EquipmentMovementReportRequest $request,
        EquipmentMovementReportDataTable $dataTable,
        EquipmentMovementReportService $reportService,
        ReportExportService $exportService,
    ) {
        $filters = $request->validated();

        if ($request->ajax()) {
            return $dataTable->ajax();
        }

        $report = $reportService->build($filters, $request->user());

        return $dataTable->render('admin.equipment.reports.movement.index', [
            'filters'          => $filters,
            'summary'          => $report['summary'],
            'sites'            => $report['sites'],
            'statusBreakdown'  => $report['statusBreakdown'],
            'routeBreakdown'   => $report['routeBreakdown'],
            'equipmentOptions' => EquipmentRepository::accessibleQuery($request->user())->orderBy('equipment_name')->pluck('equipment_name', 'equipment.id')->all(),
            'recentExports'    => $exportService->recentFor('equipment_movement', $request->user()),
        ]);
    }

    public function print(
        EquipmentMovementReportRequest $request,
        EquipmentMovementReportService $reportService,
    ) {
        $filters = $request->validated();

        return view('admin.equipment.reports.movement.print', [
            'filters' => $filters,
            'report'  => $reportService->build($filters, $request->user()),
        ]);
    }
}
