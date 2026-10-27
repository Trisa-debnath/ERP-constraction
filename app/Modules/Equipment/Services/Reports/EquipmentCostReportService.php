<?php

namespace App\Modules\Equipment\Services\Reports;

use App\Models\EquipmentMaintenanceRecord;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;

class EquipmentCostReportService
{
    public function build(array $filters, $user): array
    {
        $equipment = EquipmentRepository::accessibleQuery($user)
            ->with(['category', 'assignedSite'])
            ->when(filled($filters['site_id'] ?? null), fn ($q) => $q->where('assigned_site_id', $filters['site_id']))
            ->when(filled($filters['equipment_id'] ?? null), fn ($q) => $q->where('equipment.id', $filters['equipment_id']))
            ->get();

        $equipmentIds = $equipment->pluck('id');

        $maintenanceCosts = EquipmentMaintenanceRecord::query()
            ->whereIn('equipment_id', $equipmentIds)
            ->when(filled($filters['date_from'] ?? null), fn ($q) => $q->whereDate('service_date', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn ($q) => $q->whereDate('service_date', '<=', $filters['date_to']))
            ->selectRaw('equipment_id, SUM(maintenance_cost) as total_maintenance_cost')
            ->groupBy('equipment_id')
            ->pluck('total_maintenance_cost', 'equipment_id');

        $costData = $equipment->map(function ($e) use ($maintenanceCosts) {
            $purchaseCost     = (float) ($e->purchase_cost ?? 0);
            $maintenanceCost  = (float) ($maintenanceCosts[$e->id] ?? 0);
            $totalCost        = $maintenanceCost;

            return [
                'equipment'        => $e,
                'purchase_cost'    => round($purchaseCost, 2),
                'maintenance_cost' => round($maintenanceCost, 2),
                'total_cost'       => round($totalCost, 2),
            ];
        })->sortByDesc('total_cost')->values();

        $siteCostData = $costData
            ->groupBy(fn ($row) => $row['equipment']->assignedSite?->site_name ?? 'Unassigned')
            ->map(fn ($group, $site) => [
                'site'             => $site,
                'equipment_count'  => $group->count(),
                'maintenance_cost' => round($group->sum('maintenance_cost'), 2),
                'total_cost'       => round($group->sum('total_cost'), 2),
            ])->sortByDesc('total_cost')->values();

        return [
            'summary' => [
                'total_equipment'     => $equipment->count(),
                'total_purchase_cost' => round($costData->sum('purchase_cost'), 2),
                'total_maintenance'   => round($costData->sum('maintenance_cost'), 2),
                'total_cost'          => round($costData->sum('total_cost'), 2),
            ],
            'costData'    => $costData,
            'siteCostData' => $siteCostData,
            'sites'        => SiteRepository::accessibleQuery($user)->orderBy('site_name')->get(),
        ];
    }

    public function exportData(array $filters, $user): array
    {
        $report = $this->build($filters, $user);

        return [
            'title'   => 'Equipment Cost Report',
            'summary' => [
                'Total Equipment'    => $report['summary']['total_equipment'],
                'Total Purchase Cost' => number_format($report['summary']['total_purchase_cost'], 2),
                'Total Maintenance'  => number_format($report['summary']['total_maintenance'], 2),
                'Total Cost'         => number_format($report['summary']['total_cost'], 2),
            ],
            'headings'  => ['Equipment Code', 'Equipment Name', 'Category', 'Site', 'Purchase Cost', 'Maintenance Cost', 'Total Cost'],
            'rows'      => $report['costData']->map(fn ($row) => [
                $row['equipment']->equipment_code ?? '—',
                $row['equipment']->equipment_name,
                $row['equipment']->category?->category_name ?? '—',
                $row['equipment']->assignedSite?->site_name ?? '—',
                number_format($row['purchase_cost'], 2),
                number_format($row['maintenance_cost'], 2),
                number_format($row['total_cost'], 2),
            ])->values()->all(),
            'row_count' => $report['costData']->count(),
        ];
    }
}
