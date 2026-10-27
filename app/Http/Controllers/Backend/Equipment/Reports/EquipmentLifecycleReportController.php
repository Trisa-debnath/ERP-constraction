<?php

namespace App\Http\Controllers\Backend\Equipment\Reports;

use App\DataTables\EquipmentLifecycleReportDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Equipment\Reports\EquipmentLifecycleReportRequest;
use App\Modules\Equipment\Services\Reports\EquipmentLifecycleReportService;
use App\Modules\Reporting\Services\ReportExportService;
use App\Repositories\EquipmentRepository;

class EquipmentLifecycleReportController extends Controller
{
    public function index(
        EquipmentLifecycleReportRequest $request,
        EquipmentLifecycleReportDataTable $dataTable,
        EquipmentLifecycleReportService $reportService,
        ReportExportService $exportService,
    ) {
        $filters = $request->validated();

        if ($request->ajax()) {
            return $dataTable->ajax();
        }

        $report = $reportService->build($filters, $request->user());

        return $dataTable->render('admin.equipment.reports.lifecycle.index', [
            'filters'          => $filters,
            'equipment'        => $report['equipment'],
            'equipmentOptions' => EquipmentRepository::accessibleQuery($request->user())->orderBy('equipment_name')->pluck('equipment_name', 'equipment.id')->all(),
            'recentExports'    => $exportService->recentFor('equipment_lifecycle', $request->user()),
        ]);
    }

    public function print(
        EquipmentLifecycleReportRequest $request,
        EquipmentLifecycleReportService $reportService,
    ) {
        $filters = $request->validated();

        return view('admin.equipment.reports.lifecycle.print', [
            'filters' => $filters,
            'report'  => $reportService->build($filters, $request->user()),
        ]);
    }
}
