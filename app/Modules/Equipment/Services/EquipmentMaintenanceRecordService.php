<?php

namespace App\Modules\Equipment\Services;

use App\Enums\ApprovalRequestStatus;
use App\Enums\EquipmentMaintenanceStatus;
use App\Enums\EquipmentStatus;
use App\Models\ApprovalWorkflow;
use App\Models\Equipment;
use App\Models\EquipmentMaintenanceCostItem;
use App\Models\EquipmentMaintenanceHistory;
use App\Models\EquipmentMaintenancePlan;
use App\Models\EquipmentMaintenanceRecord;
use App\Models\User;
use App\Modules\Approvals\Services\ApprovalRequestService;
use App\Modules\Common\Documents\DocumentNumberService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EquipmentMaintenanceRecordService
{
    public function __construct(
        private readonly ApprovalRequestService $approvalRequestService,
        private readonly DocumentNumberService $documentNumberService,
        private readonly EquipmentMaintenancePlanService $planService,
        private readonly EquipmentMaintenanceReminderService $reminderService,
        private readonly EquipmentService $equipmentService,
    ) {}

    public function createDraft(Equipment $equipment, array $data, User $actor): EquipmentMaintenanceRecord
    {
        return DB::transaction(function () use ($equipment, $data, $actor) {
            $equipment = Equipment::query()->lockForUpdate()->findOrFail($equipment->id);

            if ($equipment->working_status === EquipmentStatus::UnderMaintenance) {
                throw ValidationException::withMessages([
                    'equipment_id' => __('This equipment is already under maintenance. Complete the active maintenance record before creating another one.'),
                ]);
            }

            $plan = isset($data['maintenance_plan_id'])
                ? EquipmentMaintenancePlan::query()->where('equipment_id', $equipment->id)->findOrFail($data['maintenance_plan_id'])
                : null;

            $this->equipmentService->assertMeterRegressionNotAllowed(
                $equipment,
                $data['current_mileage'] ?? null,
                $data['current_hour_meter'] ?? null
            );

            $record = EquipmentMaintenanceRecord::query()->create([
                'maintenance_number' => $this->documentNumberService->next('equipment_maintenance', scope: (string) ($equipment->assigned_site_id ?: $equipment->id), prefix: 'EQS'),
                'maintenance_plan_id' => $plan?->id,
                'equipment_id' => $equipment->id,
                'site_id' => $data['site_id'] ?? $equipment->assigned_site_id,
                'maintenance_type' => $data['maintenance_type'],
                'service_date' => $data['service_date'],
                'next_service_date' => $data['next_service_date'] ?? null,
                'current_mileage' => $data['current_mileage'] ?? $equipment->current_mileage,
                'current_hour_meter' => $data['current_hour_meter'] ?? $equipment->current_hour_meter,
                'service_interval_days' => $data['service_interval_days'] ?? $plan?->interval_days,
                'service_interval_mileage' => $data['service_interval_mileage'] ?? $plan?->interval_mileage,
                'service_interval_hours' => $data['service_interval_hours'] ?? $plan?->interval_hours,
                'next_service_mileage' => $data['next_service_mileage'] ?? null,
                'next_service_hour_meter' => $data['next_service_hour_meter'] ?? null,
                'maintenance_description' => $data['maintenance_description'],
                'maintenance_cost' => 0,
                'technician_vendor_name' => $data['technician_vendor_name'] ?? null,
                'supplier_id' => $data['supplier_id'] ?? null,
                'status' => EquipmentMaintenanceStatus::Scheduled->value,
                'repair_status' => $data['repair_status'] ?? null,
                'remarks' => $data['remarks'] ?? null,
                'metadata' => array_filter([
                    'trigger_type' => $plan?->trigger_type?->value,
                ], fn ($value) => $value !== null),
                'created_by' => $actor->id,
            ]);

            $this->syncCostItems($record, $data['cost_items'] ?? []);
            $record->refresh();

            $record->update(['maintenance_cost' => $record->costItems()->sum('total_cost')]);

            $this->appendHistory($record, [
                'action_type' => 'created',
                'to_status' => EquipmentMaintenanceStatus::Scheduled->value,
                'notes' => $record->remarks,
                'metadata' => ['event' => 'maintenance_created'],
                'actor_id' => $actor->id,
                'happened_at' => now(),
            ]);

            return $this->freshRecord($record);
        });
    }

    public function updateDraft(EquipmentMaintenanceRecord $record, Equipment $equipment, array $data, User $actor): EquipmentMaintenanceRecord
    {
        return DB::transaction(function () use ($record, $equipment, $data, $actor) {
            $record = EquipmentMaintenanceRecord::query()->with('equipment', 'plan')->lockForUpdate()->findOrFail($record->id);
            $equipment = Equipment::query()->lockForUpdate()->findOrFail($equipment->id);
            $plan = isset($data['maintenance_plan_id'])
                ? EquipmentMaintenancePlan::query()->where('equipment_id', $equipment->id)->findOrFail($data['maintenance_plan_id'])
                : null;

            if (! in_array($record->status, [EquipmentMaintenanceStatus::Scheduled, EquipmentMaintenanceStatus::Pending], true)) {
                throw ValidationException::withMessages([
                    'status' => __('Only scheduled or pending maintenance records can be updated.'),
                ]);
            }

            $this->equipmentService->assertMeterRegressionNotAllowed(
                $equipment,
                $data['current_mileage'] ?? null,
                $data['current_hour_meter'] ?? null
            );

            $record->update([
                'maintenance_plan_id' => $plan?->id,
                'equipment_id' => $equipment->id,
                'site_id' => $data['site_id'] ?? $equipment->assigned_site_id,
                'maintenance_type' => $data['maintenance_type'],
                'service_date' => $data['service_date'],
                'next_service_date' => $data['next_service_date'] ?? null,
                'current_mileage' => $data['current_mileage'] ?? $equipment->current_mileage,
                'current_hour_meter' => $data['current_hour_meter'] ?? $equipment->current_hour_meter,
                'service_interval_days' => $data['service_interval_days'] ?? $plan?->interval_days,
                'service_interval_mileage' => $data['service_interval_mileage'] ?? $plan?->interval_mileage,
                'service_interval_hours' => $data['service_interval_hours'] ?? $plan?->interval_hours,
                'next_service_mileage' => $data['next_service_mileage'] ?? null,
                'next_service_hour_meter' => $data['next_service_hour_meter'] ?? null,
                'maintenance_description' => $data['maintenance_description'],
                'technician_vendor_name' => $data['technician_vendor_name'] ?? null,
                'supplier_id' => $data['supplier_id'] ?? null,
                'repair_status' => $data['repair_status'] ?? null,
                'remarks' => $data['remarks'] ?? null,
                'updated_by' => $actor->id,
                'metadata' => array_merge(
                    $record->metadata ?? [],
                    array_filter([
                        'trigger_type' => $plan?->trigger_type?->value,
                    ], fn ($value) => $value !== null)
                ),
            ]);

            $this->syncCostItems($record, $data['cost_items'] ?? []);
            $record->update(['maintenance_cost' => $record->costItems()->sum('total_cost')]);

            $this->appendHistory($record, [
                'action_type' => 'updated',
                'from_status' => $record->getOriginal('status'),
                'to_status' => $record->status->value,
                'notes' => $record->remarks,
                'actor_id' => $actor->id,
                'happened_at' => now(),
            ]);

            return $this->freshRecord($record);
        });
    }

    public function submitForApproval(EquipmentMaintenanceRecord $record, User $actor): EquipmentMaintenanceRecord
    {
        return DB::transaction(function () use ($record, $actor) {
            $record = EquipmentMaintenanceRecord::query()->with(['equipment', 'plan', 'approvalRequests.workflow'])->lockForUpdate()->findOrFail($record->id);

            if (! in_array($record->status, [EquipmentMaintenanceStatus::Scheduled, EquipmentMaintenanceStatus::Pending], true)) {
                throw ValidationException::withMessages([
                    'status' => __('Only scheduled maintenance records can be submitted for approval.'),
                ]);
            }

            $approvalRequest = $record->approvalRequests()->latest('id')->first();

            $workflow = $approvalRequest?->workflow ?? $this->workflowQuery()->first();

            if (! $workflow) {
                throw ValidationException::withMessages([
                    'workflow' => __('Configure an active maintenance approval workflow before submitting.'),
                ]);
            }

            if ($approvalRequest && in_array($approvalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)) {
                throw ValidationException::withMessages([
                    'approval' => __('This maintenance record is already pending approval.'),
                ]);
            }

            $payload = [
                'workflow_id' => $workflow->id,
                'approvable_type' => EquipmentMaintenanceRecord::class,
                'approvable_id' => $record->id,
                'site_id' => $record->site_id,
                'title' => sprintf('Maintenance %s for %s', $record->maintenance_number, $record->equipment?->equipment_name ?? 'equipment'),
                'summary' => $record->maintenance_description,
                'payload' => [
                    'maintenance_number' => $record->maintenance_number,
                    'maintenance_type' => $record->maintenance_type,
                ],
            ];

            if (! $approvalRequest || in_array($approvalRequest->status, [ApprovalRequestStatus::Cancelled, ApprovalRequestStatus::Rejected], true)) {
                $approvalRequest = $this->approvalRequestService->create($payload, $actor->id);
            } else {
                $approvalRequest = $this->approvalRequestService->updateDraft($approvalRequest, $payload);
            }

            $approvalRequest = $this->approvalRequestService->submit($approvalRequest, $actor);
            app(EquipmentMaintenanceApprovalService::class)->syncFromApprovalRequest($approvalRequest, (int) $actor->id);

            return $this->freshRecord($record);
        });
    }

    public function start(EquipmentMaintenanceRecord $record, array $data, User $actor): EquipmentMaintenanceRecord
    {
        return DB::transaction(function () use ($record, $data, $actor) {
            $record = EquipmentMaintenanceRecord::query()->with(['equipment', 'plan'])->lockForUpdate()->findOrFail($record->id);
            $equipment = Equipment::query()->lockForUpdate()->findOrFail($record->equipment_id);

            if ($record->status !== EquipmentMaintenanceStatus::Pending || ! $record->approved_at) {
                throw ValidationException::withMessages([
                    'status' => __('Only approved pending maintenance can be started.'),
                ]);
            }

            $startedAt = $data['started_at'] ?? now();
            $this->equipmentService->assertMeterRegressionNotAllowed(
                $equipment,
                $data['current_mileage'] ?? $record->current_mileage,
                $data['current_hour_meter'] ?? $record->current_hour_meter
            );

            $record->update([
                'status' => EquipmentMaintenanceStatus::InProgress->value,
                'started_at' => $startedAt,
                'current_mileage' => $data['current_mileage'] ?? $record->current_mileage ?? $equipment->current_mileage,
                'current_hour_meter' => $data['current_hour_meter'] ?? $record->current_hour_meter ?? $equipment->current_hour_meter,
                'remarks' => $data['remarks'] ?? $record->remarks,
                'updated_by' => $actor->id,
                'metadata' => array_merge($record->metadata ?? [], [
                    'pre_maintenance_status' => $equipment->working_status?->value ?? $equipment->working_status,
                    'pre_maintenance_condition' => $equipment->condition_status?->value ?? $equipment->condition_status,
                    'pre_maintenance_site_id' => $equipment->assigned_site_id,
                ]),
            ]);

            $equipment->update([
                'working_status' => EquipmentStatus::UnderMaintenance->value,
                'current_mileage' => $record->current_mileage ?? $equipment->current_mileage,
                'current_hour_meter' => $record->current_hour_meter ?? $equipment->current_hour_meter,
                'updated_by' => $actor->id,
            ]);

            $this->equipmentService->recordHistoryEvent($equipment, [
                'action_type' => 'maintenance_started',
                'site_id' => $record->site_id ?? $equipment->assigned_site_id,
                'from_status' => data_get($record->metadata, 'pre_maintenance_status'),
                'to_status' => EquipmentStatus::UnderMaintenance->value,
                'from_condition' => data_get($record->metadata, 'pre_maintenance_condition'),
                'to_condition' => $equipment->condition_status,
                'location_snapshot' => $equipment->current_location,
                'mileage_snapshot' => $record->current_mileage ?? $equipment->current_mileage,
                'hour_meter_snapshot' => $record->current_hour_meter ?? $equipment->current_hour_meter,
                'remarks' => $record->remarks,
                'metadata' => ['maintenance_record_id' => $record->id],
                'changed_by' => $actor->id,
                'changed_at' => $startedAt,
            ]);

            $this->appendHistory($record, [
                'action_type' => 'started',
                'from_status' => EquipmentMaintenanceStatus::Pending->value,
                'to_status' => EquipmentMaintenanceStatus::InProgress->value,
                'notes' => $record->remarks,
                'actor_id' => $actor->id,
                'happened_at' => $startedAt,
            ]);

            return $this->freshRecord($record);
        });
    }

    public function complete(EquipmentMaintenanceRecord $record, array $data, User $actor): EquipmentMaintenanceRecord
    {
        return DB::transaction(function () use ($record, $data, $actor) {
            $record = EquipmentMaintenanceRecord::query()->with(['equipment', 'plan'])->lockForUpdate()->findOrFail($record->id);
            $equipment = Equipment::query()->lockForUpdate()->findOrFail($record->equipment_id);

            if ($record->status !== EquipmentMaintenanceStatus::InProgress) {
                throw ValidationException::withMessages([
                    'status' => __('Only in-progress maintenance can be completed.'),
                ]);
            }

            $completedAt = $data['completed_at'] ?? now();
            $serviceDate = $data['service_date'] ?? $record->service_date ?? now()->toDateString();
            $currentMileage = $data['current_mileage'] ?? $record->current_mileage ?? $equipment->current_mileage;
            $currentHourMeter = $data['current_hour_meter'] ?? $record->current_hour_meter ?? $equipment->current_hour_meter;

            $this->equipmentService->assertMeterRegressionNotAllowed($equipment, $currentMileage, $currentHourMeter);

            $nextSnapshot = $record->plan
                ? $this->planService->calculateDueSnapshot(
                    $record->plan->trigger_type,
                    $serviceDate,
                    $currentMileage,
                    $currentHourMeter,
                    $data['service_interval_days'] ?? $record->service_interval_days,
                    $data['service_interval_mileage'] ?? $record->service_interval_mileage,
                    $data['service_interval_hours'] ?? $record->service_interval_hours,
                )
                : [
                    'next_due_date' => $data['next_service_date'] ?? $record->next_service_date,
                    'next_due_mileage' => $data['next_service_mileage'] ?? $record->next_service_mileage,
                    'next_due_hour_meter' => $data['next_service_hour_meter'] ?? $record->next_service_hour_meter,
                ];

            $restoredStatus = $data['restore_equipment_status'] ?? data_get($record->metadata, 'pre_maintenance_status', EquipmentStatus::AssignedToSite->value);

            $record->update([
                'service_date' => $serviceDate,
                'current_mileage' => $currentMileage,
                'current_hour_meter' => $currentHourMeter,
                'service_interval_days' => $data['service_interval_days'] ?? $record->service_interval_days,
                'service_interval_mileage' => $data['service_interval_mileage'] ?? $record->service_interval_mileage,
                'service_interval_hours' => $data['service_interval_hours'] ?? $record->service_interval_hours,
                'next_service_date' => $nextSnapshot['next_due_date'],
                'next_service_mileage' => $nextSnapshot['next_due_mileage'],
                'next_service_hour_meter' => $nextSnapshot['next_due_hour_meter'],
                'status' => EquipmentMaintenanceStatus::Completed->value,
                'completed_at' => $completedAt,
                'maintenance_description' => $data['maintenance_description'] ?? $record->maintenance_description,
                'technician_vendor_name' => $data['technician_vendor_name'] ?? $record->technician_vendor_name,
                'supplier_id' => $data['supplier_id'] ?? $record->supplier_id,
                'repair_status' => $data['repair_status'] ?? $record->repair_status,
                'remarks' => $data['remarks'] ?? $record->remarks,
                'updated_by' => $actor->id,
            ]);

            $this->syncCostItems($record, $data['cost_items'] ?? $record->costItems()->get()->map(fn ($item) => Arr::only($item->toArray(), ['cost_category', 'item_name', 'quantity', 'unit_cost', 'total_cost', 'notes']))->all());
            $record->update(['maintenance_cost' => $record->costItems()->sum('total_cost')]);

            $equipment->update([
                'working_status' => $restoredStatus,
                'current_mileage' => $currentMileage,
                'current_hour_meter' => $currentHourMeter,
                'updated_by' => $actor->id,
            ]);

            $this->equipmentService->recordHistoryEvent($equipment, [
                'action_type' => 'maintenance_completed',
                'site_id' => $record->site_id ?? $equipment->assigned_site_id,
                'from_status' => EquipmentStatus::UnderMaintenance->value,
                'to_status' => $restoredStatus,
                'from_condition' => $equipment->condition_status,
                'to_condition' => $equipment->condition_status,
                'location_snapshot' => $equipment->current_location,
                'mileage_snapshot' => $currentMileage,
                'hour_meter_snapshot' => $currentHourMeter,
                'remarks' => $record->remarks,
                'metadata' => [
                    'maintenance_record_id' => $record->id,
                    'next_service_date' => $record->next_service_date?->toDateString(),
                    'next_service_mileage' => $record->next_service_mileage,
                    'next_service_hour_meter' => $record->next_service_hour_meter,
                ],
                'changed_by' => $actor->id,
                'changed_at' => $completedAt,
            ]);

            if ($record->plan) {
                $record->plan->update([
                    'site_id' => $record->site_id,
                    'last_service_date' => $serviceDate,
                    'last_service_mileage' => $currentMileage,
                    'last_service_hour_meter' => $currentHourMeter,
                    'next_due_date' => $nextSnapshot['next_due_date'],
                    'next_due_mileage' => $nextSnapshot['next_due_mileage'],
                    'next_due_hour_meter' => $nextSnapshot['next_due_hour_meter'],
                    'updated_by' => $actor->id,
                ]);

                $this->reminderService->resolveOpenReminders($record->plan);
                $this->reminderService->syncForPlan($record->plan->fresh(), $record);
            }

            $this->appendHistory($record, [
                'action_type' => 'completed',
                'from_status' => EquipmentMaintenanceStatus::InProgress->value,
                'to_status' => EquipmentMaintenanceStatus::Completed->value,
                'notes' => $record->remarks,
                'metadata' => $nextSnapshot,
                'actor_id' => $actor->id,
                'happened_at' => $completedAt,
            ]);

            return $this->freshRecord($record);
        });
    }

    public function cancel(EquipmentMaintenanceRecord $record, User $actor, ?string $remarks = null): EquipmentMaintenanceRecord
    {
        return DB::transaction(function () use ($record, $actor, $remarks) {
            $record = EquipmentMaintenanceRecord::query()->with('approvalRequests')->lockForUpdate()->findOrFail($record->id);

            if (in_array($record->status, [EquipmentMaintenanceStatus::Completed, EquipmentMaintenanceStatus::InProgress], true)) {
                throw ValidationException::withMessages([
                    'status' => __('Completed or in-progress maintenance cannot be cancelled.'),
                ]);
            }

            $approvalRequest = $record->approvalRequests()->latest('id')->first();

            if ($approvalRequest && in_array($approvalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)) {
                $this->approvalRequestService->cancel($approvalRequest, $actor, $remarks);
                app(EquipmentMaintenanceApprovalService::class)->syncFromApprovalRequest($approvalRequest->fresh(), (int) $actor->id, $remarks);
            }

            $record->update([
                'status' => EquipmentMaintenanceStatus::Cancelled->value,
                'remarks' => $remarks ?: $record->remarks,
                'updated_by' => $actor->id,
            ]);

            $this->appendHistory($record, [
                'action_type' => 'cancelled',
                'from_status' => $record->getOriginal('status'),
                'to_status' => EquipmentMaintenanceStatus::Cancelled->value,
                'notes' => $remarks,
                'actor_id' => $actor->id,
                'happened_at' => now(),
            ]);

            return $this->freshRecord($record);
        });
    }

    public function appendHistory(EquipmentMaintenanceRecord $record, array $data): EquipmentMaintenanceHistory
    {
        return EquipmentMaintenanceHistory::query()->create([
            'maintenance_record_id' => $record->id,
            'equipment_id' => $record->equipment_id,
            'action_type' => $data['action_type'],
            'from_status' => $data['from_status'] ?? null,
            'to_status' => $data['to_status'] ?? null,
            'notes' => $data['notes'] ?? null,
            'metadata' => $data['metadata'] ?? null,
            'actor_id' => $data['actor_id'] ?? null,
            'happened_at' => $data['happened_at'] ?? now(),
        ]);
    }

    private function syncCostItems(EquipmentMaintenanceRecord $record, array $costItems): void
    {
        $record->costItems()->delete();

        foreach ($costItems as $item) {
            if (! filled($item['item_name'] ?? null)) {
                continue;
            }

            $quantity = round((float) ($item['quantity'] ?? 1), 2);
            $unitCost = round((float) ($item['unit_cost'] ?? 0), 2);

            EquipmentMaintenanceCostItem::query()->create([
                'maintenance_record_id' => $record->id,
                'cost_category' => $item['cost_category'] ?? null,
                'item_name' => $item['item_name'],
                'quantity' => $quantity,
                'unit_cost' => $unitCost,
                'total_cost' => round($quantity * $unitCost, 2),
                'notes' => $item['notes'] ?? null,
            ]);
        }
    }

    private function workflowQuery()
    {
        return ApprovalWorkflow::query()
            ->where('applies_to_type', EquipmentMaintenanceRecord::class)
            ->where('is_active', true)
            ->orderBy('id');
    }

    private function freshRecord(EquipmentMaintenanceRecord $record): EquipmentMaintenanceRecord
    {
        return EquipmentMaintenanceRecord::query()->with([
            'plan',
            'equipment.assignedSite.project',
            'site.project',
            'supplier',
            'approver',
            'creator',
            'updater',
            'costItems',
            'histories.actor',
            'reminders',
            'approvalRequests.currentStep',
            'attachments.uploader',
        ])->findOrFail($record->id);
    }
}
