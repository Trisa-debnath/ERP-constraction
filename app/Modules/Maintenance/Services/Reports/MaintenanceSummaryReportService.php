<?php

namespace App\Modules\Maintenance\Services\Reports;

use App\Enums\EquipmentMaintenanceStatus;
use App\Models\EquipmentMaintenanceRecord;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;

class MaintenanceSummaryReportService
{
    public function build(array $filters, $user): array
    {
        $query = EquipmentMaintenanceRecord::query()
            ->with(['equipment.category', 'site'])
            ->whereHas('equipment', fn ($q) => $q->whereIn('equipment.id', EquipmentRepository::accessibleQuery($user)->select('equipment.id')))
            ->when(filled($filters['site_id'] ?? null), fn ($q) => $q->where('site_id', $filters['site_id']))
            ->when(filled($filters['equipment_id'] ?? null), fn ($q) => $q->where('equipment_id', $filters['equipment_id']))
            ->when(filled($filters['status'] ?? null), fn ($q) => $q->where('status', $filters['status']))
            ->when(filled($filters['date_from'] ?? null), fn ($q) => $q->whereDate('service_date', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn ($q) => $q->whereDate('service_date', '<=', $filters['date_to']));

        $records = $query->latest('service_date')->latest('id')->get();

        $statusBreakdown = collect(EquipmentMaintenanceStatus::options())->map(fn ($label, $value) => [
            'status'  => $label,
            'records' => $records->where('status', $value)->count(),
        ])->values();

        $siteBreakdown = $records
            ->groupBy(fn ($r) => $r->site?->site_name ?? 'Unassigned')
            ->map(fn ($group, $site) => [
                'site'      => $site,
                'total'     => $group->count(),
                'completed' => $group->where('status', EquipmentMaintenanceStatus::Completed)->count(),
                'pending'   => $group->whereIn('status', [EquipmentMaintenanceStatus::Pending, EquipmentMaintenanceStatus::Scheduled])->count(),
            ])->values();

        $overdue = $records->filter(fn ($r) => $r->status !== EquipmentMaintenanceStatus::Completed
            && $r->status !== EquipmentMaintenanceStatus::Cancelled
            && $r->service_date
            && $r->service_date->isPast()
        )->count();

        return [
            'summary' => [
                'total'       => $records->count(),
                'pending'     => $records->where('status', EquipmentMaintenanceStatus::Pending)->count(),
                'in_progress' => $records->where('status', EquipmentMaintenanceStatus::InProgress)->count(),
                'completed'   => $records->where('status', EquipmentMaintenanceStatus::Completed)->count(),
                'overdue'     => $overdue,
            ],
            'records'         => $records,
            'statusBreakdown' => $statusBreakdown,
            'siteBreakdown'   => $siteBreakdown,
            'sites'           => SiteRepository::accessibleQuery($user)->orderBy('site_name')->get(),
        ];
    }

    public function exportData(array $filters, $user): array
    {
        $report = $this->build($filters, $user);

        return [
            'title'   => 'Maintenance Summary Report',
            'summary' => [
                'Total'       => $report['summary']['total'],
                'Pending'     => $report['summary']['pending'],
                'In Progress' => $report['summary']['in_progress'],
                'Completed'   => $report['summary']['completed'],
                'Overdue'     => $report['summary']['overdue'],
            ],
            'headings'  => ['Maintenance No.', 'Equipment', 'Site', 'Type', 'Service Date', 'Status'],
            'rows'      => $report['records']->map(fn ($r) => [
                $r->maintenance_number,
                $r->equipment?->equipment_name ?? '—',
                $r->site?->site_name ?? 'Unassigned',
                str($r->maintenance_type ?? 'other')->replace('_', ' ')->title()->toString(),
                $r->service_date?->format('Y-m-d') ?? '—',
                str($r->status?->value ?? $r->status)->replace('_', ' ')->title()->toString(),
            ])->values()->all(),
            'row_count' => $report['records']->count(),
        ];
    }
}
