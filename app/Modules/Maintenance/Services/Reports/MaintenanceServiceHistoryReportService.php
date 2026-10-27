<?php

namespace App\Modules\Maintenance\Services\Reports;

use App\Models\EquipmentMaintenanceRecord;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;

class MaintenanceServiceHistoryReportService
{
    public function build(array $filters, $user): array
    {
        $records = EquipmentMaintenanceRecord::query()
            ->with(['equipment.category', 'site', 'approver'])
            ->whereHas('equipment', fn ($q) => $q->whereIn('equipment.id', EquipmentRepository::accessibleQuery($user)->select('equipment.id')))
            ->when(filled($filters['site_id'] ?? null), fn ($q) => $q->where('site_id', $filters['site_id']))
            ->when(filled($filters['equipment_id'] ?? null), fn ($q) => $q->where('equipment_id', $filters['equipment_id']))
            ->when(filled($filters['status'] ?? null), fn ($q) => $q->where('status', $filters['status']))
            ->when(filled($filters['date_from'] ?? null), fn ($q) => $q->whereDate('service_date', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn ($q) => $q->whereDate('service_date', '<=', $filters['date_to']))
            ->latest('service_date')->latest('id')
            ->get();

        return [
            'summary' => [
                'total'    => $records->count(),
                'total_cost' => round($records->sum('maintenance_cost'), 2),
            ],
            'records' => $records,
            'sites'   => SiteRepository::accessibleQuery($user)->orderBy('site_name')->get(),
        ];
    }

    public function exportData(array $filters, $user): array
    {
        $report = $this->build($filters, $user);

        return [
            'title'   => 'Service History Report',
            'summary' => [
                'Total Services' => $report['summary']['total'],
                'Total Cost'     => number_format($report['summary']['total_cost'], 2),
            ],
            'headings'  => ['Maintenance No.', 'Equipment', 'Site', 'Service Date', 'Service Type', 'Technician / Vendor', 'Cost', 'Status', 'Remarks'],
            'rows'      => $report['records']->map(fn ($r) => [
                $r->maintenance_number,
                $r->equipment?->equipment_name ?? '—',
                $r->site?->site_name ?? 'Unassigned',
                $r->service_date?->format('Y-m-d') ?? '—',
                str($r->maintenance_type ?? 'other')->replace('_', ' ')->title()->toString(),
                $r->technician_vendor_name ?? '—',
                number_format((float) $r->maintenance_cost, 2),
                str($r->status?->value ?? $r->status)->replace('_', ' ')->title()->toString(),
                $r->remarks ?? '—',
            ])->values()->all(),
            'row_count' => $report['records']->count(),
        ];
    }
}
