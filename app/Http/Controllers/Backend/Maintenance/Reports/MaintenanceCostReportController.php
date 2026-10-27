<?php

namespace App\Http\Controllers\Backend\Maintenance\Reports;

use App\DataTables\MaintenanceCostReportDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Maintenance\Reports\MaintenanceCostReportRequest;
use App\Modules\Maintenance\Services\Reports\MaintenanceCostReportService;
use App\Modules\Reporting\Services\ReportExportService;
use App\Repositories\EquipmentRepository;

class MaintenanceCostReportController extends Controller
{
    public function index(
        MaintenanceCostReportRequest $request,
        MaintenanceCostReportDataTable $dataTable,
        MaintenanceCostReportService $reportService,
        ReportExportService $exportService,
    ) {
        $filters = $request->validated();

        if ($request->ajax()) {
            return $dataTable->ajax();
        }

        $report = $reportService->build($filters, $request->user());

        return $dataTable->render('admin.maintenance.reports.cost.index', [
            'filters'          => $filters,
            'summary'          => $report['summary'],
            'siteCosts'        => $report['siteCosts'],
            'sites'            => $report['sites'],
            'equipmentOptions' => EquipmentRepository::accessibleQuery($request->user())->orderBy('equipment_name')->pluck('equipment_name', 'equipment.id')->all(),
            'recentExports'    => $exportService->recentFor('maintenance_cost', $request->user()),
        ]);
    }

    public function print(
        MaintenanceCostReportRequest $request,
        MaintenanceCostReportService $reportService,
    ) {
        $filters = $request->validated();

        return view('admin.maintenance.reports.cost.print', [
            'filters' => $filters,
            'report'  => $reportService->build($filters, $request->user()),
        ]);
    }
}
