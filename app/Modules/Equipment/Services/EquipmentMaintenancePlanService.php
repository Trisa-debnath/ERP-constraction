<?php

namespace App\Modules\Equipment\Services;

use App\Enums\EquipmentMaintenanceTriggerType;
use App\Models\Equipment;
use App\Models\EquipmentMaintenancePlan;
use Illuminate\Support\Carbon;

class EquipmentMaintenancePlanService
{
    public function create(Equipment $equipment, array $data, int $actorId): EquipmentMaintenancePlan
    {
        return EquipmentMaintenancePlan::query()->create($this->payload($equipment, $data, $actorId));
    }

    public function update(EquipmentMaintenancePlan $plan, array $data, int $actorId): EquipmentMaintenancePlan
    {
        $plan->update($this->payload($plan->equipment, $data, $actorId, false, $plan));

        return $plan->fresh(['equipment', 'site', 'records', 'reminders']);
    }

    public function calculateDueSnapshot(
        EquipmentMaintenanceTriggerType $triggerType,
        mixed $serviceDate,
        mixed $currentMileage,
        mixed $currentHourMeter,
        ?int $intervalDays,
        mixed $intervalMileage,
        mixed $intervalHours,
    ): array {
        $parsedDate = filled($serviceDate) ? Carbon::parse($serviceDate) : null;
        $mileage = filled($currentMileage) ? round((float) $currentMileage, 2) : null;
        $hourMeter = filled($currentHourMeter) ? round((float) $currentHourMeter, 2) : null;

        return [
            'next_due_date' => $triggerType->usesDate() && $parsedDate && $intervalDays
                ? $parsedDate->copy()->addDays($intervalDays)->toDateString()
                : null,
            'next_due_mileage' => $triggerType->usesMileage() && $mileage !== null && filled($intervalMileage)
                ? round($mileage + (float) $intervalMileage, 2)
                : null,
            'next_due_hour_meter' => $triggerType->usesHourMeter() && $hourMeter !== null && filled($intervalHours)
                ? round($hourMeter + (float) $intervalHours, 2)
                : null,
        ];
    }

    private function payload(Equipment $equipment, array $data, int $actorId, bool $creating = true, ?EquipmentMaintenancePlan $plan = null): array
    {
        $triggerType = $data['trigger_type'] instanceof EquipmentMaintenanceTriggerType
            ? $data['trigger_type']
            : EquipmentMaintenanceTriggerType::from($data['trigger_type']);

        $dueSnapshot = $this->calculateDueSnapshot(
            $triggerType,
            $data['last_service_date'] ?? now()->toDateString(),
            $data['last_service_mileage'] ?? $equipment->current_mileage,
            $data['last_service_hour_meter'] ?? $equipment->current_hour_meter,
            $data['interval_days'] ?? null,
            $data['interval_mileage'] ?? null,
            $data['interval_hours'] ?? null,
        );

        return [
            'equipment_id' => $equipment->id,
            'site_id' => $data['site_id'] ?? $equipment->assigned_site_id,
            'plan_name' => $data['plan_name'],
            'maintenance_type' => $data['maintenance_type'],
            'trigger_type' => $triggerType->value,
            'interval_days' => $data['interval_days'] ?? null,
            'interval_mileage' => $data['interval_mileage'] ?? null,
            'interval_hours' => $data['interval_hours'] ?? null,
            'lead_days' => $data['lead_days'] ?? 7,
            'lead_mileage' => $data['lead_mileage'] ?? 100,
            'lead_hours' => $data['lead_hours'] ?? 10,
            'last_service_date' => $data['last_service_date'] ?? now()->toDateString(),
            'last_service_mileage' => $data['last_service_mileage'] ?? $equipment->current_mileage,
            'last_service_hour_meter' => $data['last_service_hour_meter'] ?? $equipment->current_hour_meter,
            'next_due_date' => $dueSnapshot['next_due_date'],
            'next_due_mileage' => $dueSnapshot['next_due_mileage'],
            'next_due_hour_meter' => $dueSnapshot['next_due_hour_meter'],
            'description' => $data['description'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? true),
            'created_by' => $creating ? $actorId : $plan?->created_by,
            'updated_by' => $creating ? null : $actorId,
        ];
    }
}
