<?php

namespace App\Http\Controllers\Backend\Equipment\Reports;

use App\DataTables\EquipmentLocationReportDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Equipment\Reports\EquipmentLocationReportRequest;
use App\Modules\Equipment\Services\Reports\EquipmentLocationReportService;
use App\Modules\Reporting\Services\ReportExportService;
use App\Repositories\EquipmentRepository;

class EquipmentLocationReportController extends Controller
{
    public function index(
        EquipmentLocationReportRequest $request,
        EquipmentLocationReportDataTable $dataTable,
        EquipmentLocationReportService $reportService,
        ReportExportService $exportService,
    ) {
        $filters = $request->validated();

        if ($request->ajax()) {
            return $dataTable->ajax();
        }

        $report = $reportService->build($filters, $request->user());

        return $dataTable->render('admin.equipment.reports.location.index', [
            'filters'          => $filters,
            'summary'          => $report['summary'],
            'sites'            => $report['sites'],
            'equipmentOptions' => EquipmentRepository::accessibleQuery($request->user())->orderBy('equipment_name')->pluck('equipment_name', 'equipment.id')->all(),
            'recentExports'    => $exportService->recentFor('equipment_location', $request->user()),
        ]);
    }

    public function print(
        EquipmentLocationReportRequest $request,
        EquipmentLocationReportService $reportService,
    ) {
        $filters = $request->validated();

        return view('admin.equipment.reports.location.print', [
            'filters' => $filters,
            'report'  => $reportService->build($filters, $request->user()),
        ]);
    }
}
