<?php

namespace App\Modules\Maintenance\Services\Reports;

use App\Models\EquipmentMaintenanceRecord;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;

class MaintenanceCostReportService
{
    public function build(array $filters, $user): array
    {
        $records = EquipmentMaintenanceRecord::query()
            ->with(['equipment.category', 'site', 'costItems'])
            ->whereHas('equipment', fn ($q) => $q->whereIn('equipment.id', EquipmentRepository::accessibleQuery($user)->select('equipment.id')))
            ->when(filled($filters['site_id'] ?? null), fn ($q) => $q->where('site_id', $filters['site_id']))
            ->when(filled($filters['equipment_id'] ?? null), fn ($q) => $q->where('equipment_id', $filters['equipment_id']))
            ->when(filled($filters['date_from'] ?? null), fn ($q) => $q->whereDate('service_date', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn ($q) => $q->whereDate('service_date', '<=', $filters['date_to']))
            ->latest('service_date')->latest('id')
            ->get();

        $equipmentCosts = $records
            ->groupBy(fn ($r) => $r->equipment?->equipment_name ?? 'Unknown')
            ->map(fn ($group, $name) => [
                'equipment'        => $name,
                'site'             => $group->first()?->site?->site_name ?? 'Unassigned',
                'records'          => $group->count(),
                'maintenance_cost' => round($group->sum('maintenance_cost'), 2),
                'service_cost'     => round($group->sum(fn ($r) => $r->costItems->where('cost_type', 'service')->sum('amount')), 2),
                'parts_cost'       => round($group->sum(fn ($r) => $r->costItems->where('cost_type', 'parts')->sum('amount')), 2),
                'total_cost'       => round($group->sum('maintenance_cost'), 2),
            ])->sortByDesc('total_cost')->values();

        $siteCosts = $records
            ->groupBy(fn ($r) => $r->site?->site_name ?? 'Unassigned')
            ->map(fn ($group, $site) => [
                'site'             => $site,
                'records'          => $group->count(),
                'maintenance_cost' => round($group->sum('maintenance_cost'), 2),
                'total_cost'       => round($group->sum('maintenance_cost'), 2),
            ])->sortByDesc('total_cost')->values();

        return [
            'summary' => [
                'total_records'      => $records->count(),
                'total_maintenance'  => round($records->sum('maintenance_cost'), 2),
                'avg_cost_per_job'   => $records->count() > 0 ? round($records->sum('maintenance_cost') / $records->count(), 2) : 0,
                'highest_cost_equip' => $equipmentCosts->first()['equipment'] ?? '—',
            ],
            'equipmentCosts' => $equipmentCosts,
            'siteCosts'      => $siteCosts,
            'sites'          => SiteRepository::accessibleQuery($user)->orderBy('site_name')->get(),
        ];
    }

    public function exportData(array $filters, $user): array
    {
        $report = $this->build($filters, $user);

        return [
            'title'   => 'Maintenance Cost Report',
            'summary' => [
                'Total Records'       => $report['summary']['total_records'],
                'Total Maintenance'   => number_format($report['summary']['total_maintenance'], 2),
                'Avg Cost / Job'      => number_format($report['summary']['avg_cost_per_job'], 2),
            ],
            'headings'  => ['Equipment', 'Site', 'Records', 'Maintenance Cost', 'Total Cost'],
            'rows'      => $report['equipmentCosts']->map(fn ($row) => [
                $row['equipment'],
                $row['site'],
                $row['records'],
                number_format($row['maintenance_cost'], 2),
                number_format($row['total_cost'], 2),
            ])->values()->all(),
            'row_count' => $report['equipmentCosts']->count(),
        ];
    }
}
