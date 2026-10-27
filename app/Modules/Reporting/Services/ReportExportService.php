<?php

namespace App\Modules\Reporting\Services;

use App\Enums\ReportExportFormat;
use App\Enums\ProjectSiteReportType;
use App\Enums\ReportExportStatus;
use App\Jobs\GenerateReportExportJob;
use App\Models\ReportExport;
use App\Modules\Attendance\Services\AttendanceReportService;
use App\Modules\Equipment\Services\EquipmentMaintenanceReportService;
use App\Modules\Equipment\Services\Reports\EquipmentCostReportService;
use App\Modules\Equipment\Services\Reports\EquipmentLifecycleReportService;
use App\Modules\Equipment\Services\Reports\EquipmentLocationReportService;
use App\Modules\Equipment\Services\Reports\EquipmentMovementReportService;
use App\Modules\Equipment\Services\Reports\EquipmentSiteDistributionReportService;
use App\Modules\Equipment\Services\Reports\EquipmentStatusReportService;
use App\Modules\Equipment\Services\Reports\EquipmentUtilizationReportService;
use App\Modules\Maintenance\Services\Reports\MaintenanceCostReportService;
use App\Modules\Maintenance\Services\Reports\MaintenanceDowntimeReportService;
use App\Modules\Maintenance\Services\Reports\MaintenanceServiceHistoryReportService;
use App\Modules\Maintenance\Services\Reports\MaintenanceSiteReportService;
use App\Modules\Maintenance\Services\Reports\MaintenanceSummaryReportService;
use App\Modules\Maintenance\Services\Reports\MaintenanceUpcomingReportService;
use App\Modules\Occupancy\Services\OccupancyReportService;
use App\Modules\Reporting\Exports\Inventory\AdjustmentReportExport;
use App\Modules\Reporting\Exports\Inventory\ConsumptionReportExport;
use App\Modules\Reporting\Exports\Inventory\IssueReportExport;
use App\Modules\Reporting\Exports\Inventory\MaterialCostReportExport;
use App\Modules\Reporting\Exports\Inventory\MaterialLedgerReportExport;
use App\Modules\Reporting\Exports\Inventory\MaterialMovementReportExport;
use App\Modules\Reporting\Exports\Inventory\ReceiptReportExport;
use App\Modules\Reporting\Exports\Inventory\SiteMaterialCostReportExport;
use App\Modules\Reporting\Exports\Inventory\StockReportExport;
use App\Modules\Reporting\Exports\Inventory\TransferReportExport;
use App\Modules\Reporting\Exports\Inventory\ValuationReportExport;
use App\Modules\Reporting\Exports\Inventory\WastageReportExport;
use App\Modules\Reporting\Exports\TabularReportExport;
use App\Modules\Reporting\Services\MaterialReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;

class ReportExportService
{
    private const QUEUE_THRESHOLD = 200;

    public function request(string $reportType, array $filters, ReportExportFormat $format, $user): ReportExport
    {
        $export = ReportExport::query()->create([
            'report_type' => $reportType,
            'filters' => $filters,
            'format' => $format->value,
            'status' => ReportExportStatus::Queued->value,
            'requested_by' => $user->id,
            'requested_at' => now(),
        ]);

        activity()
            ->causedBy($user)
            ->performedOn($export)
            ->event('report-export-requested')
            ->withProperties(['report_type' => $reportType, 'format' => $format->value])
            ->log('Requested report export');

        $rowCount = data_get($this->dataset($reportType, $filters, $user), 'row_count', 0);

        if ($rowCount > self::QUEUE_THRESHOLD) {
            GenerateReportExportJob::dispatch($export->id);

            return $export->fresh();
        }

        return $this->generate($export->fresh());
    }

