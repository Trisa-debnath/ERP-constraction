<?php

namespace App\Modules\Equipment\Services\Reports;

use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;
use Carbon\Carbon;

class EquipmentUtilizationReportService
{
    public function build(array $filters, $user): array
    {
        $dateFrom = filled($filters['date_from'] ?? null) ? $filters['date_from'] : now()->startOfMonth()->toDateString();
        $dateTo   = filled($filters['date_to'] ?? null) ? $filters['date_to'] : now()->toDateString();

        $totalDays      = max(1, Carbon::parse($dateFrom)->diffInDays(Carbon::parse($dateTo)) + 1);
        $availableHours = $totalDays * 8;

        $equipment = EquipmentRepository::accessibleQuery($user)
            ->with([
                'category',
                'assignedSite',
                'meterReadings' => fn ($q) => $q->whereBetween('reading_at', [$dateFrom.' 00:00:00', $dateTo.' 23:59:59'])
                    ->orderBy('reading_at'),
            ])
            ->when(filled($filters['site_id'] ?? null), fn ($q) => $q->where('assigned_site_id', $filters['site_id']))
            ->when(filled($filters['equipment_id'] ?? null), fn ($q) => $q->where('equipment.id', $filters['equipment_id']))
            ->get();

        $equipmentData = $equipment->map(function ($e) use ($availableHours) {
            $readings  = $e->meterReadings;
            $hoursUsed = 0.0;

            if ($readings->count() >= 2) {
                $first     = $readings->first();
                $last      = $readings->last();
                $hoursUsed = max(0, (float) $last->hour_meter_reading - (float) $first->hour_meter_reading);
            }

            $utilizationPct = $availableHours > 0 ? round($hoursUsed / $availableHours * 100, 1) : 0.0;
            $idleHours      = max(0, $availableHours - $hoursUsed);

            return [
                'equipment'       => $e,
                'available_hours' => $availableHours,
                'used_hours'      => round($hoursUsed, 1),
                'idle_hours'      => round($idleHours, 1),
                'utilization_pct' => min($utilizationPct, 100.0),
            ];
        })->sortByDesc('utilization_pct')->values();

        $summary = [
            'total_equipment'     => $equipment->count(),
            'avg_utilization'     => round($equipmentData->avg('utilization_pct') ?? 0, 1),
            'total_available_hrs' => $availableHours,
            'total_used_hrs'      => round($equipmentData->sum('used_hours'), 1),
            'high_utilization'    => $equipmentData->where('utilization_pct', '>=', 70)->count(),
            'low_utilization'     => $equipmentData->where('utilization_pct', '<', 30)->count(),
        ];

        $siteSummary = $equipmentData
            ->groupBy(fn ($row) => $row['equipment']->assignedSite?->site_name ?? 'Unassigned')
            ->map(fn ($group, $site) => [
                'site'            => $site,
                'equipment_count' => $group->count(),
                'avg_utilization' => round($group->avg('utilization_pct'), 1),
                'total_used_hrs'  => round($group->sum('used_hours'), 1),
            ])->values();

        return [
            'summary'          => $summary,
            'equipmentData'    => $equipmentData,
            'siteSummary'      => $siteSummary,
            'sites'            => SiteRepository::accessibleQuery($user)->orderBy('site_name')->get(),
            'date_from'        => $dateFrom,
            'date_to'          => $dateTo,
        ];
    }

    public function exportData(array $filters, $user): array
    {
        $report = $this->build($filters, $user);

        return [
            'title'   => 'Equipment Utilization Report',
            'summary' => [
                'Total Equipment'       => $report['summary']['total_equipment'],
                'Avg Utilization %'     => $report['summary']['avg_utilization'].'%',
                'Total Available Hours' => $report['summary']['total_available_hrs'],
                'Total Used Hours'      => $report['summary']['total_used_hrs'],
            ],
            'headings'  => ['Equipment Code', 'Equipment Name', 'Site', 'Available Hours', 'Used Hours', 'Idle Hours', 'Utilization %'],
            'rows'      => $report['equipmentData']->map(fn ($row) => [
                $row['equipment']->equipment_code ?? '—',
                $row['equipment']->equipment_name,
                $row['equipment']->assignedSite?->site_name ?? '—',
                $row['available_hours'],
                $row['used_hours'],
                $row['idle_hours'],
                $row['utilization_pct'].'%',
            ])->values()->all(),
            'row_count' => $report['equipmentData']->count(),
        ];
    }
}
