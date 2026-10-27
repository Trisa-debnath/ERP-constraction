<?php

namespace App\Modules\Reporting\Services;

use App\Enums\AttendanceStatus;
use App\Enums\InventoryTransactionType;
use App\Enums\ProjectSiteReportType;
use App\Enums\ProjectStatus;
use App\Models\AttendanceRecord;
use App\Models\Equipment;
use App\Models\EquipmentMaintenanceRecord;
use App\Models\InventoryTransaction;
use App\Models\Project;
use App\Models\ReportExport;
use App\Models\Site;
use App\Models\SiteMaterialStock;
use App\Repositories\AttendanceRecordRepository;
use App\Repositories\ProgressReportRepository;
use App\Repositories\SiteRepository;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class ProjectSiteReportService
{
    public function build(ProjectSiteReportType $type, array $filters, $user): array
    {
        $dataset = $this->dataset($type, $filters, $user);

        return [
            'type' => $type,
            'filters' => array_merge(['report' => $type->value], $filters),
            'tableRows' => $dataset['rows'],
            'summaryCards' => $dataset['cards'],
            'footerTotals' => $dataset['footer_totals'],
            'columns' => $dataset['columns'],
            'recentExports' => app(ReportExportService::class)->recentFor($type->exportKey(), $user),
            'filterOptions' => $this->filterOptions($user),
        ];
    }

    public function tableRows(ProjectSiteReportType $type, array $filters, $user): Collection
    {
        return collect($this->build($type, $filters, $user)['tableRows']);
    }

    public function exportData(ProjectSiteReportType $type, array $filters, $user): array
    {
        $report = $this->build($type, $filters, $user);
        $columns = $report['columns'];
        $rows = collect($report['tableRows'])->map(
            fn (array $row) => collect($columns)->map(fn (array $column) => $row[$column['key']] ?? '—')->all()
        )->all();

        return [
            'title' => $type->label(),
            'summary' => collect($report['summaryCards'])->mapWithKeys(fn (array $card) => [$card['label'] => $card['value']])->all(),
            'headings' => collect($columns)->pluck('label')->all(),
            'rows' => $rows,
            'row_count' => count($rows),
        ];
    }

    public function filterOptions($user): array
    {
        $sites = SiteRepository::accessibleQuery($user)->with(['project', 'assignedSiteManager'])->orderBy('site_name')->get();

        return [
            'projects' => $sites->pluck('project')->filter()->unique('id')->sortBy('project_name')->values(),
            'sites' => $sites,
            'siteManagers' => $sites->pluck('assignedSiteManager')->filter()->unique('id')->sortBy('name')->values(),
            'statuses' => ProjectStatus::options(),
            'delayStatuses' => [
                'minor_delay' => 'Minor Delay',
                'major_delay' => 'Major Delay',
                'critical_delay' => 'Critical Delay',
            ],
            'reports' => ProjectSiteReportType::cases(),
        ];
    }

    public function recentExports($user)
    {
        return ReportExport::query()
            ->where('report_type', ProjectSiteReportType::default()->exportKey())
            ->where('requested_by', $user->id)
            ->latest('requested_at')
            ->limit(6)
            ->get();
    }

    private function dataset(ProjectSiteReportType $type, array $filters, $user): array
    {
        $base = $this->baseData($type, $filters, $user);

        return match ($type) {
            ProjectSiteReportType::DashboardOverview => $this->dashboardOverviewDataset($base),
            ProjectSiteReportType::ProjectBreakdown => $this->projectBreakdownDataset($base),
            ProjectSiteReportType::SiteBreakdown => $this->siteBreakdownDataset($base),
            ProjectSiteReportType::CostSummary => $this->costSummaryDataset($base),
            ProjectSiteReportType::DelayedSites => $this->delayedSitesDataset($base, $filters),
        };
    }

    private function baseData(ProjectSiteReportType $type, array $filters, $user): array
    {
        $cacheKey = 'reports:project-site:'.md5(json_encode([
            'user' => $user?->id,
            'type' => $type->value,
            'filters' => $filters,
        ]));

        return Cache::remember($cacheKey, now()->addMinutes(5), function () use ($type, $filters, $user) {
            $sites = SiteRepository::accessibleQuery($user)
                ->with(['project', 'assignedSiteManager', 'stores'])
                ->withCount('stores')
                ->when(filled($filters['project_id'] ?? null), fn ($builder) => $builder->where('project_id', $filters['project_id']))
                ->when(filled($filters['site_id'] ?? null), fn ($builder) => $builder->where('sites.id', $filters['site_id']))
                ->when(filled($filters['site_manager_id'] ?? null), fn ($builder) => $builder->where('assigned_site_manager_user_id', $filters['site_manager_id']))
                ->when(
                    $type !== ProjectSiteReportType::ProjectBreakdown && filled($filters['status'] ?? null),
                    fn ($builder) => $builder->where('status', $filters['status'])
                )
                ->orderBy('site_name')
                ->get();

            $siteIds = $sites->pluck('id')->all();
            $projects = Project::query()
                ->with('projectManager')
                ->whereIn('id', $sites->pluck('project_id')->filter()->unique()->values()->all() ?: [0])
                ->orderBy('project_name')
                ->get()
                ->keyBy('id');

            $progressReports = ProgressReportRepository::accessibleQuery($user)
                ->with(['site.project', 'supervisorUser'])
                ->whereIn('site_id', $siteIds ?: [0])
                ->when(filled($filters['date_from'] ?? null), fn ($builder) => $builder->whereDate('report_date', '>=', $filters['date_from']))
                ->when(filled($filters['date_to'] ?? null), fn ($builder) => $builder->whereDate('report_date', '<=', $filters['date_to']))
                ->orderByDesc('report_date')
                ->orderByDesc('id')
                ->get();

            $progressBySite = $progressReports->groupBy('site_id');
            $latestProgressBySite = $progressBySite->map(fn (Collection $group) => $group->first());

            $transactions = InventoryTransaction::query()
                ->whereIn('site_id', $siteIds ?: [0])
                ->when(filled($filters['date_from'] ?? null), fn ($builder) => $builder->whereDate('transaction_date', '>=', $filters['date_from']))
                ->when(filled($filters['date_to'] ?? null), fn ($builder) => $builder->whereDate('transaction_date', '<=', $filters['date_to']))
                ->get()
                ->groupBy('site_id');

            $stocks = SiteMaterialStock::query()
                ->whereIn('site_id', $siteIds ?: [0])
                ->get()
                ->groupBy('site_id');

            $equipment = Equipment::query()
                ->whereIn('assigned_site_id', $siteIds ?: [0])
                ->get()
                ->groupBy('assigned_site_id');

            $maintenance = EquipmentMaintenanceRecord::query()
                ->whereIn('site_id', $siteIds ?: [0])
                ->when(filled($filters['date_from'] ?? null), fn ($builder) => $builder->whereDate('service_date', '>=', $filters['date_from']))
                ->when(filled($filters['date_to'] ?? null), fn ($builder) => $builder->whereDate('service_date', '<=', $filters['date_to']))
                ->get()
                ->groupBy('site_id');

            $attendance = AttendanceRecordRepository::accessibleQuery($user)
                ->with('employee')
                ->whereIn('site_id', $siteIds ?: [0])
                ->when(filled($filters['date_from'] ?? null), fn ($builder) => $builder->whereDate('attendance_date', '>=', $filters['date_from']))
                ->when(filled($filters['date_to'] ?? null), fn ($builder) => $builder->whereDate('attendance_date', '<=', $filters['date_to']))
                ->get()
                ->groupBy('site_id');

            $siteRows = $sites->map(function (Site $site) use ($projects, $progressBySite, $latestProgressBySite, $transactions, $stocks, $equipment, $maintenance, $attendance, $filters) {
                $siteTransactions = $transactions->get($site->id, collect());
                $receiptCost = (float) $siteTransactions->where('transaction_type', InventoryTransactionType::PurchaseReceipt)->sum('total_cost');
                $issueCost = (float) $siteTransactions->where('transaction_type', InventoryTransactionType::MaterialIssue)->sum('total_cost');
                $returnCost = (float) $siteTransactions->where('transaction_type', InventoryTransactionType::MaterialReturn)->sum('total_cost');
                $consumptionCost = $issueCost - $returnCost;
                $wastageCost = (float) $siteTransactions->filter(fn (InventoryTransaction $transaction) => in_array($transaction->transaction_type, [InventoryTransactionType::Damaged, InventoryTransactionType::Lost], true))->sum('total_cost');
                $inventoryValue = (float) $stocks->get($site->id, collect())->sum(fn (SiteMaterialStock $stock) => (float) $stock->quantity_on_hand * (float) $stock->average_cost);
                $materialCost = round($receiptCost + $consumptionCost + $wastageCost + $inventoryValue, 2);
                $equipmentCost = round((float) $equipment->get($site->id, collect())->sum(fn (Equipment $item) => (float) ($item->purchase_cost ?? 0)), 2);
                $maintenanceCost = round((float) $maintenance->get($site->id, collect())->sum('maintenance_cost'), 2);
                $laborCost = round((float) $attendance->get($site->id, collect())->sum(fn (AttendanceRecord $record) => $this->attendanceLaborCost($record)), 2);
                $otherCost = 0.0;
                $progressReports = $progressBySite->get($site->id, collect());
                $latestProgress = $latestProgressBySite->get($site->id);
                $actualProgress = round((float) ($latestProgress?->progress_percentage ?? 0), 2);
                $referenceDate = $latestProgress?->report_date
                    ?? (filled($filters['date_to'] ?? null) ? Carbon::parse($filters['date_to']) : now());
                $plannedProgress = $this->plannedProgress($site, $referenceDate);
                $variance = round($actualProgress - $plannedProgress, 2);
                $delayDays = $this->delayDays($site, $variance);
                $delayStatus = $this->delayStatus($variance);
                $totalCost = round($materialCost + $equipmentCost + $maintenanceCost + $laborCost + $otherCost, 2);

                return [
                    'site_id' => $site->id,
                    'site_code' => $site->site_code ?: '—',
                    'site_name' => $site->site_name,
                    'project_id' => $site->project_id,
                    'project_code' => $projects->get($site->project_id)?->project_code ?: '—',
                    'project_name' => $site->project?->project_name ?? '—',
                    'site_manager' => $site->assignedSiteManager?->name ?? '—',
                    'site_status' => $site->status?->value ?? $site->status,
                    'site_status_label' => str($site->status?->value ?? $site->status)->replace('_', ' ')->title()->toString(),
                    'site_stores_count' => (int) $site->stores_count,
                    'site_store_names' => $site->stores->pluck('store_name')->filter()->implode(', ') ?: '—',
                    'progress_reports_count' => $progressReports->count(),
                    'latest_progress_percent' => $actualProgress,
                    'average_progress_percent' => round((float) $progressReports->avg('progress_percentage'), 2),
                    'last_progress_report_date' => $latestProgress?->report_date?->format('d M Y') ?? '—',
                    'planned_progress_percent' => $plannedProgress,
                    'variance_percent' => $variance,
                    'delay_days' => $delayDays,
                    'delay_status' => $delayStatus,
                    'material_cost' => $materialCost,
                    'equipment_cost' => $equipmentCost,
                    'maintenance_cost' => $maintenanceCost,
                    'labor_cost' => $laborCost,
                    'other_cost' => $otherCost,
                    'total_cost' => $totalCost,
                ];
            })->values();

            $projectRows = $siteRows->groupBy('project_id')->map(function (Collection $group, $projectId) use ($projects) {
                $project = $projects->get($projectId);

                return [
                    'project_id' => $projectId,
                    'project_code' => $project?->project_code ?: '—',
                    'project_name' => $project?->project_name ?? '—',
                    'status' => $project?->status?->value ?? $project?->status,
                    'status_label' => str($project?->status?->value ?? $project?->status ?? '—')->replace('_', ' ')->title()->toString(),
                    'total_sites' => $group->count(),
                    'total_site_stores' => (int) $group->sum('site_stores_count'),
                    'active_sites' => $group->where('site_status', ProjectStatus::Active->value)->count(),
                    'progress_reports_count' => (int) $group->sum('progress_reports_count'),
                    'average_progress_percent' => round((float) $group->avg('latest_progress_percent'), 2),
                    'material_cost' => round((float) $group->sum('material_cost'), 2),
                    'equipment_cost' => round((float) $group->sum('equipment_cost'), 2),
                    'maintenance_cost' => round((float) $group->sum('maintenance_cost'), 2),
                    'labor_cost' => round((float) $group->sum('labor_cost'), 2),
                    'other_cost' => round((float) $group->sum('other_cost'), 2),
                    'total_cost' => round((float) $group->sum('total_cost'), 2),
                    'start_date' => $project?->start_date?->format('d M Y') ?? '—',
                    'expected_end_date' => $project?->expected_end_date?->format('d M Y') ?? '—',
                ];
            })->sortBy('project_name')->values();

            $projectRows = $projectRows
                ->when(
                    $type === ProjectSiteReportType::ProjectBreakdown && filled($filters['status'] ?? null),
                    fn (Collection $collection) => $collection->where('status', $filters['status'])->values()
                );

            return [
                'sites' => $sites,
                'site_rows' => $siteRows,
                'project_rows' => $projectRows,
            ];
        });
    }

    private function dashboardOverviewDataset(array $base): array
    {
        $rows = $base['site_rows']->map(fn (array $row) => [
            'project_name' => $row['project_name'],
            'site_name' => $row['site_name'],
            'site_stores_count' => $row['site_stores_count'],
            'site_store_names' => $row['site_store_names'],
            'site_manager' => $row['site_manager'],
            'site_status' => $row['site_status_label'],
            'total_progress_reports' => $row['progress_reports_count'],
            'latest_progress_percent' => number_format($row['latest_progress_percent'], 2).'%',
            'material_cost' => number_format($row['material_cost'], 2),
            'equipment_cost' => number_format($row['equipment_cost'], 2),
            'maintenance_cost' => number_format($row['maintenance_cost'], 2),
            'labor_cost' => number_format($row['labor_cost'], 2),
            'total_cost' => number_format($row['total_cost'], 2),
            'last_progress_report_date' => $row['last_progress_report_date'],
        ])->all();

        return [
            'columns' => [
                ['key' => 'project_name', 'label' => 'Project Name'],
                ['key' => 'site_name', 'label' => 'Site Name'],
                ['key' => 'site_stores_count', 'label' => 'Site Stores Count'],
                ['key' => 'site_store_names', 'label' => 'Site Store Names'],
                ['key' => 'site_manager', 'label' => 'Site Manager'],
                ['key' => 'site_status', 'label' => 'Site Status'],
                ['key' => 'total_progress_reports', 'label' => 'Total Progress Reports'],
                ['key' => 'latest_progress_percent', 'label' => 'Latest Progress %'],
                ['key' => 'material_cost', 'label' => 'Material Cost'],
                ['key' => 'equipment_cost', 'label' => 'Equipment Cost'],
                ['key' => 'maintenance_cost', 'label' => 'Maintenance Cost'],
                ['key' => 'labor_cost', 'label' => 'Labor Cost'],
                ['key' => 'total_cost', 'label' => 'Total Cost'],
                ['key' => 'last_progress_report_date', 'label' => 'Last Progress Report Date'],
            ],
            'rows' => $rows,
            'cards' => [
                ['label' => 'Total Projects', 'value' => $base['project_rows']->count()],
                ['label' => 'Active Projects', 'value' => $base['project_rows']->where('status', ProjectStatus::Active->value)->count()],
                ['label' => 'Completed Projects', 'value' => $base['project_rows']->where('status', ProjectStatus::Completed->value)->count()],
                ['label' => 'Total Sites', 'value' => $base['site_rows']->count()],
                ['label' => 'Active Sites', 'value' => $base['site_rows']->where('site_status', ProjectStatus::Active->value)->count()],
                ['label' => 'Total Site Stores', 'value' => (int) $base['site_rows']->sum('site_stores_count')],
                ['label' => 'Total Progress Reports', 'value' => (int) $base['site_rows']->sum('progress_reports_count')],
                ['label' => 'Average Progress %', 'value' => number_format((float) $base['site_rows']->avg('latest_progress_percent'), 2).'%' ],
                ['label' => 'Total Material Cost', 'value' => number_format((float) $base['site_rows']->sum('material_cost'), 2)],
                ['label' => 'Total Equipment Cost', 'value' => number_format((float) $base['site_rows']->sum('equipment_cost'), 2)],
                ['label' => 'Total Maintenance Cost', 'value' => number_format((float) $base['site_rows']->sum('maintenance_cost'), 2)],
                ['label' => 'Total Labor Cost', 'value' => number_format((float) $base['site_rows']->sum('labor_cost'), 2)],
                ['label' => 'Total Project Cost', 'value' => number_format((float) $base['site_rows']->sum('total_cost'), 2)],
            ],
            'footer_totals' => [
                'Total Material Cost' => number_format((float) $base['site_rows']->sum('material_cost'), 2),
                'Total Equipment Cost' => number_format((float) $base['site_rows']->sum('equipment_cost'), 2),
                'Total Maintenance Cost' => number_format((float) $base['site_rows']->sum('maintenance_cost'), 2),
                'Total Labor Cost' => number_format((float) $base['site_rows']->sum('labor_cost'), 2),
                'Grand Total Cost' => number_format((float) $base['site_rows']->sum('total_cost'), 2),
            ],
        ];
    }

    private function projectBreakdownDataset(array $base): array
    {
        $rows = $base['project_rows']->map(fn (array $row) => [
            'project_code' => $row['project_code'],
            'project_name' => $row['project_name'],
            'total_sites' => $row['total_sites'],
            'total_site_stores' => $row['total_site_stores'],
            'active_sites' => $row['active_sites'],
            'progress_reports_count' => $row['progress_reports_count'],
            'average_progress_percent' => number_format($row['average_progress_percent'], 2).'%',
            'material_cost' => number_format($row['material_cost'], 2),
            'equipment_cost' => number_format($row['equipment_cost'], 2),
            'maintenance_cost' => number_format($row['maintenance_cost'], 2),
            'labor_cost' => number_format($row['labor_cost'], 2),
            'total_cost' => number_format($row['total_cost'], 2),
            'start_date' => $row['start_date'],
            'expected_end_date' => $row['expected_end_date'],
            'status' => $row['status_label'],
        ])->all();

        return [
            'columns' => [
                ['key' => 'project_code', 'label' => 'Project Code'],
                ['key' => 'project_name', 'label' => 'Project Name'],
                ['key' => 'total_sites', 'label' => 'Total Sites'],
                ['key' => 'total_site_stores', 'label' => 'Total Site Stores'],
                ['key' => 'active_sites', 'label' => 'Active Sites'],
                ['key' => 'progress_reports_count', 'label' => 'Progress Reports Count'],
                ['key' => 'average_progress_percent', 'label' => 'Average Progress %'],
                ['key' => 'material_cost', 'label' => 'Material Cost'],
                ['key' => 'equipment_cost', 'label' => 'Equipment Cost'],
                ['key' => 'maintenance_cost', 'label' => 'Maintenance Cost'],
                ['key' => 'labor_cost', 'label' => 'Labor Cost'],
                ['key' => 'total_cost', 'label' => 'Total Cost'],
                ['key' => 'start_date', 'label' => 'Start Date'],
                ['key' => 'expected_end_date', 'label' => 'Expected End Date'],
                ['key' => 'status', 'label' => 'Status'],
            ],
            'rows' => $rows,
            'cards' => [
                ['label' => 'Total Projects', 'value' => $base['project_rows']->count()],
                ['label' => 'Active Projects', 'value' => $base['project_rows']->where('status', ProjectStatus::Active->value)->count()],
                ['label' => 'Completed Projects', 'value' => $base['project_rows']->where('status', ProjectStatus::Completed->value)->count()],
                ['label' => 'On Hold Projects', 'value' => $base['project_rows']->where('status', ProjectStatus::OnHold->value)->count()],
                ['label' => 'Total Project Cost', 'value' => number_format((float) $base['project_rows']->sum('total_cost'), 2)],
            ],
            'footer_totals' => [
                'Total Sites' => (string) (int) $base['project_rows']->sum('total_sites'),
                'Total Material Cost' => number_format((float) $base['project_rows']->sum('material_cost'), 2),
                'Total Equipment Cost' => number_format((float) $base['project_rows']->sum('equipment_cost'), 2),
                'Total Maintenance Cost' => number_format((float) $base['project_rows']->sum('maintenance_cost'), 2),
                'Total Labor Cost' => number_format((float) $base['project_rows']->sum('labor_cost'), 2),
                'Grand Total Cost' => number_format((float) $base['project_rows']->sum('total_cost'), 2),
            ],
        ];
    }

    private function siteBreakdownDataset(array $base): array
    {
        $rows = $base['site_rows']->map(fn (array $row) => [
            'site_code' => $row['site_code'],
            'site_name' => $row['site_name'],
            'project_name' => $row['project_name'],
            'site_manager' => $row['site_manager'],
            'total_site_stores' => $row['site_stores_count'],
            'status' => $row['site_status_label'],
            'progress_reports_count' => $row['progress_reports_count'],
            'latest_progress_percent' => number_format($row['latest_progress_percent'], 2).'%',
            'material_cost' => number_format($row['material_cost'], 2),
            'equipment_cost' => number_format($row['equipment_cost'], 2),
            'maintenance_cost' => number_format($row['maintenance_cost'], 2),
            'labor_cost' => number_format($row['labor_cost'], 2),
            'total_cost' => number_format($row['total_cost'], 2),
            'last_report_date' => $row['last_progress_report_date'],
        ])->all();

        return [
            'columns' => [
                ['key' => 'site_code', 'label' => 'Site Code'],
                ['key' => 'site_name', 'label' => 'Site Name'],
                ['key' => 'project_name', 'label' => 'Project Name'],
                ['key' => 'site_manager', 'label' => 'Site Manager'],
                ['key' => 'total_site_stores', 'label' => 'Total Site Stores'],
                ['key' => 'status', 'label' => 'Status'],
                ['key' => 'progress_reports_count', 'label' => 'Progress Reports Count'],
                ['key' => 'latest_progress_percent', 'label' => 'Latest Progress %'],
                ['key' => 'material_cost', 'label' => 'Material Cost'],
                ['key' => 'equipment_cost', 'label' => 'Equipment Cost'],
                ['key' => 'maintenance_cost', 'label' => 'Maintenance Cost'],
                ['key' => 'labor_cost', 'label' => 'Labor Cost'],
                ['key' => 'total_cost', 'label' => 'Total Cost'],
                ['key' => 'last_report_date', 'label' => 'Last Report Date'],
            ],
            'rows' => $rows,
            'cards' => [
                ['label' => 'Total Sites', 'value' => $base['site_rows']->count()],
                ['label' => 'Active Sites', 'value' => $base['site_rows']->where('site_status', ProjectStatus::Active->value)->count()],
                ['label' => 'On Hold Sites', 'value' => $base['site_rows']->where('site_status', ProjectStatus::OnHold->value)->count()],
                ['label' => 'Average Progress %', 'value' => number_format((float) $base['site_rows']->avg('latest_progress_percent'), 2).'%' ],
                ['label' => 'Total Site Cost', 'value' => number_format((float) $base['site_rows']->sum('total_cost'), 2)],
            ],
            'footer_totals' => [
                'Total Material Cost' => number_format((float) $base['site_rows']->sum('material_cost'), 2),
                'Total Equipment Cost' => number_format((float) $base['site_rows']->sum('equipment_cost'), 2),
                'Total Maintenance Cost' => number_format((float) $base['site_rows']->sum('maintenance_cost'), 2),
                'Total Labor Cost' => number_format((float) $base['site_rows']->sum('labor_cost'), 2),
                'Grand Total Cost' => number_format((float) $base['site_rows']->sum('total_cost'), 2),
            ],
        ];
    }

    private function costSummaryDataset(array $base): array
    {
        $rows = $base['site_rows']->map(fn (array $row) => [
            'project_name' => $row['project_name'],
            'site_name' => $row['site_name'],
            'material_cost' => number_format($row['material_cost'], 2),
            'equipment_cost' => number_format($row['equipment_cost'], 2),
            'maintenance_cost' => number_format($row['maintenance_cost'], 2),
            'labor_cost' => number_format($row['labor_cost'], 2),
            'other_cost' => number_format($row['other_cost'], 2),
            'total_cost' => number_format($row['total_cost'], 2),
        ])->all();

        return [
            'columns' => [
                ['key' => 'project_name', 'label' => 'Project Name'],
                ['key' => 'site_name', 'label' => 'Site Name'],
                ['key' => 'material_cost', 'label' => 'Material Cost'],
                ['key' => 'equipment_cost', 'label' => 'Equipment Cost'],
                ['key' => 'maintenance_cost', 'label' => 'Maintenance Cost'],
                ['key' => 'labor_cost', 'label' => 'Labor Cost'],
                ['key' => 'other_cost', 'label' => 'Other Cost'],
                ['key' => 'total_cost', 'label' => 'Total Cost'],
            ],
            'rows' => $rows,
            'cards' => [
                ['label' => 'Total Material Cost', 'value' => number_format((float) $base['site_rows']->sum('material_cost'), 2)],
                ['label' => 'Total Equipment Cost', 'value' => number_format((float) $base['site_rows']->sum('equipment_cost'), 2)],
                ['label' => 'Total Maintenance Cost', 'value' => number_format((float) $base['site_rows']->sum('maintenance_cost'), 2)],
                ['label' => 'Total Labor Cost', 'value' => number_format((float) $base['site_rows']->sum('labor_cost'), 2)],
                ['label' => 'Total Other Cost', 'value' => number_format((float) $base['site_rows']->sum('other_cost'), 2)],
                ['label' => 'Grand Total Cost', 'value' => number_format((float) $base['site_rows']->sum('total_cost'), 2)],
            ],
            'footer_totals' => [
                'Total Material Cost' => number_format((float) $base['site_rows']->sum('material_cost'), 2),
                'Total Equipment Cost' => number_format((float) $base['site_rows']->sum('equipment_cost'), 2),
                'Total Maintenance Cost' => number_format((float) $base['site_rows']->sum('maintenance_cost'), 2),
                'Total Labor Cost' => number_format((float) $base['site_rows']->sum('labor_cost'), 2),
                'Total Other Cost' => number_format((float) $base['site_rows']->sum('other_cost'), 2),
                'Grand Total Cost' => number_format((float) $base['site_rows']->sum('total_cost'), 2),
            ],
        ];
    }

    private function delayedSitesDataset(array $base, array $filters): array
    {
        $rowsCollection = $base['site_rows']
            ->filter(fn (array $row) => $row['delay_status'] !== 'on_track' && $row['progress_reports_count'] > 0)
            ->when(filled($filters['delay_status'] ?? null), fn (Collection $collection) => $collection->where('delay_status', $filters['delay_status']))
            ->values();

        $rows = $rowsCollection->map(fn (array $row) => [
            'site_name' => $row['site_name'],
            'project_name' => $row['project_name'],
            'site_manager' => $row['site_manager'],
            'planned_progress_percent' => number_format($row['planned_progress_percent'], 2).'%',
            'actual_progress_percent' => number_format($row['latest_progress_percent'], 2).'%',
            'variance_percent' => number_format($row['variance_percent'], 2).'%',
            'delay_days' => $row['delay_days'],
            'last_progress_report_date' => $row['last_progress_report_date'],
            'status' => str($row['delay_status'])->replace('_', ' ')->title()->toString(),
        ])->all();

        return [
            'columns' => [
                ['key' => 'site_name', 'label' => 'Site Name'],
                ['key' => 'project_name', 'label' => 'Project Name'],
                ['key' => 'site_manager', 'label' => 'Site Manager'],
                ['key' => 'planned_progress_percent', 'label' => 'Planned Progress %'],
                ['key' => 'actual_progress_percent', 'label' => 'Actual Progress %'],
                ['key' => 'variance_percent', 'label' => 'Variance %'],
                ['key' => 'delay_days', 'label' => 'Delay Days'],
                ['key' => 'last_progress_report_date', 'label' => 'Last Progress Report Date'],
                ['key' => 'status', 'label' => 'Status'],
            ],
            'rows' => $rows,
            'cards' => [
                ['label' => 'Total Delayed Sites', 'value' => $rowsCollection->count()],
                ['label' => 'Minor Delays', 'value' => $rowsCollection->where('delay_status', 'minor_delay')->count()],
                ['label' => 'Major Delays', 'value' => $rowsCollection->where('delay_status', 'major_delay')->count()],
                ['label' => 'Critical Delays', 'value' => $rowsCollection->where('delay_status', 'critical_delay')->count()],
                ['label' => 'Average Delay Days', 'value' => number_format((float) $rowsCollection->avg('delay_days'), 1)],
            ],
            'footer_totals' => [
                'Total Delayed Sites' => (string) $rowsCollection->count(),
                'Average Delay Days' => number_format((float) $rowsCollection->avg('delay_days'), 1),
            ],
        ];
    }

    private function attendanceLaborCost(AttendanceRecord $record): float
    {
        if (! in_array($record->status, [AttendanceStatus::Present, AttendanceStatus::Late], true)) {
            return 0;
        }

        $employee = $record->employee;
        $hourlyRate = (float) ($employee?->getAttribute('hourly_rate') ?? 0);
        $dailyRate = (float) ($employee?->getAttribute('daily_rate') ?? 0);
        $monthlySalary = (float) ($employee?->getAttribute('monthly_salary') ?? 0);

        if ($hourlyRate > 0) {
            return round((($record->working_minutes + $record->overtime_minutes) / 60) * $hourlyRate, 2);
        }

        if ($dailyRate > 0) {
            return round($dailyRate, 2);
        }

        if ($monthlySalary > 0) {
            return round($monthlySalary / 30, 2);
        }

        return 0;
    }

    private function plannedProgress(Site $site, Carbon $referenceDate): float
    {
        if (! $site->start_date || ! $site->expected_end_date) {
            return 0;
        }

        $start = $site->start_date->copy()->startOfDay();
        $end = $site->expected_end_date->copy()->startOfDay();

        if ($end->lessThanOrEqualTo($start)) {
            return 0;
        }

        if ($referenceDate->lessThanOrEqualTo($start)) {
            return 0;
        }

        if ($referenceDate->greaterThanOrEqualTo($end)) {
            return 100;
        }

        $totalDays = max(1, $start->diffInDays($end));
        $elapsedDays = $start->diffInDays($referenceDate);

        return round(min(100, max(0, ($elapsedDays / $totalDays) * 100)), 2);
    }

    private function delayDays(Site $site, float $variance): int
    {
        if ($variance >= 0 || ! $site->start_date || ! $site->expected_end_date) {
            return 0;
        }

        $totalDays = max(1, $site->start_date->diffInDays($site->expected_end_date));

        return (int) round(($totalDays * abs($variance)) / 100);
    }

    private function delayStatus(float $variance): string
    {
        return match (true) {
            $variance >= 0 => 'on_track',
            $variance > -10 => 'minor_delay',
            $variance > -20 => 'major_delay',
            default => 'critical_delay',
        };
    }
}
