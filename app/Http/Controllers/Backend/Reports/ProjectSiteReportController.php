<?php

namespace App\Http\Controllers\Backend\Reports;

use App\DataTables\ProjectSiteReportDataTable;
use App\Enums\ProjectSiteReportType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Reports\ProjectSiteReportRequest;
use App\Modules\Reporting\Services\ProjectSiteReportService;
use Illuminate\Contracts\View\View;

class ProjectSiteReportController extends Controller
{
    public function __construct(
        private readonly ProjectSiteReportService $projectSiteReportService,
    ) {}

    public function index(ProjectSiteReportRequest $request, ProjectSiteReportDataTable $dataTable)
    {
        $validated = $request->validated();
        $type = ProjectSiteReportType::tryFrom((string) ($validated['report'] ?? '')) ?? ProjectSiteReportType::default();

        if ($request->boolean('print')) {
            return $this->printReport($type, $validated, $request->user());
        }

        if ($request->ajax()) {
            return $dataTable->ajax();
        }

        $report = $this->projectSiteReportService->build($type, $validated, $request->user());

        return $dataTable->render('admin.reports.project-site.report-page', [
            'reportType' => $type,
            'report' => $report,
            'filters' => $report['filters'],
            'summaryCards' => $report['summaryCards'],
            'footerTotals' => $report['footerTotals'],
            'filterOptions' => $report['filterOptions'],
            'recentExports' => $report['recentExports'],
        ]);
    }

    private function printReport(ProjectSiteReportType $type, array $validated, $user): View
    {
        return view('admin.reports.project-site.print', [
            'reportType' => $type,
            'report' => $this->projectSiteReportService->build($type, $validated, $user),
            'generatedBy' => $user,
        ]);
    }
}
