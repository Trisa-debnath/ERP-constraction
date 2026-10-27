<?php

namespace App\Modules\Equipment\Services\Reports;

use App\Enums\EquipmentMaintenanceStatus;
use App\Models\EquipmentMaintenanceRecord;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;

class EquipmentMaintenanceAnalysisService
{
    public function build(array $filters, $user): array
    {
        $query = EquipmentMaintenanceRecord::query()
            ->with(['equipment.category', 'site'])
            ->whereHas('equipment', function ($q) use ($user) {
                $q->whereIn('equipment.id', EquipmentRepository::accessibleQuery($user)->select('equipment.id'));
            })
            ->when(filled($filters['site_id'] ?? null), fn ($q) => $q->where('site_id', $filters['site_id']))
            ->when(filled($filters['equipment_id'] ?? null), fn ($q) => $q->where('equipment_id', $filters['equipment_id']))
            ->when(filled($filters['status'] ?? null), fn ($q) => $q->where('status', $filters['status']))
            ->when(filled($filters['date_from'] ?? null), fn ($q) => $q->whereDate('service_date', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn ($q) => $q->whereDate('service_date', '<=', $filters['date_to']));

        $records = $query->latest('service_date')->latest('id')->get();

        $statusBreakdown = collect(EquipmentMaintenanceStatus::options())->map(fn ($label, $value) => [
            'status'  => $label,
            'records' => $records->where('status', $value)->count(),
            'cost'    => number_format((float) $records->where('status', $value)->sum('maintenance_cost'), 2),
        ])->values();

        $siteBreakdown = $records
            ->groupBy(fn ($r) => $r->site?->site_name ?? 'Unassigned')
            ->map(fn ($group, $site) => [
                'site'      => $site,
                'records'   => $group->count(),
                'completed' => $group->where('status', EquipmentMaintenanceStatus::Completed)->count(),
                'cost'      => number_format((float) $group->sum('maintenance_cost'), 2),
            ])->values();

        $costBreakdown = $records
            ->groupBy(fn ($r) => $r->maintenance_type ?? 'Other')
            ->map(fn ($group, $type) => [
                'type'    => str($type)->replace('_', ' ')->title()->toString(),
                'records' => $group->count(),
                'cost'    => number_format((float) $group->sum('maintenance_cost'), 2),
            ])->values();

        return [
            'summary' => [
                'total'      => $records->count(),
                'scheduled'  => $records->where('status', EquipmentMaintenanceStatus::Scheduled)->count(),
                'in_progress' => $records->where('status', EquipmentMaintenanceStatus::InProgress)->count(),
                'completed'  => $records->where('status', EquipmentMaintenanceStatus::Completed)->count(),
                'cancelled'  => $records->where('status', EquipmentMaintenanceStatus::Cancelled)->count(),
                'total_cost' => round((float) $records->sum('maintenance_cost'), 2),
            ],
            'records'         => $records,
            'statusBreakdown' => $statusBreakdown,
            'siteBreakdown'   => $siteBreakdown,
            'costBreakdown'   => $costBreakdown,
            'sites'           => SiteRepository::accessibleQuery($user)->orderBy('site_name')->get(),
        ];
    }

    public function exportData(array $filters, $user): array
    {
        $report = $this->build($filters, $user);

        return [
            'title'   => 'Maintenance Report',
            'summary' => [
                'Total Records'   => $report['summary']['total'],
                'Scheduled'       => $report['summary']['scheduled'],
                'In Progress'     => $report['summary']['in_progress'],
                'Completed'       => $report['summary']['completed'],
                'Cancelled'       => $report['summary']['cancelled'],
                'Total Cost'      => number_format((float) $report['summary']['total_cost'], 2),
            ],
            'headings'  => ['Maintenance Number', 'Equipment', 'Site', 'Maintenance Type', 'Status', 'Start Date', 'End Date', 'Cost'],
            'rows'      => $report['records']->map(fn ($r) => [
                $r->maintenance_number,
                $r->equipment?->equipment_name ?? '—',
                $r->site?->site_name ?? 'Unassigned',
                str($r->maintenance_type ?? 'other')->replace('_', ' ')->title()->toString(),
                str($r->status?->value ?? $r->status)->replace('_', ' ')->title()->toString(),
                $r->service_date?->format('Y-m-d') ?? '—',
                $r->completed_at?->format('Y-m-d') ?? '—',
                number_format((float) $r->maintenance_cost, 2),
            ])->values()->all(),
            'row_count' => $report['records']->count(),
        ];
    }
}
