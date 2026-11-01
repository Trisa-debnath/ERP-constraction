<?php

namespace App\Modules\Reporting\Services;

use App\Enums\AttendanceStatus;
use App\Enums\InventoryTransactionType;
use App\Enums\ProgressReportStatus;
use App\Enums\ProjectStatus;
use App\Models\AttendanceRecord;
use App\Models\EquipmentMaintenanceRecord;
use App\Models\InventoryTransaction;
use App\Models\LabourWeeklyPayroll;
use App\Models\ProgressReport;
use App\Models\Project;
use App\Models\Site;
use App\Models\SiteMaterialStock;
use App\Models\SubcontractorPaymentCertificate;
use App\Repositories\SiteRepository;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class ProjectCostForecastService
{
    /**
     * Build the complete report dataset for Cost Overrun Prediction and Material Waste.
     */
    public function build(array $filters, $user): array
    {
        $siteForecasts = $this->siteForecasts($filters, $user);
        $materialWaste = $this->materialWasteAnalysis($filters, $user);

        // Filter by risk level if selected
        $riskFilter = $filters['risk_level'] ?? null;
        if (filled($riskFilter) && $riskFilter !== 'all') {
            $filteredSites = $siteForecasts->where('risk_level', $riskFilter)->values();
        } else {
            $filteredSites = $siteForecasts;
        }

        // Summary metrics
        $totalBac = (float) $siteForecasts->sum('bac');
        $totalAc = (float) $siteForecasts->sum('actual_cost');
        $totalEv = (float) $siteForecasts->sum('earned_value');
        $totalPv = (float) $siteForecasts->sum('planned_value');
        $totalEac = (float) $siteForecasts->sum('eac');
        $totalVac = $totalBac - $totalEac; // negative = projected overrun

        $portfolioCpi = $totalAc > 0 ? round($totalEv / $totalAc, 3) : 1.0;
        $portfolioSpi = $totalPv > 0 ? round($totalEv / $totalPv, 3) : 1.0;

        $criticalCount = $siteForecasts->where('risk_level', 'critical')->count();
        $moderateCount = $siteForecasts->where('risk_level', 'moderate')->count();
        $onTrackCount = $siteForecasts->where('risk_level', 'on_track')->count();

        $totalWasteLoss = (float) $materialWaste->sum('financial_loss');

        $summaryCards = [
            [
                'label' => 'Total Portfolio Budget',
                'value' => '৳' . number_format($totalBac, 2),
                'description' => 'Aggregated Budget at Completion (BAC)',
                'badge' => 'BAC',
                'badge_color' => 'bg-[#F1F5F9] text-[#475467]',
            ],
            [
                'label' => 'Actual Incurred Cost',
                'value' => '৳' . number_format($totalAc, 2),
                'description' => 'Material, Labour, Subcontractors & Plant',
                'badge' => 'AC',
                'badge_color' => 'bg-[#EFF6FF] text-[#1D4ED8]',
            ],
            [
                'label' => 'Total Earned Value',
                'value' => '৳' . number_format($totalEv, 2),
                'description' => 'Work progress delivered against budget',
                'badge' => 'EV',
                'badge_color' => 'bg-[#F0FDF4] text-[#15803D]',
            ],
            [
                'label' => 'Projected Final Cost (EAC)',
                'value' => '৳' . number_format($totalEac, 2),
                'description' => 'Estimate at Completion based on CPI',
                'badge' => $totalVac < 0 ? 'Overrun Risk' : 'Within Budget',
                'badge_color' => $totalVac < 0 ? 'bg-[#FEF2F2] text-[#B91C1C]' : 'bg-[#ECFDF5] text-[#047857]',
            ],
            [
                'label' => 'Estimated Excess / Overrun',
                'value' => ($totalVac < 0 ? '+৳' . number_format(abs($totalVac), 2) : '-৳' . number_format($totalVac, 2)),
                'description' => $totalVac < 0 ? 'Projected budget excess across sites' : 'Projected budget savings across sites',
                'badge' => $totalVac < 0 ? 'CRITICAL' : 'SAFE',
                'badge_color' => $totalVac < 0 ? 'bg-[#FEF2F2] text-[#DC2626]' : 'bg-[#F0FDF4] text-[#16A34A]',
            ],
            [
                'label' => 'Portfolio CPI & SPI',
                'value' => number_format($portfolioCpi, 2) . ' / ' . number_format($portfolioSpi, 2),
                'description' => 'Cost Index (CPI) & Schedule Index (SPI)',
                'badge' => $portfolioCpi >= 1.0 ? 'Efficient' : 'Underperforming',
                'badge_color' => $portfolioCpi >= 1.0 ? 'bg-[#ECFDF5] text-[#065F46]' : 'bg-[#FFFBEB] text-[#B45309]',
            ],
            [
                'label' => 'Sites Requiring Attention',
                'value' => $criticalCount . ' High / ' . $moderateCount . ' Med',
                'description' => $criticalCount . ' critical overrun alerts active',
                'badge' => $criticalCount > 0 ? 'Action Needed' : 'Stable',
                'badge_color' => $criticalCount > 0 ? 'bg-[#FEF2F2] text-[#B91C1C]' : 'bg-[#F8FAFC] text-[#64748B]',
            ],
            [
                'label' => 'Verified Material Waste',
                'value' => '৳' . number_format($totalWasteLoss, 2),
                'description' => 'Shrinkage, transit damage & write-offs',
                'badge' => $totalWasteLoss > 0 ? 'Loss Tracked' : 'Zero Loss',
                'badge_color' => $totalWasteLoss > 0 ? 'bg-[#FFF1F2] text-[#E11D48]' : 'bg-[#F8FAFC] text-[#64748B]',
            ],
        ];

        return [
            'filters' => $filters,
            'summaryCards' => $summaryCards,
            'siteForecasts' => $filteredSites,
            'allSitesCount' => $siteForecasts->count(),
            'criticalCount' => $criticalCount,
            'moderateCount' => $moderateCount,
            'onTrackCount' => $onTrackCount,
            'materialWaste' => $materialWaste,
            'filterOptions' => $this->filterOptions($user),
            'portfolioCpi' => $portfolioCpi,
            'portfolioSpi' => $portfolioSpi,
            'totalVac' => $totalVac,
        ];
    }

    /**
     * Compute EVM predictions and forecasts for each site.
     */
    public function siteForecasts(array $filters, $user): Collection
    {
        $sites = SiteRepository::accessibleQuery($user)
            ->with(['project', 'assignedSiteManager', 'stores'])
            ->when(filled($filters['project_id'] ?? null), fn ($b) => $b->where('project_id', $filters['project_id']))
            ->when(filled($filters['site_id'] ?? null), fn ($b) => $b->where('sites.id', $filters['site_id']))
            ->when(filled($filters['site_manager_id'] ?? null), fn ($b) => $b->where('assigned_site_manager_user_id', $filters['site_manager_id']))
            ->when(filled($filters['status'] ?? null), fn ($b) => $b->where('status', $filters['status']))
            ->orderBy('site_name')
            ->get();

        $siteIds = $sites->pluck('id')->all();

        // 1. Latest Progress Reports
        $progressReports = ProgressReport::query()
            ->whereIn('site_id', $siteIds ?: [0])
            ->when(filled($filters['date_to'] ?? null), fn ($b) => $b->whereDate('report_date', '<=', $filters['date_to']))
            ->orderByDesc('report_date')
            ->orderByDesc('id')
            ->get()
            ->groupBy('site_id');

        // 2. Inventory Transactions (Material Cost)
        $transactions = InventoryTransaction::query()
            ->whereIn('site_id', $siteIds ?: [0])
            ->when(filled($filters['date_from'] ?? null), fn ($b) => $b->whereDate('transaction_date', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn ($b) => $b->whereDate('transaction_date', '<=', $filters['date_to']))
            ->get()
            ->groupBy('site_id');

        // 3. Subcontractor IPCs
        $subcontractorCerts = SubcontractorPaymentCertificate::query()
            ->whereIn('site_id', $siteIds ?: [0])
            ->whereIn('status', ['submitted', 'approved', 'paid'])
            ->when(filled($filters['date_from'] ?? null), fn ($b) => $b->whereDate('period_from', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn ($b) => $b->whereDate('period_to', '<=', $filters['date_to']))
            ->get()
            ->groupBy('site_id');

        // 4. Casual Labour Weekly Payrolls
        $labourPayrolls = LabourWeeklyPayroll::query()
            ->whereIn('site_id', $siteIds ?: [0])
            ->when(filled($filters['date_from'] ?? null), fn ($b) => $b->whereDate('week_start', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn ($b) => $b->whereDate('week_end', '<=', $filters['date_to']))
            ->get()
            ->groupBy('site_id');

        // 5. Permanent Attendance Records
        $attendance = AttendanceRecord::query()
            ->with('employee')
            ->whereIn('site_id', $siteIds ?: [0])
            ->when(filled($filters['date_from'] ?? null), fn ($b) => $b->whereDate('attendance_date', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn ($b) => $b->whereDate('attendance_date', '<=', $filters['date_to']))
            ->get()
            ->groupBy('site_id');

        // 6. Equipment Maintenance
        $maintenance = EquipmentMaintenanceRecord::query()
            ->whereIn('site_id', $siteIds ?: [0])
            ->when(filled($filters['date_from'] ?? null), fn ($b) => $b->whereDate('service_date', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn ($b) => $b->whereDate('service_date', '<=', $filters['date_to']))
            ->get()
            ->groupBy('site_id');

        return $sites->map(function (Site $site) use (
            $progressReports,
            $transactions,
            $subcontractorCerts,
            $labourPayrolls,
            $attendance,
            $maintenance,
            $filters
        ) {
            $bac = (float) ($site->estimated_budget > 0 ? $site->estimated_budget : ($site->project?->estimated_budget ?? 0));

            // Timeline & Planned Progress
            $referenceDate = filled($filters['date_to'] ?? null) ? Carbon::parse($filters['date_to']) : now();
            $plannedProgress = $this->calculatePlannedProgress($site, $referenceDate);
            $pv = round($bac * ($plannedProgress / 100), 2);

            // Latest Approved or Active Progress
            $siteProgressReports = $progressReports->get($site->id, collect());
            $approvedReport = $siteProgressReports->firstWhere('status', ProgressReportStatus::Approved);
            $latestReport = $approvedReport ?? $siteProgressReports->first();

            $actualProgress = round((float) ($latestReport?->progress_percentage ?? 0), 2);
            $ev = round($bac * ($actualProgress / 100), 2);

            // Actual Costs (AC) Breakdown
            $siteTrans = $transactions->get($site->id, collect());
            $matIssued = (float) $siteTrans->where('transaction_type', InventoryTransactionType::MaterialIssue->value)->sum('total_cost');
            $matReturned = (float) $siteTrans->where('transaction_type', InventoryTransactionType::MaterialReturn->value)->sum('total_cost');
            $materialCost = round(max(0, $matIssued - $matReturned), 2);

            $subcontractorCost = round((float) $subcontractorCerts->get($site->id, collect())->sum('gross_work_value'), 2);
            $casualLabourCost = round((float) $labourPayrolls->get($site->id, collect())->sum('total_amount'), 2);

            $permanentLabourCost = round((float) $attendance->get($site->id, collect())->sum(fn (AttendanceRecord $r) => $this->attendanceCost($r)), 2);
            $maintenanceCost = round((float) $maintenance->get($site->id, collect())->sum('maintenance_cost'), 2);

            $actualCost = round($materialCost + $subcontractorCost + $casualLabourCost + $permanentLabourCost + $maintenanceCost, 2);

            // Cost Performance Index (CPI)
            if ($actualCost > 0) {
                $cpi = round($ev / $actualCost, 3);
            } else {
                $cpi = $actualProgress > 0 ? 1.5 : 1.0;
            }

            // Schedule Performance Index (SPI)
            if ($pv > 0) {
                $spi = round($ev / $pv, 3);
            } else {
                $spi = 1.0;
            }

            // Estimate at Completion (EAC)
            if ($actualProgress >= 100) {
                $eac = $actualCost;
            } elseif ($actualProgress <= 0 && $actualCost <= 0) {
                $eac = $bac;
            } elseif ($cpi > 0.05) {
                $eac = round($bac / $cpi, 2);
            } else {
                $eac = round($actualCost + ($bac - $ev), 2);
            }

            // Composite EAC accounting for delay
            $compositeIndex = max(0.1, $cpi * $spi);
            $eacComposite = ($actualProgress > 0 && $actualProgress < 100)
                ? round($actualCost + (($bac - $ev) / $compositeIndex), 2)
                : $eac;

            // Variance at Completion (VAC)
            $vac = round($bac - $eac, 2);
            $overrunAmount = $vac < 0 ? abs($vac) : 0;
            $overrunPercentage = ($bac > 0 && $vac < 0) ? round(($overrunAmount / $bac) * 100, 1) : 0;

            // Schedule Variance
            $scheduleVariance = round($actualProgress - $plannedProgress, 2);
            $delayDays = $this->calculateDelayDays($site, $scheduleVariance);

            // Estimate to Complete (ETC)
            $etc = max(0, round($eac - $actualCost, 2));

            // Burn Rate & Risk Classification
            $riskLevel = $this->classifyRisk($actualProgress, $actualCost, $bac, $cpi, $spi, $vac, $delayDays);

            // Intelligent AI Insights & Diagnostic Text
            $aiInsight = $this->generateDiagnosticAdvice([
                'site_name' => $site->site_name,
                'bac' => $bac,
                'ac' => $actualCost,
                'ev' => $ev,
                'cpi' => $cpi,
                'spi' => $spi,
                'vac' => $vac,
                'overrun_pct' => $overrunPercentage,
                'delay_days' => $delayDays,
                'progress' => $actualProgress,
                'mat_cost' => $materialCost,
                'sub_cost' => $subcontractorCost,
                'casual_labour_cost' => $casualLabourCost,
                'perm_labour_cost' => $permanentLabourCost,
                'maintenance_cost' => $maintenanceCost,
            ]);

            return [
                'site_id' => $site->id,
                'site_code' => $site->site_code ?: '—',
                'site_name' => $site->site_name,
                'project_id' => $site->project_id,
                'project_name' => $site->project?->project_name ?? '—',
                'site_manager' => $site->assignedSiteManager?->name ?? '—',
                'status' => $site->status?->value ?? (string) $site->status,
                'start_date' => $site->start_date?->format('d M Y') ?? '—',
                'expected_end_date' => $site->expected_end_date?->format('d M Y') ?? '—',
                'bac' => $bac,
                'actual_progress' => $actualProgress,
                'planned_progress' => $plannedProgress,
                'last_report_date' => $latestReport?->report_date?->format('d M Y') ?? '—',
                'report_status' => $latestReport?->status?->value ?? 'No Reports',
                'pv' => $pv,
                'planned_value' => $pv,
                'ev' => $ev,
                'earned_value' => $ev,
                'actual_cost' => $actualCost,
                'cost_breakdown' => [
                    'material' => $materialCost,
                    'subcontractor' => $subcontractorCost,
                    'casual_labour' => $casualLabourCost,
                    'permanent_labour' => $permanentLabourCost,
                    'maintenance' => $maintenanceCost,
                ],
                'cpi' => $cpi,
                'spi' => $spi,
                'eac' => $eac,
                'eac_composite' => $eacComposite,
                'vac' => $vac,
                'etc' => $etc,
                'overrun_amount' => $overrunAmount,
                'overrun_percentage' => $overrunPercentage,
                'schedule_variance' => $scheduleVariance,
                'delay_days' => $delayDays,
                'risk_level' => $riskLevel['level'],
                'risk_badge' => $riskLevel['badge'],
                'risk_color' => $riskLevel['color'],
                'risk_title' => $riskLevel['title'],
                'ai_insight' => $aiInsight,
            ];
        })->values();
    }

    /**
     * Compute Material Variance, Shrinkage, Damaged transit and Financial Loss.
     */
    public function materialWasteAnalysis(array $filters, $user): Collection
    {
        $siteIds = SiteRepository::accessibleQuery($user)
            ->when(filled($filters['project_id'] ?? null), fn ($b) => $b->where('project_id', $filters['project_id']))
            ->when(filled($filters['site_id'] ?? null), fn ($b) => $b->where('sites.id', $filters['site_id']))
            ->pluck('sites.id')
            ->all();

        $stocks = SiteMaterialStock::query()
            ->with(['site.project', 'store', 'material.unit', 'material.category'])
            ->whereIn('site_id', $siteIds ?: [0])
            ->get();

        $transactions = InventoryTransaction::query()
            ->whereIn('site_id', $siteIds ?: [0])
            ->when(filled($filters['date_from'] ?? null), fn ($b) => $b->whereDate('transaction_date', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn ($b) => $b->whereDate('transaction_date', '<=', $filters['date_to']))
            ->get()
            ->groupBy(fn ($t) => $t->store_id . '-' . $t->material_id);

        return $stocks->map(function (SiteMaterialStock $stock) use ($transactions) {
            $key = $stock->store_id . '-' . $stock->material_id;
            $stockTrans = $transactions->get($key, collect());

            $issuedQty = (float) $stockTrans->where('transaction_type', InventoryTransactionType::MaterialIssue->value)->sum('quantity_out');
            $returnedQty = (float) $stockTrans->where('transaction_type', InventoryTransactionType::MaterialReturn->value)->sum('quantity_in');
            $netConsumedQty = max(0, $issuedQty - $returnedQty);

            // Damaged / Lost entries
            $damagedQty = (float) $stockTrans->filter(fn ($t) => in_array($t->transaction_type, [
                InventoryTransactionType::Damaged->value,
                InventoryTransactionType::Lost->value,
            ], true))->sum('quantity_out');

            // Physical count discrepancy (Negative Adjustments / Shrinkage)
            $shrinkageQty = (float) $stockTrans->where('transaction_type', InventoryTransactionType::NegativeAdjustment->value)->sum('quantity_out');

            $totalLossQty = round($damagedQty + $shrinkageQty, 3);
            $avgCost = (float) ($stock->average_cost > 0 ? $stock->average_cost : ($stock->material?->purchase_cost ?? 0));
            $financialLoss = round($totalLossQty * $avgCost, 2);

            // Variance ratio: % of issued material lost or damaged
            $lossRatio = $issuedQty > 0 ? round(($totalLossQty / $issuedQty) * 100, 1) : 0;

            $status = match (true) {
                $financialLoss > 20000 || $lossRatio > 8 => 'critical_waste',
                $financialLoss > 5000 || $lossRatio > 3 => 'moderate_waste',
                $totalLossQty > 0 => 'minor_waste',
                default => 'optimal',
            };

            return [
                'stock_id' => $stock->id,
                'project_name' => $stock->site?->project?->project_name ?? '—',
                'site_name' => $stock->site?->site_name ?? '—',
                'store_name' => $stock->store?->store_name ?? '—',
                'material_code' => $stock->material?->material_code ?? '—',
                'material_name' => $stock->material?->material_name ?? '—',
                'unit' => $stock->material?->unit?->symbol ?? 'units',
                'quantity_on_hand' => (float) $stock->quantity_on_hand,
                'average_cost' => $avgCost,
                'issued_qty' => $issuedQty,
                'returned_qty' => $returnedQty,
                'net_consumed_qty' => $netConsumedQty,
                'damaged_qty' => $damagedQty,
                'shrinkage_qty' => $shrinkageQty,
                'total_loss_qty' => $totalLossQty,
                'loss_ratio_percent' => $lossRatio,
                'financial_loss' => $financialLoss,
                'status' => $status,
                'status_label' => match ($status) {
                    'critical_waste' => 'Excessive Waste',
                    'moderate_waste' => 'Moderate Loss',
                    'minor_waste' => 'Minor Variance',
                    'optimal' => 'Normal / Optimal',
                },
                'status_color' => match ($status) {
                    'critical_waste' => 'bg-[#FEF2F2] text-[#DC2626] border-[#FECACA]',
                    'moderate_waste' => 'bg-[#FFFBEB] text-[#D97706] border-[#FDE68A]',
                    'minor_waste' => 'bg-[#EFF6FF] text-[#2563EB] border-[#BFDBFE]',
                    'optimal' => 'bg-[#F0FDF4] text-[#16A34A] border-[#BBF7D0]',
                },
            ];
        })->filter(fn ($item) => $item['issued_qty'] > 0 || $item['total_loss_qty'] > 0 || $item['quantity_on_hand'] > 0)->values();
    }

    /**
     * Filter options for dropdowns.
     */
    public function filterOptions($user): array
    {
        $sites = SiteRepository::accessibleQuery($user)->with(['project', 'assignedSiteManager'])->orderBy('site_name')->get();

        return [
            'projects' => $sites->pluck('project')->filter()->unique('id')->sortBy('project_name')->values(),
            'sites' => $sites,
            'siteManagers' => $sites->pluck('assignedSiteManager')->filter()->unique('id')->sortBy('name')->values(),
            'riskLevels' => [
                'all' => 'All Risk Levels',
                'critical' => 'High Risk / Overrun Predicted',
                'moderate' => 'Moderate Risk / Warning',
                'on_track' => 'Healthy / On Track',
                'pending' => 'Baseline / Not Started',
            ],
            'statuses' => ProjectStatus::options(),
        ];
    }

    /**
     * Calculate planned progress linearly across timeline.
     */
    private function calculatePlannedProgress(Site $site, Carbon $referenceDate): float
    {
        if (! $site->start_date || ! $site->expected_end_date) {
            return 0.0;
        }

        $start = $site->start_date->copy()->startOfDay();
        $end = $site->expected_end_date->copy()->startOfDay();

        if ($end->lessThanOrEqualTo($start)) {
            return 0.0;
        }

        if ($referenceDate->lessThanOrEqualTo($start)) {
            return 0.0;
        }

        if ($referenceDate->greaterThanOrEqualTo($end)) {
            return 100.0;
        }

        $totalDays = max(1, $start->diffInDays($end));
        $elapsedDays = $start->diffInDays($referenceDate);

        return round(min(100, max(0, ($elapsedDays / $totalDays) * 100)), 2);
    }

    /**
     * Calculate days delayed from schedule variance.
     */
    private function calculateDelayDays(Site $site, float $scheduleVariance): int
    {
        if ($scheduleVariance >= 0 || ! $site->start_date || ! $site->expected_end_date) {
            return 0;
        }

        $totalDays = max(1, $site->start_date->diffInDays($site->expected_end_date));

        return (int) round(($totalDays * abs($scheduleVariance)) / 100);
    }

    /**
     * Employee attendance cost calculation.
     */
    private function attendanceCost(AttendanceRecord $record): float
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

    /**
     * Classify EVM risk level.
     */
    private function classifyRisk(float $progress, float $ac, float $bac, float $cpi, float $spi, float $vac, int $delayDays): array
    {
        if ($progress <= 0 && $ac <= 0) {
            return [
                'level' => 'pending',
                'title' => 'Baseline Pending',
                'badge' => 'Pending',
                'color' => 'bg-[#F1F5F9] text-[#64748B] border-[#E2E8F0]',
            ];
        }

        if ($vac < 0 && ($cpi < 0.85 || abs($vac) > ($bac * 0.10) || $delayDays > 15)) {
            return [
                'level' => 'critical',
                'title' => 'Critical Overrun Alert',
                'badge' => 'High Risk',
                'color' => 'bg-[#FEF2F2] text-[#DC2626] border-[#FECACA]',
            ];
        }

        if ($vac < 0 || $cpi < 0.98 || $spi < 0.90 || $delayDays > 5) {
            return [
                'level' => 'moderate',
                'title' => 'Moderate Risk Warning',
                'badge' => 'Warning',
                'color' => 'bg-[#FFFBEB] text-[#D97706] border-[#FDE68A]',
            ];
        }

        return [
            'level' => 'on_track',
            'title' => 'On Track / Within Budget',
            'badge' => 'Healthy',
            'color' => 'bg-[#F0FDF4] text-[#16A34A] border-[#BBF7D0]',
        ];
    }

    /**
     * Generate diagnostic AI insight and actionable recommendation.
     */
    private function generateDiagnosticAdvice(array $d): string
    {
        if ($d['progress'] <= 0 && $d['ac'] <= 0) {
            return 'Baseline stage. No actual expenses or progress reports submitted yet. Ready for project kick-off.';
        }

        // Identify primary cost driver
        $costs = [
            'Subcontractor Works' => $d['sub_cost'],
            'Materials' => $d['mat_cost'],
            'Casual Labour' => $d['casual_labour_cost'],
            'Permanent Staff' => $d['perm_labour_cost'],
            'Equipment & Plant' => $d['maintenance_cost'],
        ];
        arsort($costs);
        $topDriverName = array_key_first($costs);
        $topDriverAmount = current($costs);
        $driverShare = $d['ac'] > 0 ? round(($topDriverAmount / $d['ac']) * 100) : 0;

        if ($d['vac'] < 0) {
            $overrun = number_format(abs($d['vac']), 2);
            $cpi = number_format($d['cpi'], 2);
            $rec = match ($topDriverName) {
                'Subcontractor Works' => 'Audit subcontractor interim payment certificates and verify retention deductions.',
                'Materials' => 'Restrict site material store issuances and perform physical inventory reconciliation.',
                'Casual Labour' => 'Re-evaluate daily worker rosters against planned weekly site milestones.',
                default => 'Review plant utilization and maintenance schedule to cut operating costs.',
            };

            return "Predicted Overrun of ৳{$overrun} ({$d['overrun_pct']}%). Current cost efficiency is low (CPI: {$cpi}). Primary cost driver is {$topDriverName} ({$driverShare}% of total cost). Recommended: {$rec}";
        }

        if ($d['cpi'] >= 1.0) {
            $savings = number_format($d['vac'], 2);
            $delayNote = $d['delay_days'] > 0 ? " Note: Site has a slight schedule lag of {$d['delay_days']} days." : " Schedule is on track.";

            return "Cost efficiency is strong (CPI: {$d['cpi']}). Forecast indicates completion within budget with ৳{$savings} in projected savings.{$delayNote}";
        }

        return "Operating near baseline (CPI: {$d['cpi']}). Progress is {$d['progress']}% with total burn of ৳" . number_format($d['ac'], 2) . ". Maintain monitoring on {$topDriverName}.";
    }
}
