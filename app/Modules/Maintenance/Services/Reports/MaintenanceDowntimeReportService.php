<?php

namespace App\Modules\Maintenance\Services\Reports;

use App\Enums\EquipmentMaintenanceStatus;
use App\Models\EquipmentMaintenanceRecord;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;

class MaintenanceDowntimeReportService
{
    public function build(array $filters, $user): array
    {
        $records = EquipmentMaintenanceRecord::query()
            ->with(['equipment.category', 'site'])
            ->whereHas('equipment', fn ($q) => $q->whereIn('equipment.id', EquipmentRepository::accessibleQuery($user)->select('equipment.id')))
            ->whereNotNull('started_at')
            ->when(filled($filters['site_id'] ?? null), fn ($q) => $q->where('site_id', $filters['site_id']))
            ->when(filled($filters['equipment_id'] ?? null), fn ($q) => $q->where('equipment_id', $filters['equipment_id']))
            ->when(filled($filters['date_from'] ?? null), fn ($q) => $q->whereDate('service_date', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn ($q) => $q->whereDate('service_date', '<=', $filters['date_to']))
            ->latest('service_date')->latest('id')
            ->get();

        $downtimeData = $records->map(function ($r) {
            $startedAt    = $r->started_at;
            $endedAt      = $r->completed_at ?? now();
            $downtimeHrs  = $startedAt ? round($startedAt->diffInMinutes($endedAt) / 60, 1) : 0;
            $downtimeDays = $startedAt ? round($downtimeHrs / 24, 1) : 0;

            return [
                'record'        => $r,
                'downtime_hrs'  => $downtimeHrs,
                'downtime_days' => $downtimeDays,
                'is_completed'  => $r->status === EquipmentMaintenanceStatus::Completed,
                'reason'        => str($r->maintenance_type ?? 'maintenance')->replace('_', ' ')->title()->toString(),
            ];
        })->sortByDesc('downtime_hrs')->values();

        $siteDowntime = $downtimeData
            ->groupBy(fn ($row) => $row['record']->site?->site_name ?? 'Unassigned')
            ->map(fn ($group, $site) => [
                'site'              => $site,
                'incidents'         => $group->count(),
                'total_downtime_hrs' => round($group->sum('downtime_hrs'), 1),
                'avg_downtime_hrs'  => round($group->avg('downtime_hrs'), 1),
            ])->sortByDesc('total_downtime_hrs')->values();

        $equipmentDowntime = $downtimeData
            ->groupBy(fn ($row) => $row['record']->equipment?->equipment_name ?? 'Unknown')
            ->map(fn ($group, $name) => [
                'equipment'          => $name,
                'incidents'          => $group->count(),
                'total_downtime_hrs' => round($group->sum('downtime_hrs'), 1),
            ])->sortByDesc('total_downtime_hrs')->values();

        return [
            'summary' => [
                'total_incidents'    => $downtimeData->count(),
                'total_downtime_hrs' => round($downtimeData->sum('downtime_hrs'), 1),
                'avg_downtime_hrs'   => round($downtimeData->avg('downtime_hrs') ?? 0, 1),
                'active_incidents'   => $downtimeData->where('is_completed', false)->count(),
            ],
            'downtimeData'      => $downtimeData,
            'siteDowntime'      => $siteDowntime,
            'equipmentDowntime' => $equipmentDowntime,
            'sites'             => SiteRepository::accessibleQuery($user)->orderBy('site_name')->get(),
        ];
    }

    public function exportData(array $filters, $user): array
    {
        $report = $this->build($filters, $user);

        return [
            'title'   => 'Equipment Downtime Report',
            'summary' => [
                'Total Incidents'    => $report['summary']['total_incidents'],
                'Total Downtime Hrs' => $report['summary']['total_downtime_hrs'],
                'Avg Downtime Hrs'   => $report['summary']['avg_downtime_hrs'],
                'Active Incidents'   => $report['summary']['active_incidents'],
            ],
            'headings'  => ['Equipment', 'Site', 'Downtime Hours', 'Downtime Days', 'Reason', 'Start Date', 'End Date'],
            'rows'      => $report['downtimeData']->map(fn ($row) => [
                $row['record']->equipment?->equipment_name ?? '—',
                $row['record']->site?->site_name ?? 'Unassigned',
                $row['downtime_hrs'],
                $row['downtime_days'],
                $row['reason'],
                $row['record']->started_at?->format('Y-m-d') ?? '—',
                $row['record']->completed_at?->format('Y-m-d') ?? 'Ongoing',
            ])->values()->all(),
            'row_count' => $report['downtimeData']->count(),
        ];
    }
}
