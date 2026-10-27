<?php

namespace App\Http\Controllers\Backend\Equipment\Reports;

use App\DataTables\EquipmentMaintenanceAnalysisDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Equipment\Reports\EquipmentMaintenanceAnalysisRequest;
use App\Modules\Equipment\Services\Reports\EquipmentMaintenanceAnalysisService;
use App\Modules\Reporting\Services\ReportExportService;
use App\Repositories\EquipmentRepository;

class EquipmentMaintenanceAnalysisController extends Controller
{
    public function index(
        EquipmentMaintenanceAnalysisRequest $request,
        EquipmentMaintenanceAnalysisDataTable $dataTable,
        EquipmentMaintenanceAnalysisService $reportService,
        ReportExportService $exportService,
    ) {
        $filters = $request->validated();

        if ($request->ajax()) {
            return $dataTable->ajax();
        }

        $report = $reportService->build($filters, $request->user());

        return $dataTable->render('admin.equipment.reports.maintenance.index', [
            'filters'          => $filters,
            'summary'          => $report['summary'],
            'sites'            => $report['sites'],
            'statusBreakdown'  => $report['statusBreakdown'],
            'siteBreakdown'    => $report['siteBreakdown'],
            'costBreakdown'    => $report['costBreakdown'],
            'equipmentOptions' => EquipmentRepository::accessibleQuery($request->user())->orderBy('equipment_name')->pluck('equipment_name', 'equipment.id')->all(),
            'recentExports'    => $exportService->recentFor('equipment_maintenance', $request->user()),
        ]);
    }

    public function print(
        EquipmentMaintenanceAnalysisRequest $request,
        EquipmentMaintenanceAnalysisService $reportService,
    ) {
        $filters = $request->validated();

        return view('admin.equipment.reports.maintenance.print', [
            'filters' => $filters,
            'report'  => $reportService->build($filters, $request->user()),
        ]);
    }
}
