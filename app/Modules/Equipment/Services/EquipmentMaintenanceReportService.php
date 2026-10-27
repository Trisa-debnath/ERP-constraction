<?php

namespace App\Modules\Equipment\Services;

use App\Enums\EquipmentMaintenanceStatus;
use App\Models\EquipmentMaintenanceRecord;
use App\Models\EquipmentMovement;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;

class EquipmentMaintenanceReportService
{
    public function build(array $filters, $user): array
    {
        $query = EquipmentMaintenanceRecord::query()
            ->with(['equipment.category', 'site.project', 'supplier'])
            ->whereHas('equipment', function ($equipmentQuery) use ($user) {
                $equipmentQuery->whereIn('equipment.id', EquipmentRepository::accessibleQuery($user)->select('equipment.id'));
            })
            ->when(filled($filters['site_id'] ?? null), fn ($builder) => $builder->where('site_id', $filters['site_id']))
            ->when(filled($filters['equipment_id'] ?? null), fn ($builder) => $builder->where('equipment_id', $filters['equipment_id']))
            ->when(filled($filters['status'] ?? null), fn ($builder) => $builder->where('status', $filters['status']))
            ->when(filled($filters['date_from'] ?? null), fn ($builder) => $builder->whereDate('service_date', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn ($builder) => $builder->whereDate('service_date', '<=', $filters['date_to']));

        $records = $query->latest('service_date')->latest('id')->get();
        $equipmentIds = EquipmentRepository::accessibleQuery($user)->pluck('equipment.id')->all();
        $movements = EquipmentMovement::query()
            ->with(['equipment', 'sourceSite', 'destinationSite'])
            ->whereIn('equipment_id', $equipmentIds ?: [0])
            ->when(filled($filters['site_id'] ?? null), function ($builder) use ($filters) {
                $builder->where(function ($query) use ($filters) {
                    $query->where('source_site_id', $filters['site_id'])
                        ->orWhere('destination_site_id', $filters['site_id']);
                });
            })
            ->when(filled($filters['date_from'] ?? null), fn ($builder) => $builder->whereDate('movement_date', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn ($builder) => $builder->whereDate('movement_date', '<=', $filters['date_to']))
            ->latest('movement_date')
            ->get();

        return [
            'summary' => [
                'records' => $records->count(),
                'completed' => $records->where('status', EquipmentMaintenanceStatus::Completed)->count(),
                'pending' => $records->where('status', EquipmentMaintenanceStatus::Pending)->count(),
                'in_progress' => $records->where('status', EquipmentMaintenanceStatus::InProgress)->count(),
                'total_cost' => round((float) $records->sum('maintenance_cost'), 2),
                'movements' => $movements->count(),
                'movements_in_transit' => $movements->filter(fn ($movement) => in_array($movement->status?->value ?? $movement->status, ['approved', 'received'], true))->count(),
            ],
            'records' => $records,
            'movements' => $movements,
            'siteBreakdown' => $records->groupBy(fn ($record) => $record->site?->site_name ?? 'Unassigned')->map(fn ($group, $site) => [
                'site' => $site,
                'records' => $group->count(),
                'completed' => $group->where('status', EquipmentMaintenanceStatus::Completed)->count(),
                'cost' => number_format((float) $group->sum('maintenance_cost'), 2),
            ])->values(),
            'statusBreakdown' => collect(EquipmentMaintenanceStatus::options())->map(fn ($label, $value) => [
                'status' => $label,
                'records' => $records->where('status', $value)->count(),
                'cost' => number_format((float) $records->where('status', $value)->sum('maintenance_cost'), 2),
            ])->values(),
            'movementBreakdown' => $movements->groupBy(fn ($movement) => $movement->status?->value ?? $movement->status)->map(fn ($group, $status) => [
                'status' => str($status)->replace('_', ' ')->title()->toString(),
                'records' => $group->count(),
            ])->values(),
            'sites' => SiteRepository::accessibleQuery($user)->orderBy('site_name')->get(),
        ];
    }

    public function exportData(array $filters, $user): array
    {
        $report = $this->build($filters, $user);

        return [
            'title' => 'Equipment Report',
            'summary' => [
                'Maintenance Records' => $report['summary']['records'],
                'Movement Records' => $report['summary']['movements'],
                'Total Cost' => number_format((float) $report['summary']['total_cost'], 2),
            ],
            'headings' => ['Section', 'Reference', 'Equipment', 'Site / Route', 'Status', 'Date', 'Cost'],
            'rows' => collect($report['records'])->map(fn ($record) => [
                'Maintenance',
                $record->maintenance_number,
                $record->equipment?->equipment_name ?? '—',
                $record->site?->site_name ?? 'Unassigned',
                str($record->status?->value ?? $record->status)->replace('_', ' ')->title()->toString(),
                $record->service_date?->format('Y-m-d') ?? '—',
                number_format((float) $record->maintenance_cost, 2),
            ])->merge(
                collect($report['movements'])->map(fn ($movement) => [
                    'Movement',
                    $movement->movement_number,
                    $movement->equipment?->equipment_name ?? '—',
                    trim(($movement->sourceSite?->site_name ?? '—').' -> '.($movement->destinationSite?->site_name ?? '—')),
                    str($movement->status?->value ?? $movement->status)->replace('_', ' ')->title()->toString(),
                    $movement->movement_date?->format('Y-m-d') ?? '—',
                    '—',
                ])
            )->values()->all(),
            'row_count' => $report['records']->count() + $report['movements']->count(),
        ];
    }
}
