<?php

namespace App\Http\Controllers\Backend\Reports;

use App\Enums\ReportExportFormat;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Reports\StoreReportExportRequest;
use App\Models\ReportExport;
use App\Modules\Reporting\Services\ReportExportService;
use Illuminate\Http\Request;

class ReportExportController extends Controller
{
    public function __construct(private readonly ReportExportService $reportExportService) {}

    public function store(StoreReportExportRequest $request)
    {
        $payload = $request->validated();
        $reportExport = $this->reportExportService->request(
            $payload['report_type'],
            $payload['filters'] ?? [],
            $payload['format'] instanceof ReportExportFormat ? $payload['format'] : ReportExportFormat::from($payload['format']),
            $request->user()
        );

        $message = $reportExport->status->value === 'completed'
            ? __('Report export is ready for download.')
            : __('Large export queued successfully. Refresh this report page in a moment to download it.');

        return back()->withSuccess($message);
    }

    public function download(Request $request, ReportExport $reportExport)
    {
        return $this->reportExportService->download($reportExport, $request->user());
    }
}
