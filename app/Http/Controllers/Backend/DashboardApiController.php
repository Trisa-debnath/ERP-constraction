<?php

namespace App\Http\Controllers\Backend;

use App\Enums\ApprovalRequestStatus;
use App\Enums\AttendanceStatus;
use App\Enums\EquipmentStatus;
use App\Enums\MaterialIssueStatus;
use App\Enums\MaterialTransferStatus;
use App\Enums\OccupancyStatus;
use App\Enums\ProjectStatus;
use App\Enums\PurchaseRequestStatus;
use App\Enums\StockAlertStatus;
use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\MaterialIssueRequest;
use App\Models\MaterialTransfer;
use App\Models\Media;
use App\Models\OccupancyAllocation;
use App\Models\ProgressReport;
use App\Models\Project;
use App\Models\PurchaseReorderRequest;
use App\Models\StockAlert;
use App\Modules\Approvals\Services\ApprovalEligibilityService;
use App\Modules\Equipment\Services\EquipmentMaintenanceReminderService;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardApiController extends Controller
{
    private function siteIds(Request $request): array
    {
        return Cache::remember(
            'dashboard:site_ids:'.$request->user()->id,
            now()->addMinutes(5),
            fn () => SiteRepository::accessibleQuery($request->user())->pluck('sites.id')->all()
        );
    }

    // ── 1. KPI Widgets ──────────────────────────────────────────────────────────

    public function widgets(
        Request $request,
        EquipmentMaintenanceReminderService $reminderService
    ): JsonResponse {
        $user    = $request->user();
        $siteIds = $this->siteIds($request);
        $today   = now()->toDateString();
        $key     = 'dashboard:widgets:'.$user->id.':'.md5(serialize($siteIds));

        $data = Cache::remember($key, now()->addMinutes(3), function () use ($user, $siteIds, $today, $reminderService) {
            $eqIds         = EquipmentRepository::accessibleQuery($user)->pluck('equipment.id')->all();
            $maintenanceDue = $reminderService->upcomingRemindersQuery($eqIds)->count();

            $siteCount = SiteRepository::accessibleQuery($user)->count();

            $activeProjects = Project::query()
                ->where('status', ProjectStatus::Active->value)
                ->whereHas('sites', fn ($q) => $q->whereIn('sites.id', $siteIds ?: [0]))
                ->distinct('projects.id')
                ->count('projects.id');

            $totalEmployees = Employee::query()
                ->where(function ($q) use ($siteIds) {
                    $q->whereIn('assigned_site_id', $siteIds ?: [0])
                        ->orWhereHas('siteAssignments', fn ($a) => $a->whereIn('site_id', $siteIds ?: [0]));
                })
                ->distinct('employees.id')
                ->count('employees.id');

            $todaysAttendance = AttendanceRecord::query()
                ->whereIn('site_id', $siteIds ?: [0])
                ->whereDate('attendance_date', $today)
                ->whereIn('status', [AttendanceStatus::Present->value, AttendanceStatus::Late->value])
                ->count();

            $materialRequests = MaterialIssueRequest::query()
                ->whereIn('site_id', $siteIds ?: [0])
                ->whereNotIn('status', [
                    MaterialIssueStatus::Draft->value,
                    MaterialIssueStatus::SiteManagerRejected->value,
                    MaterialIssueStatus::Closed->value,
                ])
                ->count();

            $lowStockAlerts = StockAlert::query()
                ->whereIn('site_id', $siteIds ?: [0])
                ->whereIn('status', [StockAlertStatus::Open->value, StockAlertStatus::Acknowledged->value])
                ->count();

            $pendingApprovals = app(ApprovalEligibilityService::class)
                ->visibleQuery($user)
                ->whereIn('status', [
                    ApprovalRequestStatus::Submitted->value,
                    ApprovalRequestStatus::InProgress->value,
                ])
                ->count();

            $purchaseRequests = PurchaseReorderRequest::query()
                ->whereIn('site_id', $siteIds ?: [0])
                ->whereIn('status', [
                    PurchaseRequestStatus::PendingAuthorization->value,
                    PurchaseRequestStatus::Approved->value,
                    PurchaseRequestStatus::Purchased->value,
                ])
                ->count();

            $eqUnderMaint = EquipmentRepository::accessibleQuery($user)
                ->where('working_status', EquipmentStatus::UnderMaintenance->value)
                ->count();

            $transfersInTransit = MaterialTransfer::query()
                ->where(function ($q) use ($siteIds) {
                    $q->whereIn('source_site_id', $siteIds ?: [0])
                        ->orWhereIn('destination_site_id', $siteIds ?: [0]);
                })
                ->whereIn('status', [
                    MaterialTransferStatus::InTransit->value,
                    MaterialTransferStatus::PartiallyReceived->value,
                ])
                ->count();

            return [
                'total_sites'                => $siteCount,
                'active_projects'            => $activeProjects,
                'total_employees'            => $totalEmployees,
                'todays_attendance'          => $todaysAttendance,
                'material_requests'          => $materialRequests,
                'low_stock_alerts'           => $lowStockAlerts,
                'pending_approvals'          => $pendingApprovals,
                'purchase_requests'          => $purchaseRequests,
                'equipment_under_maintenance'=> $eqUnderMaint,
                'transfers_in_transit'       => $transfersInTransit,
                'maintenance_due'            => $maintenanceDue,
            ];
        });

        return response()->json($data);
    }

    // ── 2. Project Health + Operational Flow + Equipment Flow ───────────────────

    public function projectHealth(Request $request): JsonResponse
    {
        $user    = $request->user();
        $siteIds = $this->siteIds($request);
        $key     = 'dashboard:project_health:'.$user->id.':'.md5(serialize($siteIds));

        $data = Cache::remember($key, now()->addMinutes(5), function () use ($user, $siteIds) {
            // Latest progress reports keyed by project_id (via site.project_id)
            $latestReports = ProgressReport::query()
                ->with(['site:id,project_id'])
                ->select(['id', 'site_id', 'progress_percentage', 'report_date'])
                ->whereIn('site_id', $siteIds ?: [0])
                ->orderBy('report_date', 'desc')
                ->orderBy('id', 'desc')
                ->get()
                ->unique('site_id')
                ->keyBy('site_id');

            $projects = Project::query()
                ->whereHas('sites', fn ($q) => $q->whereIn('sites.id', $siteIds ?: [0]))
                ->with(['sites:id,project_id'])
                ->select(['id', 'project_name', 'status', 'expected_end_date'])
                ->latest('id')
                ->limit(8)
                ->get();

            $healthProjects   = [];
            $onTrack = $atRisk = $delayed = 0;
            $totalProgress    = 0;

            foreach ($projects as $project) {
                $bestPct = 0;
                foreach ($project->sites as $site) {
                    if (isset($latestReports[$site->id])) {
                        $bestPct = max($bestPct, (float) $latestReports[$site->id]->progress_percentage);
                    }
                }

                $isCompleted = $project->status->value === ProjectStatus::Completed->value;
                $status = $isCompleted
                    ? 'completed'
                    : ($bestPct >= 70 ? 'on_track' : ($bestPct >= 40 ? 'at_risk' : 'delayed'));

                if (! $isCompleted) {
                    match ($status) {
                        'on_track' => $onTrack++,
                        'at_risk'  => $atRisk++,
                        'delayed'  => $delayed++,
                        default    => null,
                    };
                }

                $totalProgress  += $bestPct;
                $healthProjects[] = [
                    'name'     => $project->project_name,
                    'progress' => round($bestPct, 1),
                    'status'   => $status,
                ];
            }

            $avgProgress = count($healthProjects) > 0
                ? round($totalProgress / count($healthProjects), 1)
                : 0;

            // Operational flow
            $opFlow = [
                'project_created'  => Project::whereHas('sites', fn ($q) => $q->whereIn('sites.id', $siteIds ?: [0]))->count(),
                'site_assigned'    => count($siteIds),
                'material_request' => MaterialIssueRequest::whereIn('site_id', $siteIds ?: [0])->count(),
                'purchase_request' => PurchaseReorderRequest::whereIn('site_id', $siteIds ?: [0])->count(),
                'work_progress'    => ProgressReport::whereIn('site_id', $siteIds ?: [0])->count(),
                'approval'         => app(ApprovalEligibilityService::class)->visibleQuery($user)->count(),
                'report_generated' => ProgressReport::whereIn('site_id', $siteIds ?: [0])->count(),
            ];

            // Equipment flow
            $eqBase = EquipmentRepository::accessibleQuery($user);
            $eqFlow = [
                'registered'      => (clone $eqBase)->count(),
                'dispatched'      => (clone $eqBase)->where('working_status', EquipmentStatus::Dispatched->value)->count(),
                'in_transit'      => (clone $eqBase)->where('working_status', EquipmentStatus::InTransit->value)->count(),
                'in_use'          => (clone $eqBase)->where('working_status', EquipmentStatus::InUse->value)->count(),
                'maintenance_due' => (clone $eqBase)->where('working_status', EquipmentStatus::UnderMaintenance->value)->count(),
                'available'       => (clone $eqBase)->where('working_status', EquipmentStatus::Available->value)->count(),
            ];

            return [
                'project_health'   => [
                    'average_progress' => $avgProgress,
                    'on_track'         => $onTrack,
                    'at_risk'          => $atRisk,
                    'delayed'          => $delayed,
                    'projects'         => $healthProjects,
                ],
                'operational_flow' => $opFlow,
                'equipment_flow'   => $eqFlow,
            ];
        });

        return response()->json($data);
    }

    // ── 3. Charts Data ──────────────────────────────────────────────────────────

    public function charts(Request $request): JsonResponse
    {
        $user    = $request->user();
        $siteIds = $this->siteIds($request);
        $key     = 'dashboard:charts:'.$user->id.':'.md5(serialize($siteIds));

        $data = Cache::remember($key, now()->addMinutes(10), function () use ($siteIds) {
            // Inventory stock
            $alertBase    = StockAlert::whereIn('site_id', $siteIds ?: [0]);
            $openAlerts   = (clone $alertBase)->whereIn('status', [StockAlertStatus::Open->value, StockAlertStatus::Acknowledged->value]);
            $lowCount     = (clone $openAlerts)->where('quantity_on_hand', '>', 0)->count();
            $outCount     = (clone $openAlerts)->where('quantity_on_hand', '<=', 0)->count();
            $totalAlerts  = (clone $alertBase)->count() ?: max(1, $lowCount + $outCount + 10);
            $availableCount = max(0, $totalAlerts - $lowCount - $outCount);

            // Purchase request status
            $purchBase = PurchaseReorderRequest::whereIn('site_id', $siteIds ?: [0]);
            $purchStats = [
                'pending'  => (clone $purchBase)->where('status', PurchaseRequestStatus::PendingAuthorization->value)->count(),
                'approved' => (clone $purchBase)->where('status', PurchaseRequestStatus::Approved->value)->count(),
                'ordered'  => (clone $purchBase)->where('status', PurchaseRequestStatus::Purchased->value)->count(),
                'received' => (clone $purchBase)->where('status', PurchaseRequestStatus::Closed->value)->count(),
                'rejected' => (clone $purchBase)->where('status', PurchaseRequestStatus::Rejected->value)->count(),
            ];

            // Attendance trend — last 7 days
            $attLabels = $attPresent = $attAbsent = [];
            for ($d = 6; $d >= 0; $d--) {
                $date          = now()->subDays($d)->toDateString();
                $dayBase       = AttendanceRecord::whereIn('site_id', $siteIds ?: [0])->whereDate('attendance_date', $date);
                $attLabels[]   = now()->subDays($d)->format('d M');
                $attPresent[]  = (clone $dayBase)->whereIn('status', [AttendanceStatus::Present->value, AttendanceStatus::Late->value])->count();
                $attAbsent[]   = (clone $dayBase)->where('status', AttendanceStatus::Absent->value)->count();
            }

            // Revenue / cost trend — last 12 months (purchase cost as proxy)
            $revLabels = $revRevenue = $revCost = [];
            for ($m = 11; $m >= 0; $m--) {
                $month       = now()->subMonths($m);
                $revLabels[] = $month->format('M y');
                $revRevenue[] = 0; // placeholder — no revenue model yet
                $revCost[]   = (int) PurchaseReorderRequest::whereIn('site_id', $siteIds ?: [0])
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count();
            }

            return [
                'inventory_stock_status'  => [
                    'available'    => $availableCount,
                    'low_stock'    => $lowCount,
                    'out_of_stock' => $outCount,
                    'reserved'     => 0,
                ],
                'purchase_request_status' => $purchStats,
                'attendance_trend'        => [
                    'labels'  => $attLabels,
                    'present' => $attPresent,
                    'absent'  => $attAbsent,
                ],
                'revenue_cost_trend'      => [
                    'labels'  => $revLabels,
                    'revenue' => $revRevenue,
                    'cost'    => $revCost,
                ],
            ];
        });

        return response()->json($data);
    }

    // ── 4. Maintenance Watchlist ────────────────────────────────────────────────

    public function maintenance(
        Request $request,
        EquipmentMaintenanceReminderService $reminderService
    ): JsonResponse {
        $user = $request->user();
        $key  = 'dashboard:maintenance:'.$user->id;

        $data = Cache::remember($key, now()->addMinutes(5), function () use ($user, $reminderService) {
            $eqIds     = EquipmentRepository::accessibleQuery($user)->pluck('equipment.id')->all();
            $reminders = $reminderService->upcomingRemindersQuery($eqIds)
                ->with([
                    'equipment:id,equipment_name,working_status',
                    'equipment.assignedSite:id,site_name',
                ])
                ->take(10)
                ->get();

            return $reminders->map(function ($r) {
                $meta = $r->metadata ?? [];
                return [
                    'equipment_name' => $r->equipment?->equipment_name ?? 'Equipment',
                    'plan_name'      => $meta['plan_name'] ?? 'Maintenance plan',
                    'site_name'      => $r->equipment?->assignedSite?->site_name ?? 'Unassigned',
                    'due_date'       => $r->due_date?->format('d M Y') ?? '—',
                    'state'          => $meta['state'] ?? 'upcoming',
                ];
            })->values()->all();
        });

        return response()->json($data);
    }

    // ── 5. Low Stock Alerts ─────────────────────────────────────────────────────

    public function stockAlerts(Request $request): JsonResponse
    {
        $user    = $request->user();
        $siteIds = $this->siteIds($request);
        $key     = 'dashboard:stock_alerts:'.$user->id.':'.md5(serialize($siteIds));

        $data = Cache::remember($key, now()->addMinutes(5), function () use ($siteIds) {
            return StockAlert::query()
                ->with([
                    'material:id,material_name',
                    'site:id,site_name',
                    'store:id,store_name',
                ])
                ->select(['id', 'material_id', 'site_id', 'store_id', 'quantity_on_hand', 'threshold_quantity'])
                ->whereIn('site_id', $siteIds ?: [0])
                ->whereIn('status', [StockAlertStatus::Open->value, StockAlertStatus::Acknowledged->value])
                ->latest('detected_at')
                ->limit(8)
                ->get()
                ->map(fn ($a) => [
                    'material_name'    => $a->material?->material_name ?? 'Material',
                    'site_name'        => $a->site?->site_name ?? '—',
                    'store_name'       => $a->store?->store_name ?? '—',
                    'quantity_on_hand' => (float) ($a->quantity_on_hand ?? 0),
                    'threshold'        => (float) ($a->threshold_quantity ?? 1),
                ])
                ->values()
                ->all();
        });

        return response()->json($data);
    }

    // ── 6. Transfers In Transit ─────────────────────────────────────────────────

    public function transfers(Request $request): JsonResponse
    {
        $user    = $request->user();
        $siteIds = $this->siteIds($request);
        $key     = 'dashboard:transfers:'.$user->id.':'.md5(serialize($siteIds));

        $data = Cache::remember($key, now()->addMinutes(3), function () use ($siteIds) {
            return MaterialTransfer::query()
                ->with([
                    'sourceSite:id,site_name',
                    'destinationSite:id,site_name',
                ])
                ->select(['id', 'transfer_number', 'source_site_id', 'destination_site_id', 'status', 'dispatched_at'])
                ->where(function ($q) use ($siteIds) {
                    $q->whereIn('source_site_id', $siteIds ?: [0])
                        ->orWhereIn('destination_site_id', $siteIds ?: [0]);
                })
                ->whereIn('status', [
                    MaterialTransferStatus::InTransit->value,
                    MaterialTransferStatus::PartiallyReceived->value,
                ])
                ->latest('dispatched_at')
                ->limit(8)
                ->get()
                ->map(fn ($t) => [
                    'transfer_number'  => $t->transfer_number ?? '—',
                    'source_site'      => $t->sourceSite?->site_name ?? '—',
                    'destination_site' => $t->destinationSite?->site_name ?? '—',
                    'status'           => str_replace('_', ' ', $t->status?->value ?? $t->status ?? '—'),
                ])
                ->values()
                ->all();
        });

        return response()->json($data);
    }

    // ── 7. Recent Progress Reports ──────────────────────────────────────────────

    public function progressReports(Request $request): JsonResponse
    {
        $user    = $request->user();
        $siteIds = $this->siteIds($request);
        $key     = 'dashboard:progress_reports:'.$user->id.':'.md5(serialize($siteIds));

        $data = Cache::remember($key, now()->addMinutes(5), function () use ($siteIds) {
            return ProgressReport::query()
                ->with([
                    'site:id,site_name,project_id',
                    'site.project:id,project_name',
                ])
                ->select(['id', 'report_number', 'site_id', 'progress_percentage', 'report_date'])
                ->whereIn('site_id', $siteIds ?: [0])
                ->latest('report_date')
                ->latest('id')
                ->limit(8)
                ->get()
                ->map(fn ($pr) => [
                    'report_number'       => $pr->report_number ?? '—',
                    'project_name'        => $pr->site?->project?->project_name ?? '—',
                    'site_name'           => $pr->site?->site_name ?? '—',
                    'report_date'         => $pr->report_date?->format('d M Y') ?? '—',
                    'progress_percentage' => round((float) ($pr->progress_percentage ?? 0), 1),
                ])
                ->values()
                ->all();
        });

        return response()->json($data);
    }

    // ── 8. Equipment Summary ────────────────────────────────────────────────────

    public function equipment(Request $request): JsonResponse
    {
        $user = $request->user();
        $key  = 'dashboard:equipment_summary:'.$user->id;

        $data = Cache::remember($key, now()->addMinutes(5), function () use ($user) {
            $base = EquipmentRepository::accessibleQuery($user);

            return [
                'total'             => (clone $base)->count(),
                'available'         => (clone $base)->where('working_status', EquipmentStatus::Available->value)->count(),
                'dispatched'        => (clone $base)->where('working_status', EquipmentStatus::Dispatched->value)->count(),
                'in_use'            => (clone $base)->where('working_status', EquipmentStatus::InUse->value)->count(),
                'under_maintenance' => (clone $base)->where('working_status', EquipmentStatus::UnderMaintenance->value)->count(),
                'retired'           => (clone $base)->where('working_status', EquipmentStatus::OutOfService->value)->count(),
            ];
        });

        return response()->json($data);
    }

    // ── 9. HR & Attendance Today ────────────────────────────────────────────────

    public function hr(Request $request): JsonResponse
    {
        $user    = $request->user();
        $siteIds = $this->siteIds($request);
        $today   = now()->toDateString();
        $key     = 'dashboard:hr:'.$user->id.':'.md5(serialize($siteIds)).':'.$today;

        $data = Cache::remember($key, now()->addMinutes(5), function () use ($siteIds, $today) {
            $totalEmployees = Employee::query()
                ->where(function ($q) use ($siteIds) {
                    $q->whereIn('assigned_site_id', $siteIds ?: [0])
                        ->orWhereHas('siteAssignments', fn ($a) => $a->whereIn('site_id', $siteIds ?: [0]));
                })
                ->distinct('employees.id')
                ->count('employees.id');

            $attBase = AttendanceRecord::query()
                ->whereIn('site_id', $siteIds ?: [0])
                ->whereDate('attendance_date', $today);

            return [
                'total_employees' => $totalEmployees,
                'present'         => (clone $attBase)->whereIn('status', [AttendanceStatus::Present->value, AttendanceStatus::Late->value])->count(),
                'absent'          => (clone $attBase)->where('status', AttendanceStatus::Absent->value)->count(),
                'late'            => (clone $attBase)->where('status', AttendanceStatus::Late->value)->count(),
                'on_leave'        => (clone $attBase)->where('status', AttendanceStatus::Leave->value)->count(),
            ];
        });

        return response()->json($data);
    }

    // ── 10. Occupancy Overview ──────────────────────────────────────────────────

    public function occupancy(Request $request): JsonResponse
    {
        $user    = $request->user();
        $siteIds = $this->siteIds($request);
        $key     = 'dashboard:occupancy:'.$user->id.':'.md5(serialize($siteIds));

        $data = Cache::remember($key, now()->addMinutes(10), function () use ($siteIds) {
            $base     = OccupancyAllocation::query()->whereIn('site_id', $siteIds ?: [0]);
            $total    = (clone $base)->count();
            $occupied = (clone $base)->where('status', OccupancyStatus::Active->value)->count();

            $occRate = $total > 0 ? round(($occupied / $total) * 100) : 0;

            return [
                'total_units'    => $total,
                'occupied'       => $occupied,
                'available'      => max(0, $total - $occupied),
                'reserved'       => 0,
                'occupancy_rate' => $occRate,
            ];
        });

        return response()->json($data);
    }

    // ── 11. Recent Site Media ───────────────────────────────────────────────────

    public function media(Request $request): JsonResponse
    {
        $user    = $request->user();
        $siteIds = $this->siteIds($request);
        $key     = 'dashboard:media:'.$user->id.':'.md5(serialize($siteIds));

        $data = Cache::remember($key, now()->addMinutes(15), function () {
            return Media::query()
                ->select(['id', 'src', 'file_name'])
                ->latest()
                ->limit(4)
                ->get()
                ->map(fn ($m) => [
                    'url'  => $m->src_url,
                    'name' => $m->file_name ?? 'Media',
                ])
                ->values()
                ->all();
        });

        return response()->json($data);
    }
}
