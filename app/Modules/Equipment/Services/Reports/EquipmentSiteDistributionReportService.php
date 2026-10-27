<?php

namespace App\Modules\Equipment\Services\Reports;

use App\Enums\EquipmentStatus;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;

class EquipmentSiteDistributionReportService
{
    public function build(array $filters, $user): array
    {
        $equipment = EquipmentRepository::accessibleQuery($user)
            ->with(['assignedSite', 'category'])
            ->when(filled($filters['category_id'] ?? null), fn ($q) => $q->where('category_id', $filters['category_id']))
            ->get();

        $sites = SiteRepository::accessibleQuery($user)->orderBy('site_name')->get();

        $siteRows = $sites
            ->when(filled($filters['site_id'] ?? null), fn ($c) => $c->where('id', (int) $filters['site_id']))
            ->map(function ($site) use ($equipment) {
                $siteEquipment = $equipment->where('assigned_site_id', $site->id);

                return [
                    'site'        => $site->site_name,
                    'total'       => $siteEquipment->count(),
                    'working'     => $siteEquipment->whereIn('working_status', [EquipmentStatus::AssignedToSite, EquipmentStatus::InUse])->count(),
                    'maintenance' => $siteEquipment->where('working_status', EquipmentStatus::UnderMaintenance)->count(),
                    'available'   => $siteEquipment->where('working_status', EquipmentStatus::Available)->count(),
                    'in_transit'  => $siteEquipment->whereIn('working_status', [EquipmentStatus::InTransit, EquipmentStatus::Dispatched])->count(),
                ];
            })->values();

        $totalEquipment = $equipment->count();
        $totalSites     = $sites->count();

        return [
            'summary' => [
                'total_sites'     => $totalSites,
                'total_equipment' => $totalEquipment,
                'avg_per_site'    => $totalSites > 0 ? round($totalEquipment / $totalSites, 1) : 0,
            ],
            'rows'       => $siteRows,
            'sites'      => $sites,
            'categories' => \App\Models\EquipmentCategory::query()->orderBy('name')->get(),
        ];
    }

    public function exportData(array $filters, $user): array
    {
        $report = $this->build($filters, $user);

        return [
            'title'   => 'Site Distribution Report',
            'summary' => [
                'Total Sites'     => $report['summary']['total_sites'],
                'Total Equipment' => $report['summary']['total_equipment'],
                'Avg per Site'    => $report['summary']['avg_per_site'],
            ],
            'headings'  => ['Site', 'Equipment Count', 'Working', 'Maintenance', 'Available', 'In Transit'],
            'rows'      => $report['rows']->map(fn ($r) => [
                $r['site'],
                $r['total'],
                $r['working'],
                $r['maintenance'],
                $r['available'],
                $r['in_transit'],
            ])->values()->all(),
            'row_count' => $report['rows']->count(),
        ];
    }
}