    public function generate(ReportExport $reportExport): ReportExport
    {
        $reportExport->forceFill([
            'status' => ReportExportStatus::Processing->value,
            'started_at' => now(),
            'failure_reason' => null,
        ])->save();

        $dataset = $this->dataset(
            $reportExport->report_type,
            $reportExport->filters ?? [],
            $reportExport->requester
        );

        $disk = config('construction.storage.private_disk', 'private');
        $extension = match ($reportExport->format) {
            ReportExportFormat::Pdf => 'pdf',
            ReportExportFormat::Excel => 'xlsx',
            ReportExportFormat::Csv => 'csv',
        };
        $path = sprintf(
            'report-exports/%s/%s/%s-%s.%s',
            now()->format('Y/m'),
            $reportExport->report_type,
            $reportExport->id,
            now()->format('His'),
            $extension
        );

        try {
            match ($reportExport->format) {
                ReportExportFormat::Pdf => $this->storePdf($disk, $path, $dataset),
                ReportExportFormat::Excel => Excel::store($this->exportInstance($reportExport->report_type, $dataset), $path, $disk, ExcelWriter::XLSX),
                ReportExportFormat::Csv => Excel::store($this->exportInstance($reportExport->report_type, $dataset), $path, $disk, ExcelWriter::CSV),
            };

            $fileSize = Storage::disk($disk)->size($path);

            $reportExport->forceFill([
                'status' => ReportExportStatus::Completed->value,
                'completed_at' => now(),
                'file_path' => $path,
                'file_size' => $fileSize,
                'expires_at' => now()->addDays(7),
            ])->save();

            activity()
                ->causedBy($reportExport->requester)
                ->performedOn($reportExport)
                ->event('report-export-completed')
                ->log('Completed report export');
        } catch (\Throwable $throwable) {
            $reportExport->forceFill([
                'status' => ReportExportStatus::Failed->value,
                'failure_reason' => $throwable->getMessage(),
            ])->save();

            activity()
                ->causedBy($reportExport->requester)
                ->performedOn($reportExport)
                ->event('report-export-failed')
                ->withProperties(['error' => $throwable->getMessage()])
                ->log('Failed report export');

            throw $throwable;
        }

        return $reportExport->fresh();
    }

    public function download(ReportExport $reportExport, $user)
    {
        abort_unless($user->isSuperAdministrator() || (int) $reportExport->requested_by === (int) $user->id, 403);
        abort_unless($reportExport->status === ReportExportStatus::Completed, 404);
        abort_if(blank($reportExport->expires_at) || now()->greaterThan($reportExport->expires_at), 403);

        activity()
            ->causedBy($user)
            ->performedOn($reportExport)
            ->event('report-export-downloaded')
            ->log('Downloaded report export');

        return Storage::disk(config('construction.storage.private_disk', 'private'))->download(
            $reportExport->file_path,
            basename($reportExport->file_path)
        );
    }

    public function recentFor(string $reportType, $user)
    {
        return ReportExport::query()
            ->where('report_type', $reportType)
            ->where('requested_by', $user->id)
            ->latest('requested_at')
            ->limit(6)
            ->get();
    }

