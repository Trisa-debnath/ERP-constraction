<?php

namespace App\Modules\Equipment\Services\Reports;

use App\Repositories\EquipmentRepository;
use App\Repositories\SiteRepository;

class EquipmentLocationReportService
{
    public function build(array $filters, $user): array
    {
        $query = EquipmentRepository::accessibleQuery($user)
            ->with(['category', 'assignedSite', 'assignments' => fn ($q) => $q->latest('assigned_from')->limit(1)])
            ->when(filled($filters['site_id'] ?? null), fn ($q) => $q->where('assigned_site_id', $filters['site_id']))
            ->when(filled($filters['equipment_id'] ?? null), fn ($q) => $q->where('equipment.id', $filters['equipment_id']))
            ->when(filled($filters['status'] ?? null), fn ($q) => $q->where('working_status', $filters['status']));

        $equipment = $query->latest('equipment.updated_at')->get();

        return [
            'summary' => [
                'total'      => $equipment->count(),
                'assigned'   => $equipment->whereNotNull('assigned_site_id')->count(),
                'unassigned' => $equipment->whereNull('assigned_site_id')->count(),
            ],
            'equipment' => $equipment,
            'sites'     => SiteRepository::accessibleQuery($user)->orderBy('site_name')->get(),
        ];
    }

    public function exportData(array $filters, $user): array
    {
        $report = $this->build($filters, $user);

        return [
            'title'   => 'Current Location Report',
            'summary' => [
                'Total Equipment' => $report['summary']['total'],
                'Assigned'        => $report['summary']['assigned'],
                'Unassigned'      => $report['summary']['unassigned'],
            ],
            'headings'  => ['Equipment Code', 'Equipment Name', 'Current Site', 'Assigned Since', 'Status'],
            'rows'      => $report['equipment']->map(fn ($e) => [
                $e->equipment_code ?? '—',
                $e->equipment_name,
                $e->assignedSite?->site_name ?? 'Unassigned',
                $e->assignments->first()?->assigned_from?->format('Y-m-d') ?? '—',
                str($e->working_status?->value ?? $e->working_status)->replace('_', ' ')->title()->toString(),
            ])->values()->all(),
            'row_count' => $report['equipment']->count(),
        ];
    }
}
