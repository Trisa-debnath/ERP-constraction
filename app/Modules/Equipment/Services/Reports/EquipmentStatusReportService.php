<?php

namespace App\Modules\Equipment\Services\Reports;

use App\Enums\EquipmentStatus;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;

class EquipmentStatusReportService
{
    public function build(array $filters, $user): array
    {
        $query = EquipmentRepository::accessibleQuery($user)
            ->with(['category', 'assignedSite'])
            ->when(filled($filters['site_id'] ?? null), fn ($q) => $q->where('assigned_site_id', $filters['site_id']))
            ->when(filled($filters['equipment_id'] ?? null), fn ($q) => $q->where('equipment.id', $filters['equipment_id']))
            ->when(filled($filters['status'] ?? null), fn ($q) => $q->where('working_status', $filters['status']))
            ->when(filled($filters['date_from'] ?? null), fn ($q) => $q->whereDate('equipment.updated_at', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn ($q) => $q->whereDate('equipment.updated_at', '<=', $filters['date_to']));

        $equipment = $query->latest('equipment.updated_at')->get();

        return [
            'summary' => [
                'total'             => $equipment->count(),
                'working'           => $equipment->whereIn('working_status', [EquipmentStatus::AssignedToSite, EquipmentStatus::InUse])->count(),
                'available'         => $equipment->where('working_status', EquipmentStatus::Available)->count(),
                'under_maintenance' => $equipment->where('working_status', EquipmentStatus::UnderMaintenance)->count(),
                'in_transit'        => $equipment->whereIn('working_status', [EquipmentStatus::InTransit, EquipmentStatus::Dispatched])->count(),
                'retired'           => $equipment->where('working_status', EquipmentStatus::OutOfService)->count(),
            ],
            'equipment' => $equipment,
            'sites'     => SiteRepository::accessibleQuery($user)->orderBy('site_name')->get(),
        ];
    }

    public function exportData(array $filters, $user): array
    {
        $report = $this->build($filters, $user);

        return [
            'title'   => 'Equipment Status Report',
            'summary' => [
                'Total Equipment'    => $report['summary']['total'],
                'Working'            => $report['summary']['working'],
                'Available'          => $report['summary']['available'],
                'Under Maintenance'  => $report['summary']['under_maintenance'],
                'In Transit'         => $report['summary']['in_transit'],
                'Retired'            => $report['summary']['retired'],
            ],
            'headings'  => ['Equipment Code', 'Equipment Name', 'Category', 'Current Site', 'Status', 'Last Activity'],
            'rows'      => $report['equipment']->map(fn ($e) => [
                $e->equipment_code ?? '—',
                $e->equipment_name,
                $e->category?->category_name ?? '—',
                $e->assignedSite?->site_name ?? 'Unassigned',
                EquipmentStatus::options()[$e->working_status?->value ?? $e->working_status] ?? str($e->working_status?->value ?? $e->working_status)->replace('_', ' ')->title()->toString(),
                $e->updated_at?->format('Y-m-d') ?? '—',
            ])->values()->all(),
            'row_count' => $report['equipment']->count(),
        ];
    }
}
