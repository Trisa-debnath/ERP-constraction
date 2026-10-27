<?php

namespace App\Modules\Maintenance\Services\Reports;

use App\Enums\EquipmentMaintenanceStatus;
use App\Models\EquipmentMaintenanceRecord;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;

class MaintenanceSiteReportService
{
    public function build(array $filters, $user): array
    {
        $records = EquipmentMaintenanceRecord::query()
            ->with(['equipment.category', 'site'])
            ->whereHas('equipment', fn ($q) => $q->whereIn('equipment.id', EquipmentRepository::accessibleQuery($user)->select('equipment.id')))
            ->when(filled($filters['site_id'] ?? null), fn ($q) => $q->where('site_id', $filters['site_id']))
            ->when(filled($filters['status'] ?? null), fn ($q) => $q->where('status', $filters['status']))
            ->when(filled($filters['date_from'] ?? null), fn ($q) => $q->whereDate('service_date', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn ($q) => $q->whereDate('service_date', '<=', $filters['date_to']))
            ->latest('service_date')->latest('id')
            ->get();

        $siteData = $records
            ->groupBy(fn ($r) => $r->site?->site_name ?? 'Unassigned')
            ->map(fn ($group, $site) => [
                'site'               => $site,
                'total'              => $group->count(),
                'completed'          => $group->where('status', EquipmentMaintenanceStatus::Completed)->count(),
                'pending'            => $group->where('status', EquipmentMaintenanceStatus::Pending)->count(),
                'in_progress'        => $group->where('status', EquipmentMaintenanceStatus::InProgress)->count(),
                'maintenance_cost'   => round($group->sum('maintenance_cost'), 2),
            ])->sortByDesc('total')->values();

        return [
            'summary' => [
                'total_sites'    => $siteData->count(),
                'total_records'  => $records->count(),
                'total_completed' => $records->where('status', EquipmentMaintenanceStatus::Completed)->count(),
                'total_pending'  => $records->whereIn('status', [EquipmentMaintenanceStatus::Pending, EquipmentMaintenanceStatus::Scheduled])->count(),
                'total_cost'     => round($records->sum('maintenance_cost'), 2),
            ],
            'siteData' => $siteData,
            'sites'    => SiteRepository::accessibleQuery($user)->orderBy('site_name')->get(),
        ];
    }

    public function exportData(array $filters, $user): array
    {
        $report = $this->build($filters, $user);

        return [
            'title'   => 'Site Maintenance Report',
            'summary' => [
                'Total Sites'     => $report['summary']['total_sites'],
                'Total Records'   => $report['summary']['total_records'],
                'Total Completed' => $report['summary']['total_completed'],
                'Total Pending'   => $report['summary']['total_pending'],
                'Total Cost'      => number_format($report['summary']['total_cost'], 2),
            ],
            'headings'  => ['Site', 'Total', 'Completed', 'Pending', 'In Progress', 'Maintenance Cost'],
            'rows'      => $report['siteData']->map(fn ($row) => [
                $row['site'],
                $row['total'],
                $row['completed'],
                $row['pending'],
                $row['in_progress'],
                number_format($row['maintenance_cost'], 2),
            ])->values()->all(),
            'row_count' => $report['siteData']->count(),
        ];
    }
}
