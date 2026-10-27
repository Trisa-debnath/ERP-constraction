<?php

namespace App\Http\Controllers\Backend\Occupancy;

use App\DataTables\AllocationHistoryOccupancyDataTable;
use App\DataTables\SiteBreakdownOccupancyDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Occupancy\OccupancyReportRequest;
use App\Modules\Occupancy\Services\OccupancyReportService;
use Illuminate\Contracts\View\View;

class OccupancyReportController extends Controller
{
    public function __construct(
        private readonly OccupancyReportService $occupancyReportService,
    ) {}

    public function siteBreakdown(OccupancyReportRequest $request, SiteBreakdownOccupancyDataTable $dataTable)
    {
        $validated = $request->validated();

        if ($request->ajax()) {
            return $dataTable->ajax();
        }

        $report = $this->occupancyReportService->buildSiteBreakdown($validated, $request->user());

        return $dataTable->render('admin.occupancy.reports.report-page', [
            'report' => $report,
            'filters' => $report['filters'],
            'summaryCards' => $report['summaryCards'],
            'filterOptions' => $report['filterOptions'],
            'recentExports' => $report['recentExports'],
            'reportNav' => $this->reportNav(),
        ]);
    }

    public function siteBreakdownPrint(OccupancyReportRequest $request): View
    {
        return view('admin.occupancy.reports.print', [
            'report' => $this->occupancyReportService->buildSiteBreakdown($request->validated(), $request->user()),
            'generatedBy' => $request->user(),
            'reportNav' => $this->reportNav(),
        ]);
    }

    public function allocationHistory(OccupancyReportRequest $request, AllocationHistoryOccupancyDataTable $dataTable)
    {
        $validated = $request->validated();

        if ($request->ajax()) {
            return $dataTable->ajax();
        }

        $report = $this->occupancyReportService->buildAllocationHistory($validated, $request->user());

        return $dataTable->render('admin.occupancy.reports.report-page', [
            'report' => $report,
            'filters' => $report['filters'],
            'summaryCards' => $report['summaryCards'],
            'filterOptions' => $report['filterOptions'],
            'recentExports' => $report['recentExports'],
            'reportNav' => $this->reportNav(),
        ]);
    }

    public function allocationHistoryPrint(OccupancyReportRequest $request): View
    {
        return view('admin.occupancy.reports.print', [
            'report' => $this->occupancyReportService->buildAllocationHistory($request->validated(), $request->user()),
            'generatedBy' => $request->user(),
            'reportNav' => $this->reportNav(),
        ]);
    }

    private function reportNav(): array
    {
        return [
            [
                'key' => OccupancyReportService::SITE_BREAKDOWN,
                'label' => __('Site Breakdown'),
                'route' => route('admin.occupancy.reports.site-breakdown.index'),
            ],
            [
                'key' => OccupancyReportService::ALLOCATION_HISTORY,
                'label' => __('Allocation History'),
                'route' => route('admin.occupancy.reports.allocation-history.index'),
            ],
        ];
    }
}
