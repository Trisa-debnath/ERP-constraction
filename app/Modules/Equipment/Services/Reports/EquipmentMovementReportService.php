<?php

namespace App\Modules\Equipment\Services\Reports;

use App\Enums\EquipmentMovementStatus;
use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;

class EquipmentMovementReportService
{
    public function build(array $filters, $user): array
    {
        $query = EquipmentRepository::accessibleMovementQuery($user)
            ->with(['equipment.category', 'sourceSite', 'destinationSite'])
            ->when(filled($filters['date_from'] ?? null), fn ($q) => $q->whereDate('movement_date', '>=', $filters['date_from']))
            ->when(filled($filters['date_to'] ?? null), fn ($q) => $q->whereDate('movement_date', '<=', $filters['date_to']))
            ->when(filled($filters['equipment_id'] ?? null), fn ($q) => $q->where('equipment_id', $filters['equipment_id']))
            ->when(filled($filters['status'] ?? null), fn ($q) => $q->where('status', $filters['status']))
            ->when(filled($filters['site_id'] ?? null), function ($q) use ($filters) {
                $q->where(function ($inner) use ($filters) {
                    $inner->where('source_site_id', $filters['site_id'])
                        ->orWhere('destination_site_id', $filters['site_id']);
                });
            });

        $movements = $query->latest('movement_date')->latest('id')->get();

        $statusBreakdown = collect(EquipmentMovementStatus::options())->map(fn ($label, $value) => [
            'status'  => $label,
            'count'   => $movements->where('status', $value)->count(),
        ])->values();

        $routeBreakdown = $movements
            ->groupBy(fn ($m) => ($m->sourceSite?->site_name ?? 'Unknown').' → '.($m->destinationSite?->site_name ?? 'Unknown'))
            ->map(fn ($group, $route) => [
                'route'     => $route,
                'movements' => $group->count(),
                'completed' => $group->where('status', EquipmentMovementStatus::Completed)->count(),
            ])->values();

        return [
            'summary' => [
                'total'      => $movements->count(),
                'completed'  => $movements->where('status', EquipmentMovementStatus::Completed)->count(),
                'in_transit' => $movements->whereIn('status', [EquipmentMovementStatus::InTransit, EquipmentMovementStatus::Dispatched])->count(),
                'cancelled'  => $movements->where('status', EquipmentMovementStatus::Cancelled)->count(),
            ],
            'movements'       => $movements,
            'statusBreakdown' => $statusBreakdown,
            'routeBreakdown'  => $routeBreakdown,
            'sites'           => SiteRepository::accessibleQuery($user)->orderBy('site_name')->get(),
        ];
    }

    public function exportData(array $filters, $user): array
    {
        $report = $this->build($filters, $user);

        return [
            'title'   => 'Movement Report',
            'summary' => [
                'Total Movements'     => $report['summary']['total'],
                'Completed'           => $report['summary']['completed'],
                'In Transit'          => $report['summary']['in_transit'],
                'Cancelled'           => $report['summary']['cancelled'],
            ],
            'headings'  => ['Movement Number', 'Equipment', 'Source Site', 'Destination Site', 'Dispatch Date', 'Arrival Date', 'Status'],
            'rows'      => $report['movements']->map(fn ($m) => [
                $m->movement_number,
                $m->equipment?->equipment_name ?? '—',
                $m->sourceSite?->site_name ?? '—',
                $m->destinationSite?->site_name ?? '—',
                $m->movement_date?->format('Y-m-d') ?? '—',
                $m->received_at?->format('Y-m-d') ?? '—',
                str($m->status?->value ?? $m->status)->replace('_', ' ')->title()->toString(),
            ])->values()->all(),
            'row_count' => $report['movements']->count(),
        ];
    }
}
