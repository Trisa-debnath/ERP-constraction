<?php

namespace App\Modules\Equipment\Services;

use App\Enums\EquipmentMeterType;
use App\Models\EquipmentMaintenancePlan;
use App\Models\EquipmentMaintenanceRecord;
use App\Models\EquipmentServiceReminder;
use App\Modules\Notifications\Services\ConstructionNotificationService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

class EquipmentMaintenanceReminderService
{
    public function syncForPlan(EquipmentMaintenancePlan $plan, ?EquipmentMaintenanceRecord $record = null): void
    {
        if (! $plan->is_active) {
            $this->resolveOpenReminders($plan);

            return;
        }

        $sources = [
            EquipmentMeterType::Mileage->value => [
                'due_date' => null,
                'due_mileage' => $plan->next_due_mileage,
                'due_hour_meter' => null,
            ],
            EquipmentMeterType::HourMeter->value => [
                'due_date' => null,
                'due_mileage' => null,
                'due_hour_meter' => $plan->next_due_hour_meter,
            ],
            EquipmentMeterType::Both->value => [
                'due_date' => $plan->next_due_date,
                'due_mileage' => $plan->next_due_mileage,
                'due_hour_meter' => $plan->next_due_hour_meter,
            ],
        ];

        if ($plan->trigger_type?->usesDate()) {
            $this->upsertReminder($plan, $record, EquipmentMeterType::Both, [
                'due_date' => $plan->next_due_date,
                'due_mileage' => $plan->trigger_type->usesMileage() ? $plan->next_due_mileage : null,
                'due_hour_meter' => $plan->trigger_type->usesHourMeter() ? $plan->next_due_hour_meter : null,
            ]);

            return;
        }

        if ($plan->trigger_type?->usesMileage() && ! $plan->trigger_type?->usesHourMeter()) {
            $this->upsertReminder($plan, $record, EquipmentMeterType::Mileage, $sources[EquipmentMeterType::Mileage->value]);

            return;
        }

        if ($plan->trigger_type?->usesHourMeter() && ! $plan->trigger_type?->usesMileage()) {
            $this->upsertReminder($plan, $record, EquipmentMeterType::HourMeter, $sources[EquipmentMeterType::HourMeter->value]);

            return;
        }

        if ($plan->trigger_type?->usesMileage() || $plan->trigger_type?->usesHourMeter()) {
            $this->upsertReminder($plan, $record, EquipmentMeterType::Both, $sources[EquipmentMeterType::Both->value]);
        }
    }

    public function processUpcomingAndOverdue(): array
    {
        $plans = EquipmentMaintenancePlan::query()
            ->with(['equipment', 'records' => fn ($query) => $query->latest('completed_at')])
            ->where('is_active', true)
            ->get();

        $createdOrUpdated = 0;
        $triggered = 0;

        foreach ($plans as $plan) {
            $latestRecord = $plan->records->first();
            $beforeCount = EquipmentServiceReminder::query()->count();
            $this->syncForPlan($plan, $latestRecord);
            $afterCount = EquipmentServiceReminder::query()->count();
            $createdOrUpdated += max($afterCount - $beforeCount, 0);

            $reminders = EquipmentServiceReminder::query()
                ->where('maintenance_plan_id', $plan->id)
                ->where('is_resolved', false)
                ->get();

            foreach ($reminders as $reminder) {
                if ($this->shouldTrigger($reminder, $plan)) {
                    $wasTriggered = $reminder->is_triggered;

                    if (! $reminder->is_triggered) {
                        $triggered++;
                    }

                    $reminder->update([
                        'is_triggered' => true,
                        'triggered_at' => $reminder->triggered_at ?? now(),
                        'metadata' => array_merge($reminder->metadata ?? [], [
                            'state' => $this->stateFor($reminder, $plan),
                        ]),
                    ]);

                    if (! $wasTriggered) {
                        app(ConstructionNotificationService::class)->notifyMaintenanceReminder($reminder->fresh(['equipment.assignedSite.project', 'plan']));
                    }
                }
            }
        }

        return [
            'plans_processed' => $plans->count(),
            'reminders_created_or_updated' => $createdOrUpdated,
            'reminders_triggered' => $triggered,
        ];
    }

