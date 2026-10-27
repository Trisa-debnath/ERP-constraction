<?php

namespace App\Jobs;

use App\Models\ReportExport;
use App\Modules\Reporting\Services\ReportExportService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GenerateReportExportJob implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly int $reportExportId) {}

    public function handle(ReportExportService $reportExportService): void
    {
        $reportExport = ReportExport::query()->find($this->reportExportId);

        if (! $reportExport) {
            return;
        }

        $reportExportService->generate($reportExport);
    }
}
