<?php

namespace App\Http\Controllers\Backend\Equipment\Reports;

use App\DataTables\EquipmentStatusReportDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Equipment\Reports\EquipmentStatusReportRequest;
use App\Modules\Equipment\Services\Reports\EquipmentStatusReportService;
use App\Modules\Reporting\Services\ReportExportService;
use App\Repositories\EquipmentRepository;

class EquipmentStatusReportController extends Controller
{
    public function index(
        EquipmentStatusReportRequest $request,
        EquipmentStatusReportDataTable $dataTable,
        EquipmentStatusReportService $reportService,
        ReportExportService $exportService,
    ) {
        $filters = $request->validated();

        if ($request->ajax()) {
            return $dataTable->ajax();
        }

        $report = $reportService->build($filters, $request->user());

        return $dataTable->render('admin.equipment.reports.status.index', [
            'filters'          => $filters,
            'summary'          => $report['summary'],
            'sites'            => $report['sites'],
            'equipmentOptions' => EquipmentRepository::accessibleQuery($request->user())->orderBy('equipment_name')->pluck('equipment_name', 'equipment.id')->all(),
            'recentExports'    => $exportService->recentFor('equipment_status', $request->user()),
        ]);
    }

    public function print(
        EquipmentStatusReportRequest $request,
        EquipmentStatusReportService $reportService,
    ) {
        $filters = $request->validated();

        return view('admin.equipment.reports.status.print', [
            'filters' => $filters,
            'report'  => $reportService->build($filters, $request->user()),
        ]);
    }
}