    public function upcomingRemindersQuery(Collection|array|null $equipmentIds = null)
    {
        return EquipmentServiceReminder::query()
            ->with(['equipment.assignedSite.project', 'plan', 'record'])
            ->when($equipmentIds, fn ($query) => $query->whereIn('equipment_id', collect($equipmentIds)->all()))
            ->where('is_resolved', false)
            ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('due_date')
            ->orderBy('due_mileage')
            ->orderBy('due_hour_meter');
    }

    public function resolveOpenReminders(EquipmentMaintenancePlan $plan): void
    {
        EquipmentServiceReminder::query()
            ->where('maintenance_plan_id', $plan->id)
            ->where('is_resolved', false)
            ->update([
                'is_resolved' => true,
                'resolved_at' => now(),
            ]);
    }

    private function upsertReminder(
        EquipmentMaintenancePlan $plan,
        ?EquipmentMaintenanceRecord $record,
        EquipmentMeterType $reminderType,
        array $payload,
    ): void {
        if (! filled($payload['due_date'] ?? null) && ! filled($payload['due_mileage'] ?? null) && ! filled($payload['due_hour_meter'] ?? null)) {
            return;
        }

        $key = implode(':', [
            $plan->id,
            $reminderType->value,
            $payload['due_date'] ?? 'none',
            $payload['due_mileage'] ?? 'none',
            $payload['due_hour_meter'] ?? 'none',
        ]);

        EquipmentServiceReminder::query()->updateOrCreate(
            ['reminder_key' => $key],
            [
                'equipment_id' => $plan->equipment_id,
                'maintenance_plan_id' => $plan->id,
                'maintenance_record_id' => $record?->id,
                'reminder_type' => $reminderType->value,
                'due_date' => $payload['due_date'] ?? null,
                'due_mileage' => $payload['due_mileage'] ?? null,
                'due_hour_meter' => $payload['due_hour_meter'] ?? null,
                'is_resolved' => false,
                'resolved_at' => null,
                'metadata' => [
                    'plan_name' => $plan->plan_name,
                    'maintenance_type' => $plan->maintenance_type,
                ],
            ]
        );
    }

    private function shouldTrigger(EquipmentServiceReminder $reminder, EquipmentMaintenancePlan $plan): bool
    {
        return $this->stateFor($reminder, $plan) !== null;
    }

    private function stateFor(EquipmentServiceReminder $reminder, EquipmentMaintenancePlan $plan): ?string
    {
        $equipment = $plan->equipment;

        if ($reminder->due_date) {
            $dueDate = Carbon::parse($reminder->due_date);
            $leadDate = $dueDate->copy()->subDays((int) $plan->lead_days);

            if (now()->greaterThan($dueDate->endOfDay())) {
                return 'overdue';
            }

            if (now()->greaterThanOrEqualTo($leadDate->startOfDay())) {
                return 'upcoming';
            }
        }

        if ($reminder->due_mileage !== null && $equipment && $equipment->current_mileage !== null) {
            if ((float) $equipment->current_mileage >= (float) $reminder->due_mileage) {
                return 'overdue';
            }

            if ((float) $equipment->current_mileage >= ((float) $reminder->due_mileage - (float) $plan->lead_mileage)) {
                return 'upcoming';
            }
        }

        if ($reminder->due_hour_meter !== null && $equipment && $equipment->current_hour_meter !== null) {
            if ((float) $equipment->current_hour_meter >= (float) $reminder->due_hour_meter) {
                return 'overdue';
            }

            if ((float) $equipment->current_hour_meter >= ((float) $reminder->due_hour_meter - (float) $plan->lead_hours)) {
                return 'upcoming';
            }
        }

        return null;
    }
}