    private function dataset(string $reportType, array $filters, $user): array
    {
        return match ($reportType) {
            'project_site'                  => app(ProjectSiteReportService::class)->exportData(ProjectSiteReportType::DashboardOverview, $filters, $user),
            'project_site_dashboard_overview' => app(ProjectSiteReportService::class)->exportData(ProjectSiteReportType::DashboardOverview, $filters, $user),
            'project_site_project_breakdown' => app(ProjectSiteReportService::class)->exportData(ProjectSiteReportType::ProjectBreakdown, $filters, $user),
            'project_site_site_breakdown' => app(ProjectSiteReportService::class)->exportData(ProjectSiteReportType::SiteBreakdown, $filters, $user),
            'project_site_cost_summary' => app(ProjectSiteReportService::class)->exportData(ProjectSiteReportType::CostSummary, $filters, $user),
            'project_site_delayed_sites' => app(ProjectSiteReportService::class)->exportData(ProjectSiteReportType::DelayedSites, $filters, $user),
            'inventory'              => app(InventoryReportService::class)->exportData($filters, $user),
            'inventory_stock'               => app(MaterialReportService::class)->exportData(\App\Enums\MaterialReportType::Stock, $filters, $user),
            'inventory_material_cost'       => app(MaterialReportService::class)->exportData(\App\Enums\MaterialReportType::MaterialCost, $filters, $user),
            'inventory_site_material_cost'  => app(MaterialReportService::class)->exportData(\App\Enums\MaterialReportType::SiteMaterialCost, $filters, $user),
            'inventory_receipts'            => app(MaterialReportService::class)->exportData(\App\Enums\MaterialReportType::Receipts, $filters, $user),
            'inventory_issues'              => app(MaterialReportService::class)->exportData(\App\Enums\MaterialReportType::Issues, $filters, $user),
            'inventory_transfers'           => app(MaterialReportService::class)->exportData(\App\Enums\MaterialReportType::Transfers, $filters, $user),
            'inventory_consumption'         => app(MaterialReportService::class)->exportData(\App\Enums\MaterialReportType::Consumption, $filters, $user),
            'inventory_wastage'             => app(MaterialReportService::class)->exportData(\App\Enums\MaterialReportType::Wastage, $filters, $user),
            'inventory_adjustments'         => app(MaterialReportService::class)->exportData(\App\Enums\MaterialReportType::Adjustments, $filters, $user),
            'inventory_valuation'           => app(MaterialReportService::class)->exportData(\App\Enums\MaterialReportType::Valuation, $filters, $user),
            'inventory_material_ledger'     => app(MaterialReportService::class)->exportData(\App\Enums\MaterialReportType::MaterialLedger, $filters, $user),
            'inventory_material_movement'   => app(MaterialReportService::class)->exportData(\App\Enums\MaterialReportType::MaterialMovement, $filters, $user),
            'attendance'             => app(AttendanceReportService::class)->exportData($filters, $user),
            'occupancy'              => app(OccupancyReportService::class)->exportData(\App\Modules\Occupancy\Services\OccupancyReportService::SITE_BREAKDOWN, $filters, $user),
            'occupancy_site_breakdown' => app(OccupancyReportService::class)->exportData(\App\Modules\Occupancy\Services\OccupancyReportService::SITE_BREAKDOWN, $filters, $user),
            'occupancy_allocation_history' => app(OccupancyReportService::class)->exportData(\App\Modules\Occupancy\Services\OccupancyReportService::ALLOCATION_HISTORY, $filters, $user),
            'equipment'              => app(EquipmentMaintenanceReportService::class)->exportData($filters, $user),
            'equipment_status'               => app(EquipmentStatusReportService::class)->exportData($filters, $user),
            'equipment_utilization'          => app(EquipmentUtilizationReportService::class)->exportData($filters, $user),
            'equipment_location'             => app(EquipmentLocationReportService::class)->exportData($filters, $user),
            'equipment_movement'             => app(EquipmentMovementReportService::class)->exportData($filters, $user),
            'equipment_cost'                 => app(EquipmentCostReportService::class)->exportData($filters, $user),
            'equipment_distribution'         => app(EquipmentSiteDistributionReportService::class)->exportData($filters, $user),
            'equipment_lifecycle'            => app(EquipmentLifecycleReportService::class)->exportData($filters, $user),
            'maintenance_summary'            => app(MaintenanceSummaryReportService::class)->exportData($filters, $user),
            'maintenance_cost'               => app(MaintenanceCostReportService::class)->exportData($filters, $user),
            'maintenance_service_history'    => app(MaintenanceServiceHistoryReportService::class)->exportData($filters, $user),
            'maintenance_downtime'           => app(MaintenanceDowntimeReportService::class)->exportData($filters, $user),
            'maintenance_upcoming'           => app(MaintenanceUpcomingReportService::class)->exportData($filters, $user),
            'maintenance_site'               => app(MaintenanceSiteReportService::class)->exportData($filters, $user),
            default => abort(404),
        };
    }

    private function exportInstance(string $reportType, array $dataset): TabularReportExport
    {
        $headings = $dataset['headings'];
        $rows = $dataset['rows'];

        return match ($reportType) {
            'inventory_stock' => new StockReportExport($headings, $rows),
            'inventory_material_cost' => new MaterialCostReportExport($headings, $rows),
            'inventory_site_material_cost' => new SiteMaterialCostReportExport($headings, $rows),
            'inventory_receipts' => new ReceiptReportExport($headings, $rows),
            'inventory_issues' => new IssueReportExport($headings, $rows),
            'inventory_transfers' => new TransferReportExport($headings, $rows),
            'inventory_consumption' => new ConsumptionReportExport($headings, $rows),
            'inventory_wastage' => new WastageReportExport($headings, $rows),
            'inventory_adjustments' => new AdjustmentReportExport($headings, $rows),
            'inventory_valuation' => new ValuationReportExport($headings, $rows),
            'inventory_material_ledger' => new MaterialLedgerReportExport($headings, $rows),
            'inventory_material_movement' => new MaterialMovementReportExport($headings, $rows),
            default => new TabularReportExport($headings, $rows),
        };
    }

    private function storePdf(string $disk, string $path, array $dataset): void
    {
        $pdf = Pdf::loadView('admin.reports.exports.pdf', [
            'title' => $dataset['title'],
            'summary' => $dataset['summary'],
            'headings' => $dataset['headings'],
            'rows' => $dataset['rows'],
        ])->setPaper('a4', 'landscape');

        Storage::disk($disk)->put($path, $pdf->output());
    }
}
