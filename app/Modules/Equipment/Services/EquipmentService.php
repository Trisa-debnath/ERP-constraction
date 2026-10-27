<?php

namespace App\Modules\Equipment\Services;

use App\Enums\EquipmentCondition;
use App\Enums\EquipmentMovementStatus;
use App\Enums\EquipmentMovementType;
use App\Enums\EquipmentStatus;
use App\Enums\RecordStatus;
use App\Models\Equipment;
use App\Models\EquipmentAssignment;
use App\Models\EquipmentCategory;
use App\Models\EquipmentMeterReading;
use App\Models\EquipmentMovement;
use App\Models\EquipmentStatusHistory;
use App\Modules\Common\Documents\DocumentNumberService;
use App\Repositories\EquipmentCategoryRepository;
use App\Repositories\EquipmentRepository;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EquipmentService
{
    public function __construct(
        private readonly DocumentNumberService $documentNumberService,
    ) {}

    public function createCategory(array $data): EquipmentCategory
    {
        return EquipmentCategoryRepository::create($data);
    }

    public function updateCategory(EquipmentCategory $category, array $data): EquipmentCategory
    {
        $category->update($data);

        return $category->fresh();
    }

    public function createEquipment(array $data, int $actorId): Equipment
    {
        return DB::transaction(function () use ($data, $actorId) {
            $equipment = EquipmentRepository::create(array_merge($this->equipmentPayload($data), [
                'created_by' => $actorId,
                'current_mileage' => $data['current_mileage'] ?? 0,
                'current_hour_meter' => $data['current_hour_meter'] ?? 0,
            ]));

            if ($equipment->assigned_site_id) {
                $this->createInitialArrivalRecord($equipment, $actorId);
            } else {
                $this->appendHistory($equipment, [
                    'action_type' => 'created',
                    'site_id' => $equipment->assigned_site_id,
                    'to_status' => $equipment->working_status,
                    'to_condition' => $equipment->condition_status,
                    'location_snapshot' => $equipment->current_location,
                    'mileage_snapshot' => $equipment->current_mileage,
                    'hour_meter_snapshot' => $equipment->current_hour_meter,
                    'remarks' => $equipment->remarks,
                    'metadata' => ['event' => 'equipment_created'],
                    'changed_by' => $actorId,
                    'changed_at' => now(),
                ]);
            }

            return $equipment->fresh([
                'category',
                'assignedSite.project',
                'assignedStore.site.project',
                'assignments.site.project',
                'meterReadings.site.project',
                'statusHistories.changedBy',
            ]);
        });
    }

    public function updateEquipment(Equipment $equipment, array $data, int $actorId): Equipment
    {
        return DB::transaction(function () use ($equipment, $data, $actorId) {
            $equipment = Equipment::query()->lockForUpdate()->findOrFail($equipment->id);
            $before = $equipment->replicate();
            $changedAt = now();
            $meterChanged = $this->meterSnapshotChanged($equipment, $data);
            $statusChanged = $this->statusSnapshotChanged($equipment, $data);

            if ($meterChanged) {
                $this->guardMeterRegression(
                    $equipment,
                    $data['current_mileage'] ?? null,
                    $data['current_hour_meter'] ?? null
                );
            }

            $equipment->update(array_merge($this->equipmentPayload($data), [
                'assigned_site_id' => $equipment->assigned_site_id,
                'assigned_store_id' => $equipment->assigned_store_id,
                'updated_by' => $actorId,
                'current_mileage' => $data['current_mileage'] ?? $equipment->current_mileage,
                'current_hour_meter' => $data['current_hour_meter'] ?? $equipment->current_hour_meter,
            ]));

            $meterReading = null;

            if ($meterChanged) {
                $meterReading = EquipmentMeterReading::query()->create([
                    'equipment_id' => $equipment->id,
                    'site_id' => $equipment->assigned_site_id,
                    'recorded_by' => $actorId,
                    'reading_at' => $changedAt,
                    'mileage_reading' => $equipment->current_mileage,
                    'hour_meter_reading' => $equipment->current_hour_meter,
                    'location_snapshot' => $equipment->current_location,
                    'remarks' => $data['remarks'] ?? __('Meter snapshot recorded during equipment update.'),
                ]);

                $this->appendHistory($equipment, [
                    'action_type' => 'meter_recorded',
                    'site_id' => $equipment->assigned_site_id,
                    'equipment_meter_reading_id' => $meterReading->id,
                    'from_status' => $before->working_status,
                    'to_status' => $equipment->working_status,
                    'from_condition' => $before->condition_status,
                    'to_condition' => $equipment->condition_status,
                    'location_snapshot' => $equipment->current_location,
                    'mileage_snapshot' => $equipment->current_mileage,
                    'hour_meter_snapshot' => $equipment->current_hour_meter,
                    'remarks' => $data['remarks'] ?? null,
                    'metadata' => [
                        'event' => 'equipment_updated',
                        'source' => 'asset_edit',
                    ],
                    'changed_by' => $actorId,
                    'changed_at' => $changedAt,
                ]);
            }

            if ($statusChanged) {
                $this->appendHistory($equipment, [
                    'action_type' => 'status_changed',
                    'site_id' => $equipment->assigned_site_id,
                    'equipment_meter_reading_id' => $meterReading?->id,
                    'from_status' => $before->working_status,
                    'to_status' => $equipment->working_status,
                    'from_condition' => $before->condition_status,
                    'to_condition' => $equipment->condition_status,
                    'location_snapshot' => $equipment->current_location,
                    'mileage_snapshot' => $equipment->current_mileage,
                    'hour_meter_snapshot' => $equipment->current_hour_meter,
                    'remarks' => $data['remarks'] ?? null,
                    'metadata' => [
                        'event' => 'equipment_updated',
                        'source' => 'asset_edit',
                    ],
                    'changed_by' => $actorId,
                    'changed_at' => $changedAt,
                ]);
            }

            if ($this->masterDataChanged($before, $equipment)) {
                $this->appendHistory($equipment, [
                    'action_type' => 'updated',
                    'site_id' => $equipment->assigned_site_id,
                    'from_status' => $before->working_status,
                    'to_status' => $equipment->working_status,
                    'from_condition' => $before->condition_status,
                    'to_condition' => $equipment->condition_status,
                    'location_snapshot' => $equipment->current_location,
                    'mileage_snapshot' => $equipment->current_mileage,
                    'hour_meter_snapshot' => $equipment->current_hour_meter,
                    'remarks' => $data['remarks'] ?? null,
                    'metadata' => [
                        'event' => 'equipment_updated',
                        'before' => $this->masterDataSnapshot($before),
                        'after' => $this->masterDataSnapshot($equipment),
                    ],
                    'changed_by' => $actorId,
                    'changed_at' => $changedAt,
                ]);
            }

            return $equipment->fresh([
                'category',
                'assignedSite.project',
                'assignedStore.site.project',
                'assignments.site.project',
                'meterReadings.site.project',
                'statusHistories.changedBy',
            ]);
        });
    }

    public function createAssignment(Equipment $equipment, array $data, int $actorId): Equipment
    {
        return DB::transaction(function () use ($equipment, $data, $actorId) {
            $equipment->refresh();
            $fromStatus = $equipment->working_status;
            $fromCondition = $equipment->condition_status;

            $assignedFrom = Carbon::parse($data['assigned_from']);
            $this->guardMeterRegression(
                $equipment,
                $data['start_mileage'] ?? null,
                $data['start_hour_meter'] ?? null
            );

            $openAssignment = $equipment->assignments()
                ->whereNull('assigned_to')
                ->latest('assigned_from')
                ->first();

            if ($openAssignment && $assignedFrom->lessThan($openAssignment->assigned_from)) {
                throw ValidationException::withMessages([
                    'assigned_from' => __('Assignment date must be after the active assignment start time.'),
                ]);
            }

            if ($openAssignment) {
                $openAssignment->update([
                    'assigned_to' => $assignedFrom,
                    'end_mileage' => $data['start_mileage'] ?? $equipment->current_mileage,
                    'end_hour_meter' => $data['start_hour_meter'] ?? $equipment->current_hour_meter,
                    'condition_on_return' => $equipment->condition_status?->value,
                ]);
            }

            $assignment = EquipmentAssignment::query()->create([
                'equipment_id' => $equipment->id,
                'site_id' => $data['site_id'],
                'store_id' => $data['store_id'] ?? null,
                'assigned_from' => $assignedFrom,
                'assigned_by' => $actorId,
                'received_by' => $data['received_by'] ?? null,
                'start_mileage' => $data['start_mileage'] ?? $equipment->current_mileage,
                'start_hour_meter' => $data['start_hour_meter'] ?? $equipment->current_hour_meter,
                'condition_on_assignment' => $data['condition_on_assignment'] ?? $equipment->condition_status?->value,
                'remarks' => $data['remarks'] ?? null,
            ]);

            $equipment->update([
                'assigned_site_id' => $data['site_id'],
                'assigned_store_id' => $data['store_id'] ?? null,
                'current_location' => $data['current_location'] ?? $equipment->current_location,
                'working_status' => $data['working_status'] ?? EquipmentStatus::AssignedToSite->value,
                'current_mileage' => $data['start_mileage'] ?? $equipment->current_mileage,
                'current_hour_meter' => $data['start_hour_meter'] ?? $equipment->current_hour_meter,
                'updated_by' => $actorId,
            ]);

            $this->appendHistory($equipment, [
                'action_type' => 'assignment_created',
                'site_id' => $assignment->site_id,
                'equipment_assignment_id' => $assignment->id,
                'from_status' => $fromStatus ?? ($openAssignment ? EquipmentStatus::AssignedToSite : EquipmentStatus::Available),
                'to_status' => $equipment->working_status,
                'from_condition' => $fromCondition,
                'to_condition' => $equipment->condition_status,
                'location_snapshot' => $equipment->current_location,
                'mileage_snapshot' => $equipment->current_mileage,
                'hour_meter_snapshot' => $equipment->current_hour_meter,
                'remarks' => $data['remarks'] ?? null,
                'metadata' => [
                    'site_id' => $assignment->site_id,
                    'store_id' => $assignment->store_id,
                    'closed_previous_assignment_id' => $openAssignment?->id,
                ],
                'changed_by' => $actorId,
                'changed_at' => $assignedFrom,
            ]);

            return $equipment->fresh([
                'category',
                'assignedSite.project',
                'assignedStore.site.project',
                'assignments.site.project',
                'assignments.store.site.project',
                'assignments.assignedBy',
                'assignments.receivedBy',
                'meterReadings.site.project',
                'statusHistories.changedBy',
            ]);
        });
    }

    public function recordMeterReading(Equipment $equipment, array $data, int $actorId): Equipment
    {
        return DB::transaction(function () use ($equipment, $data, $actorId) {
            $equipment->refresh();
            $fromStatus = $equipment->working_status;
            $fromCondition = $equipment->condition_status;

            if ($fromStatus === EquipmentStatus::UnderMaintenance) {
                throw ValidationException::withMessages([
                    'equipment_id' => __('Meter readings cannot be recorded while equipment is under maintenance.'),
                ]);
            }

            $this->guardMeterRegression(
                $equipment,
                $data['mileage_reading'] ?? null,
                $data['hour_meter_reading'] ?? null
            );

            $reading = EquipmentMeterReading::query()->create([
                'equipment_id' => $equipment->id,
                'site_id' => $data['site_id'] ?? $equipment->assigned_site_id,
                'recorded_by' => $actorId,
                'reading_at' => $data['reading_at'],
                'mileage_reading' => $data['mileage_reading'] ?? $equipment->current_mileage,
                'hour_meter_reading' => $data['hour_meter_reading'] ?? $equipment->current_hour_meter,
                'location_snapshot' => $data['location_snapshot'] ?? $equipment->current_location,
                'remarks' => $data['remarks'] ?? null,
            ]);

            $equipment->update([
                'assigned_site_id' => $reading->site_id ?? $equipment->assigned_site_id,
                'current_location' => $reading->location_snapshot,
                'current_mileage' => $reading->mileage_reading ?? $equipment->current_mileage,
                'current_hour_meter' => $reading->hour_meter_reading ?? $equipment->current_hour_meter,
                'updated_by' => $actorId,
            ]);

            $this->appendHistory($equipment, [
                'action_type' => 'meter_recorded',
                'site_id' => $reading->site_id,
                'equipment_meter_reading_id' => $reading->id,
                'to_status' => $equipment->working_status,
                'to_condition' => $equipment->condition_status,
                'location_snapshot' => $equipment->current_location,
                'mileage_snapshot' => $equipment->current_mileage,
                'hour_meter_snapshot' => $equipment->current_hour_meter,
                'remarks' => $data['remarks'] ?? null,
                'metadata' => ['event' => 'meter_recorded'],
                'changed_by' => $actorId,
                'changed_at' => $reading->reading_at,
            ]);

            return $equipment->fresh([
                'category',
                'assignedSite.project',
                'assignedStore.site.project',
                'assignments.site.project',
                'meterReadings.site.project',
                'meterReadings.recordedBy',
                'statusHistories.changedBy',
            ]);
        });
    }

    public function updateOperationalStatus(Equipment $equipment, array $data, int $actorId): Equipment
    {
        return DB::transaction(function () use ($equipment, $data, $actorId) {
            $equipment->refresh();
            $fromStatus = $equipment->working_status;
            $fromCondition = $equipment->condition_status;

            if ($fromStatus === EquipmentStatus::UnderMaintenance) {
                throw ValidationException::withMessages([
                    'equipment_id' => __('Operational status cannot be changed while equipment is under maintenance. Complete the maintenance record first.'),
                ]);
            }

            $this->guardMeterRegression(
                $equipment,
                $data['mileage_snapshot'] ?? null,
                $data['hour_meter_snapshot'] ?? null
            );

            $changedAt = Carbon::parse($data['changed_at']);
            $openAssignment = null;

            if (! empty($data['close_active_assignment'])) {
                $openAssignment = $equipment->assignments()
                    ->whereNull('assigned_to')
                    ->latest('assigned_from')
                    ->first();

                if ($openAssignment && $changedAt->lessThan($openAssignment->assigned_from)) {
                    throw ValidationException::withMessages([
                        'changed_at' => __('Status change time must be after the active assignment start time.'),
                    ]);
                }

                $openAssignment?->update([
                    'assigned_to' => $changedAt,
                    'end_mileage' => $data['mileage_snapshot'] ?? $equipment->current_mileage,
                    'end_hour_meter' => $data['hour_meter_snapshot'] ?? $equipment->current_hour_meter,
                    'condition_on_return' => $data['condition_status'] ?? $equipment->condition_status?->value,
                ]);
            }

            $resolvedStoreId = $equipment->assigned_store_id;

            if (! empty($data['close_active_assignment']) && in_array($data['to_status'], [EquipmentStatus::Available->value, EquipmentStatus::Returned->value], true)) {
                $resolvedStoreId = null;
            } elseif (array_key_exists('site_id', $data) && $data['site_id'] !== null && (int) $data['site_id'] !== (int) $equipment->assigned_site_id) {
                $resolvedStoreId = null;
            }

            $equipment->update([
                'assigned_site_id' => ! empty($data['close_active_assignment']) && in_array($data['to_status'], [EquipmentStatus::Available->value, EquipmentStatus::Returned->value], true)
                    ? null
                    : ($data['site_id'] ?? $equipment->assigned_site_id),
                'assigned_store_id' => $resolvedStoreId,
                'working_status' => $data['to_status'],
                'condition_status' => $data['condition_status'] ?? $equipment->condition_status,
                'current_location' => $data['current_location'] ?? $equipment->current_location,
                'current_mileage' => $data['mileage_snapshot'] ?? $equipment->current_mileage,
                'current_hour_meter' => $data['hour_meter_snapshot'] ?? $equipment->current_hour_meter,
                'updated_by' => $actorId,
            ]);

            $this->appendHistory($equipment, [
                'action_type' => 'status_changed',
                'site_id' => $data['site_id'] ?? $equipment->assigned_site_id,
                'equipment_assignment_id' => $openAssignment?->id,
                'from_status' => $fromStatus,
                'to_status' => $equipment->working_status,
                'from_condition' => $fromCondition,
                'to_condition' => $equipment->condition_status,
                'location_snapshot' => $equipment->current_location,
                'mileage_snapshot' => $equipment->current_mileage,
                'hour_meter_snapshot' => $equipment->current_hour_meter,
                'remarks' => $data['remarks'] ?? null,
                'metadata' => ['close_active_assignment' => (bool) ($data['close_active_assignment'] ?? false)],
                'changed_by' => $actorId,
                'changed_at' => $changedAt,
            ]);

            return $equipment->fresh([
                'category',
                'assignedSite.project',
                'assignments.site.project',
                'meterReadings.site.project',
                'statusHistories.changedBy',
            ]);
        });
    }

    public function toggleArchive(Equipment $equipment, int $actorId): Equipment
    {
        return DB::transaction(function () use ($equipment, $actorId) {
            $isArchiving = ! $equipment->archived_at;

            $equipment->update([
                'archived_at' => $isArchiving ? now() : null,
                'status' => $isArchiving ? RecordStatus::Archived : RecordStatus::Active,
                'updated_by' => $actorId,
            ]);

            $this->appendHistory($equipment, [
                'action_type' => $isArchiving ? 'archived' : 'restored',
                'site_id' => $equipment->assigned_site_id,
                'to_status' => $equipment->working_status,
                'to_condition' => $equipment->condition_status,
                'location_snapshot' => $equipment->current_location,
                'mileage_snapshot' => $equipment->current_mileage,
                'hour_meter_snapshot' => $equipment->current_hour_meter,
                'remarks' => $isArchiving ? 'Equipment archived.' : 'Equipment restored.',
                'metadata' => ['record_status' => $equipment->status?->value],
                'changed_by' => $actorId,
                'changed_at' => now(),
            ]);

            return $equipment->fresh();
        });
    }

    private function equipmentPayload(array $data): array
    {
        $assignedSiteId = $data['assigned_site_id'] ?? null;

        return [
            'equipment_code' => $data['equipment_code'],
            'equipment_name' => $data['equipment_name'],
            'equipment_type' => $data['equipment_type'] ?? null,
            'category_id' => $data['category_id'] ?? null,
            'brand' => $data['brand'] ?? null,
            'model' => $data['model'] ?? null,
            'serial_number' => $data['serial_number'] ?? null,
            'registration_number' => $data['registration_number'] ?? null,
            'assigned_site_id' => $assignedSiteId,
            'assigned_store_id' => $assignedSiteId ? ($data['assigned_store_id'] ?? null) : null,
            'current_location' => $data['current_location'] ?? null,
            'ownership_type' => $data['ownership_type'],
            'owner_name' => $data['owner_name'] ?? null,
            'working_status' => $data['working_status'],
            'condition_status' => $data['condition_status'],
            'meter_type' => $data['meter_type'],
            'purchase_cost' => $data['purchase_cost'] ?? 0,
            'remarks' => $data['remarks'] ?? null,
            'status' => $data['status'],
        ];
    }

    private function appendHistory(Equipment $equipment, array $data): EquipmentStatusHistory
    {
        return EquipmentStatusHistory::query()->create([
            'equipment_id' => $equipment->id,
            'site_id' => $data['site_id'] ?? null,
            'store_id' => $data['store_id'] ?? null,
            'equipment_assignment_id' => $data['equipment_assignment_id'] ?? null,
            'equipment_meter_reading_id' => $data['equipment_meter_reading_id'] ?? null,
            'action_type' => $data['action_type'],
            'from_status' => $this->enumValue($data['from_status'] ?? null),
            'to_status' => $this->enumValue($data['to_status'] ?? null),
            'from_condition' => $this->enumValue($data['from_condition'] ?? null),
            'to_condition' => $this->enumValue($data['to_condition'] ?? null),
            'location_snapshot' => $data['location_snapshot'] ?? null,
            'mileage_snapshot' => $data['mileage_snapshot'] ?? null,
            'hour_meter_snapshot' => $data['hour_meter_snapshot'] ?? null,
            'remarks' => $data['remarks'] ?? null,
            'metadata' => $data['metadata'] ?? null,
            'changed_by' => $data['changed_by'] ?? null,
            'changed_at' => $data['changed_at'] ?? now(),
        ]);
    }

    private function meterSnapshotChanged(Equipment $equipment, array $data): bool
    {
        return $this->decimalChanged($equipment->current_mileage, $data['current_mileage'] ?? $equipment->current_mileage)
            || $this->decimalChanged($equipment->current_hour_meter, $data['current_hour_meter'] ?? $equipment->current_hour_meter)
            || ($data['current_location'] ?? $equipment->current_location) !== $equipment->current_location;
    }

    private function statusSnapshotChanged(Equipment $equipment, array $data): bool
    {
        return ($data['working_status'] ?? $equipment->working_status?->value ?? $equipment->working_status) !== ($equipment->working_status?->value ?? $equipment->working_status)
            || ($data['condition_status'] ?? $equipment->condition_status?->value ?? $equipment->condition_status) !== ($equipment->condition_status?->value ?? $equipment->condition_status);
    }

    private function masterDataChanged(Equipment $before, Equipment $after): bool
    {
        return $this->masterDataSnapshot($before) !== $this->masterDataSnapshot($after);
    }

    private function masterDataSnapshot(Equipment $equipment): array
    {
        return [
            'equipment_code' => $equipment->equipment_code,
            'equipment_name' => $equipment->equipment_name,
            'equipment_type' => $equipment->equipment_type,
            'category_id' => $equipment->category_id,
            'brand' => $equipment->brand,
            'model' => $equipment->model,
            'serial_number' => $equipment->serial_number,
            'registration_number' => $equipment->registration_number,
            'ownership_type' => $equipment->ownership_type?->value ?? $equipment->ownership_type,
            'owner_name' => $equipment->owner_name,
            'meter_type' => $equipment->meter_type?->value ?? $equipment->meter_type,
            'status' => $equipment->status?->value ?? $equipment->status,
            'remarks' => $equipment->remarks,
        ];
    }

    private function decimalChanged(mixed $before, mixed $after): bool
    {
        return round((float) ($before ?? 0), 2) !== round((float) ($after ?? 0), 2);
    }

    public function recordHistoryEvent(Equipment $equipment, array $data): EquipmentStatusHistory
    {
        return $this->appendHistory($equipment, $data);
    }

    public function assertMeterRegressionNotAllowed(Equipment $equipment, mixed $mileage, mixed $hourMeter): void
    {
        $this->guardMeterRegression($equipment, $mileage, $hourMeter);
    }

    private function guardMeterRegression(Equipment $equipment, mixed $mileage, mixed $hourMeter): void
    {
        if ($mileage !== null && (float) $mileage < (float) $equipment->current_mileage) {
            throw ValidationException::withMessages([
                'mileage_reading' => __('Mileage cannot decrease from the current recorded value.'),
                'mileage_snapshot' => __('Mileage cannot decrease from the current recorded value.'),
                'start_mileage' => __('Mileage cannot decrease from the current recorded value.'),
            ]);
        }

        if ($hourMeter !== null && (float) $hourMeter < (float) $equipment->current_hour_meter) {
            throw ValidationException::withMessages([
                'hour_meter_reading' => __('Hour meter cannot decrease from the current recorded value.'),
                'hour_meter_snapshot' => __('Hour meter cannot decrease from the current recorded value.'),
                'start_hour_meter' => __('Hour meter cannot decrease from the current recorded value.'),
            ]);
        }
    }

    private function enumValue(mixed $value): ?string
    {
        if ($value instanceof EquipmentStatus || $value instanceof EquipmentCondition || $value instanceof RecordStatus) {
            return $value->value;
        }

        return $value;
    }

    private function createInitialArrivalRecord(Equipment $equipment, int $actorId): void
    {
        $receivedAt = now();

        $assignment = EquipmentAssignment::query()->create([
            'equipment_id' => $equipment->id,
            'site_id' => $equipment->assigned_site_id,
            'store_id' => $equipment->assigned_store_id,
            'assigned_from' => $receivedAt,
            'assigned_by' => $actorId,
            'received_by' => $actorId,
            'start_mileage' => $equipment->current_mileage,
            'start_hour_meter' => $equipment->current_hour_meter,
            'condition_on_assignment' => $this->enumValue($equipment->condition_status),
            'remarks' => __('Initial assignment recorded during equipment registration.'),
        ]);

        $meterReading = EquipmentMeterReading::query()->create([
            'equipment_id' => $equipment->id,
            'site_id' => $equipment->assigned_site_id,
            'recorded_by' => $actorId,
            'reading_at' => $receivedAt,
            'mileage_reading' => $equipment->current_mileage,
            'hour_meter_reading' => $equipment->current_hour_meter,
            'location_snapshot' => $equipment->current_location,
            'remarks' => __('Initial meter reading recorded during equipment registration.'),
        ]);

        $movement = EquipmentMovement::query()->create([
            'movement_number' => $this->documentNumberService->next('equipment_movement', prefix: 'EQ-MOV', padding: 6),
            'equipment_id' => $equipment->id,
            'movement_type' => EquipmentMovementType::InitialArrival->value,
            'site_id' => $equipment->assigned_site_id,
            'destination_site_id' => $equipment->assigned_site_id,
            'destination_store_id' => $equipment->assigned_store_id,
            'movement_date' => $receivedAt->toDateString(),
            'movement_time' => $receivedAt->format('H:i:s'),
            'mileage_reading' => $equipment->current_mileage,
            'hour_meter_reading' => $equipment->current_hour_meter,
            'machine_condition' => $this->enumValue($equipment->condition_status),
            'working_status' => $this->enumValue($equipment->working_status),
            'received_by' => $actorId,
            'approved_by' => $actorId,
            'approved_at' => $receivedAt,
            'remarks' => __('Initial arrival recorded during equipment registration.'),
            'status' => EquipmentMovementStatus::Completed->value,
            'created_by' => $actorId,
            'updated_by' => $actorId,
            'received_at' => $receivedAt,
            'receipt_mileage_reading' => $equipment->current_mileage,
            'receipt_hour_meter_reading' => $equipment->current_hour_meter,
            'receipt_condition' => $this->enumValue($equipment->condition_status),
            'receipt_working_status' => $this->enumValue($equipment->working_status),
            'receipt_location' => $equipment->current_location,
            'metadata' => [
                'scenario' => 'arrival',
                'initial_registration' => true,
                'destination_store_id' => $equipment->assigned_store_id,
            ],
        ]);

        $this->appendHistory($equipment, [
            'action_type' => 'initial_arrival',
            'site_id' => $equipment->assigned_site_id,
            'equipment_assignment_id' => $assignment->id,
            'equipment_meter_reading_id' => $meterReading->id,
            'to_status' => $equipment->working_status,
            'to_condition' => $equipment->condition_status,
            'location_snapshot' => $equipment->current_location,
            'mileage_snapshot' => $equipment->current_mileage,
            'hour_meter_snapshot' => $equipment->current_hour_meter,
            'remarks' => __('Initial arrival recorded during equipment registration.'),
            'metadata' => [
                'equipment_movement_id' => $movement->id,
                'initial_registration' => true,
                'assigned_store_id' => $equipment->assigned_store_id,
            ],
            'changed_by' => $actorId,
            'changed_at' => $receivedAt,
        ]);
    }
}
