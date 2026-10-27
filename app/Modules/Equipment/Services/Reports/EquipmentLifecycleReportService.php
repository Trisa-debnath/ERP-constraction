<?php

namespace App\Modules\Equipment\Services\Reports;

use App\Models\Equipment;
use App\Repositories\EquipmentRepository;

class EquipmentLifecycleReportService
{
    public function build(array $filters, $user): array
    {
        $equipment = null;
        $timeline  = collect();

        if (filled($filters['equipment_id'] ?? null)) {
            $equipment = EquipmentRepository::accessibleQuery($user)
                ->with([
                    'category',
                    'assignedSite',
                    'assignments.site',
                    'movements.sourceSite',
                    'movements.destinationSite',
                    'maintenanceRecords.site',
                    'statusHistories.site',
                    'statusHistories.changedBy',
                ])
                ->findOrFail($filters['equipment_id']);

            $dateFrom = filled($filters['date_from'] ?? null) ? $filters['date_from'] : null;
            $dateTo   = filled($filters['date_to'] ?? null)   ? $filters['date_to']   : null;

            // Registration entry
            $timeline->push([
                'date'       => $equipment->created_at,
                'type'       => 'Registration',
                'description' => 'Equipment registered in the system',
                'site'       => $equipment->assignedSite?->site_name ?? '—',
                'reference'  => $equipment->equipment_code ?? '—',
            ]);

            // Site assignments
            foreach ($equipment->assignments as $assignment) {
                if ($this->inRange($assignment->assigned_from, $dateFrom, $dateTo)) {
                    $timeline->push([
                        'date'       => $assignment->assigned_from,
                        'type'       => 'Site Assignment',
                        'description' => 'Assigned to site',
                        'site'       => $assignment->site?->site_name ?? '—',
                        'reference'  => '—',
                    ]);
                }
                if ($assignment->assigned_to && $this->inRange($assignment->assigned_to, $dateFrom, $dateTo)) {
                    $timeline->push([
                        'date'       => $assignment->assigned_to,
                        'type'       => 'Site Release',
                        'description' => 'Released from site',
                        'site'       => $assignment->site?->site_name ?? '—',
                        'reference'  => '—',
                    ]);
                }
            }

            // Movements (dispatch and arrival)
            foreach ($equipment->movements as $movement) {
                if ($this->inRange($movement->movement_date, $dateFrom, $dateTo)) {
                    $label = match ($movement->movement_type?->value ?? $movement->movement_type) {
                        'dispatch'         => 'Dispatch',
                        'initial_arrival'  => 'Arrival',
                        'return'           => 'Return',
                        'maintenance_move' => 'Maintenance Move',
                        default            => 'Transfer',
                    };
                    $timeline->push([
                        'date'       => $movement->movement_date,
                        'type'       => $label,
                        'description' => ($movement->sourceSite?->site_name ?? '—').' → '.($movement->destinationSite?->site_name ?? '—'),
                        'site'       => $movement->destinationSite?->site_name ?? '—',
                        'reference'  => $movement->movement_number,
                    ]);
                }
                if ($movement->received_at && $this->inRange($movement->received_at->toDateString(), $dateFrom, $dateTo)) {
                    $timeline->push([
                        'date'       => $movement->received_at,
                        'type'       => 'Receipt',
                        'description' => 'Received at '.$movement->destinationSite?->site_name,
                        'site'       => $movement->destinationSite?->site_name ?? '—',
                        'reference'  => $movement->movement_number,
                    ]);
                }
            }

            // Maintenance records
            foreach ($equipment->maintenanceRecords as $record) {
                if ($this->inRange($record->service_date?->toDateString(), $dateFrom, $dateTo)) {
                    $timeline->push([
                        'date'       => $record->service_date,
                        'type'       => 'Maintenance',
                        'description' => str($record->maintenance_type ?? 'maintenance')->replace('_', ' ')->title().' — '.str($record->status?->value ?? $record->status)->replace('_', ' ')->title(),
                        'site'       => $record->site?->site_name ?? '—',
                        'reference'  => $record->maintenance_number,
                    ]);
                }
            }

            // Status changes
            foreach ($equipment->statusHistories as $history) {
                if ($this->inRange($history->changed_at?->toDateString(), $dateFrom, $dateTo)) {
                    $timeline->push([
                        'date'       => $history->changed_at,
                        'type'       => 'Status Change',
                        'description' => str($history->from_status?->value ?? '—')->replace('_', ' ')->title().' → '.str($history->to_status?->value ?? '—')->replace('_', ' ')->title(),
                        'site'       => $history->site?->site_name ?? '—',
                        'reference'  => '—',
                    ]);
                }
            }

            $timeline = $timeline->sortByDesc('date')->values();
        }

        return [
            'equipment'      => $equipment,
            'timeline'       => $timeline,
            'equipmentOptions' => EquipmentRepository::accessibleQuery($user)->orderBy('equipment_name')->pluck('equipment_name', 'equipment.id')->all(),
        ];
    }

    public function exportData(array $filters, $user): array
    {
        $report = $this->build($filters, $user);
        $e      = $report['equipment'];

        return [
            'title'   => 'Equipment Lifecycle Report'.($e ? ': '.$e->equipment_name : ''),
            'summary' => $e ? [
                'Equipment Code' => $e->equipment_code ?? '—',
                'Category'       => $e->category?->category_name ?? '—',
                'Current Site'   => $e->assignedSite?->site_name ?? 'Unassigned',
                'Status'         => str($e->working_status?->value ?? '—')->replace('_', ' ')->title()->toString(),
            ] : [],
            'headings'  => ['Date', 'Activity Type', 'Description', 'Site', 'Reference'],
            'rows'      => $report['timeline']->map(fn ($entry) => [
                isset($entry['date']) ? (is_string($entry['date']) ? $entry['date'] : $entry['date']?->format('Y-m-d H:i')) : '—',
                $entry['type'],
                $entry['description'],
                $entry['site'],
                $entry['reference'],
            ])->values()->all(),
            'row_count' => $report['timeline']->count(),
        ];
    }

    private function inRange(mixed $date, ?string $from, ?string $to): bool
    {
        if ($date === null) {
            return false;
        }

        $dateStr = is_string($date) ? $date : $date->toDateString();

        if ($from && $dateStr < $from) {
            return false;
        }
        if ($to && $dateStr > $to) {
            return false;
        }

        return true;
    }
}
