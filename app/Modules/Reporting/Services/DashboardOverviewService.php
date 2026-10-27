<?php

namespace App\Modules\Reporting\Services;

use App\Enums\ApprovalRequestStatus;
use App\Enums\EquipmentStatus;
use App\Enums\MaterialIssueStatus;
use App\Enums\MaterialTransferStatus;
use App\Enums\ProjectStatus;
use App\Enums\PurchaseRequestStatus;
use App\Enums\StockAlertStatus;
use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Models\MaterialIssueRequest;
use App\Models\MaterialTransfer;
use App\Models\ProgressReport;
use App\Models\Project;
use App\Models\PurchaseReorderRequest;
use App\Models\StockAlert;
use App\Modules\Approvals\Services\ApprovalEligibilityService;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;
use Illuminate\Support\Facades\Cache;

class DashboardOverviewService
{
    public function build($user): array
    {
        $siteIds = SiteRepository::accessibleQuery($user)->pluck('sites.id')->all();
        $cacheKey = 'dashboard:overview:'.$user->id.':'.md5(json_encode($siteIds));

        return Cache::remember($cacheKey, now()->addMinutes(5), function () use ($user, $siteIds) {
            $today = now()->toDateString();

            $siteQuery = SiteRepository::accessibleQuery($user)->with('project');
            $progressReports = ProgressReport::query()
                ->with(['site.project'])
                ->whereIn('site_id', $siteIds ?: [0])
                ->latest('report_date')
                ->latest('id')
                ->limit(6)
                ->get();

            return [
                'widgets' => [
                    'total_sites' => (clone $siteQuery)->count(),
                    'active_projects' => Project::query()
                        ->where('status', ProjectStatus::Active->value)
                        ->whereHas('sites', fn ($builder) => $builder->whereIn('sites.id', $siteIds ?: [0]))
                        ->distinct('projects.id')
                        ->count('projects.id'),
                    'total_employees' => Employee::query()
                        ->where(function ($builder) use ($siteIds) {
                            $builder->whereIn('assigned_site_id', $siteIds ?: [0])
                                ->orWhereHas('siteAssignments', fn ($assignment) => $assignment->whereIn('site_id', $siteIds ?: [0]));
                        })
                        ->distinct('employees.id')
                        ->count('employees.id'),
                    'todays_attendance' => AttendanceRecord::query()
                        ->whereIn('site_id', $siteIds ?: [0])
                        ->whereDate('attendance_date', $today)
                        ->count(),
                    'material_requests' => MaterialIssueRequest::query()
                        ->whereIn('site_id', $siteIds ?: [0])
                        ->whereNotIn('status', [
                            MaterialIssueStatus::Draft->value,
                            MaterialIssueStatus::SiteManagerRejected->value,
                            MaterialIssueStatus::Closed->value,
                        ])
                        ->count(),
                    'low_stock_alerts' => StockAlert::query()
                        ->whereIn('site_id', $siteIds ?: [0])
                        ->whereIn('status', [StockAlertStatus::Open->value, StockAlertStatus::Acknowledged->value])
                        ->count(),
                    'pending_approvals' => app(ApprovalEligibilityService::class)
                        ->visibleQuery($user)
                        ->whereIn('status', [ApprovalRequestStatus::Submitted->value, ApprovalRequestStatus::InProgress->value])
                        ->count(),
                    'purchase_requests' => PurchaseReorderRequest::query()
                        ->whereIn('site_id', $siteIds ?: [0])
                        ->whereIn('status', [
                            PurchaseRequestStatus::PendingAuthorization->value,
                            PurchaseRequestStatus::Approved->value,
                            PurchaseRequestStatus::Purchased->value,
                        ])
                        ->count(),
                    'equipment_under_maintenance' => EquipmentRepository::accessibleQuery($user)
                        ->where('working_status', EquipmentStatus::UnderMaintenance->value)
                        ->count(),
                    'transfers_in_transit' => MaterialTransfer::query()
                        ->where(function ($builder) use ($siteIds) {
                            $builder->whereIn('source_site_id', $siteIds ?: [0])
                                ->orWhereIn('destination_site_id', $siteIds ?: [0]);
                        })
                        ->whereIn('status', [
                            MaterialTransferStatus::InTransit->value,
                            MaterialTransferStatus::PartiallyReceived->value,
                        ])
                        ->count(),
                ],
                'recent_progress_reports' => $progressReports,
                'open_stock_alerts' => StockAlert::query()
                    ->with(['site.project', 'store', 'material'])
                    ->whereIn('site_id', $siteIds ?: [0])
                    ->whereIn('status', [StockAlertStatus::Open->value, StockAlertStatus::Acknowledged->value])
                    ->latest('detected_at')
                    ->limit(6)
                    ->get(),
                'transfers_in_transit' => MaterialTransfer::query()
                    ->with(['sourceSite.project', 'destinationSite.project', 'requester'])
                    ->where(function ($builder) use ($siteIds) {
                        $builder->whereIn('source_site_id', $siteIds ?: [0])
                            ->orWhereIn('destination_site_id', $siteIds ?: [0]);
                    })
                    ->whereIn('status', [
                        MaterialTransferStatus::InTransit->value,
                        MaterialTransferStatus::PartiallyReceived->value,
                    ])
                    ->latest('dispatched_at')
                    ->limit(6)
                    ->get(),
            ];
        });
    }
}
