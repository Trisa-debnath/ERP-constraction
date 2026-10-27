<?php

namespace App\Modules\Equipment\Services;

use App\Enums\ApprovalRequestStatus;
use App\Enums\EquipmentStatus;
use App\Enums\EquipmentMovementStatus;
use App\Enums\EquipmentMovementType;
use App\Models\ApprovalWorkflow;
use App\Models\Equipment;
use App\Models\EquipmentAssignment;
use App\Models\EquipmentMeterReading;
use App\Models\EquipmentMovement;
use App\Models\SiteStore;
use App\Models\User;
use App\Modules\Approvals\Services\ApprovalRequestService;
use App\Modules\Common\Attachments\AttachmentService;
use App\Modules\Common\Documents\DocumentNumberService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EquipmentMovementService
{
    public function __construct(
        private readonly ApprovalRequestService $approvalRequestService,
        private readonly AttachmentService $attachmentService,
        private readonly DocumentNumberService $documentNumberService,
        private readonly EquipmentMovementApprovalService $equipmentMovementApprovalService,
        private readonly EquipmentService $equipmentService,
    ) {}

    public function createDraft(Equipment $equipment, array $data, User $actor, array $images = []): EquipmentMovement
    {
        return DB::transaction(function () use ($equipment, $data, $actor, $images) {
            $equipment = Equipment::query()->lockForUpdate()->findOrFail($equipment->id);
            $this->ensureNoOpenMovement($equipment->id);
            $this->ensureMovementDraftAllowed($equipment, $data);
            [$sourceStore, $destinationStore] = $this->resolveStores($equipment, $data);
            $this->equipmentService->assertMeterRegressionNotAllowed(
                $equipment,
                $data['mileage_reading'] ?? null,
                $data['hour_meter_reading'] ?? null
            );

            $movement = EquipmentMovement::query()->create([
                'movement_number' => $this->documentNumberService->next('equipment_movement', prefix: 'EQ-MOV', padding: 6),
                'equipment_id' => $equipment->id,
                'movement_type' => $this->resolveMovementType($data)->value,
                'site_id' => $data['source_site_id'] ?? $equipment->assigned_site_id,
                'source_site_id' => $data['source_site_id'] ?? $equipment->assigned_site_id,
                'source_store_id' => $sourceStore?->id,
                'destination_site_id' => $data['scenario'] === 'return' ? null : ($data['destination_site_id'] ?? null),
                'destination_store_id' => $destinationStore?->id,
                'movement_date' => $data['movement_date'],
                'movement_time' => $data['movement_time'],
                'mileage_reading' => $data['mileage_reading'] ?? $equipment->current_mileage,
                'hour_meter_reading' => $data['hour_meter_reading'] ?? $equipment->current_hour_meter,
                'machine_condition' => $data['machine_condition'],
                'working_status' => $data['working_status'],
                'dispatched_by' => $data['dispatched_by'] ?? null,
                'approved_by' => $data['approved_by'] ?? null,
                'remarks' => $data['remarks'] ?? null,
                'status' => EquipmentMovementStatus::Draft->value,
                'created_by' => $actor->id,
                'metadata' => [
                    'scenario' => $data['scenario'],
                    'workflow_id' => (int) $data['workflow_id'],
                    'source_location' => $equipment->current_location,
                ],
            ]);

            foreach ($images as $image) {
                if (! $image instanceof UploadedFile) {
                    continue;
                }

                $this->attachmentService->storeFor($movement, $image, (int) $actor->id, [
                    'purpose' => 'movement_supporting_evidence',
                    'site_id' => $movement->destination_site_id ?? $movement->source_site_id,
                    'media_folder_id' => filled($data['image_folder_id'] ?? null) ? (int) $data['image_folder_id'] : null,
                    'media_category_id' => filled($data['image_category_id'] ?? null) ? (int) $data['image_category_id'] : null,
                    'allowed_extensions' => ['jpg', 'jpeg', 'png', 'pdf'],
                ]);
            }

            return $this->freshMovement($movement);
        });
    }

    public function createTransferRequest(Equipment $equipment, array $data, User $actor, array $images = []): EquipmentMovement
    {
        $movement = $this->createDraft($equipment, $data, $actor, $images);

        return $this->submitForApproval($movement, $actor);
    }

    public function submitForApproval(EquipmentMovement $movement, User $actor): EquipmentMovement
    {
        return DB::transaction(function () use ($movement, $actor) {
            $movement = EquipmentMovement::query()
                ->with(['equipment', 'approvalRequests.workflow'])
                ->lockForUpdate()
                ->findOrFail($movement->id);

            if (! in_array($movement->status, [EquipmentMovementStatus::Draft, EquipmentMovementStatus::Returned], true)) {
                throw ValidationException::withMessages([
                    'status' => __('Only draft or returned equipment movements can be submitted.'),
                ]);
            }

            $approvalRequest = $movement->approvalRequests()->latest('id')->first();

            if ($approvalRequest && in_array($approvalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)) {
                throw ValidationException::withMessages([
                    'approval' => __('This equipment movement is already pending approval.'),
                ]);
            }

            $workflow = $this->resolveSubmissionWorkflow($movement, $approvalRequest?->workflow);

            if (! $workflow) {
                throw ValidationException::withMessages([
                    'workflow' => __('Configure an active equipment movement approval workflow before submitting.'),
                ]);
            }

            if ((int) data_get($movement->metadata, 'workflow_id') !== (int) $workflow->id) {
                $movement->update([
                    'metadata' => array_merge($movement->metadata ?? [], [
                        'workflow_id' => $workflow->id,
                    ]),
                ]);
            }

            $payload = $this->approvalPayload($movement, $workflow);

            if (! $approvalRequest || in_array($approvalRequest->status, [ApprovalRequestStatus::Cancelled, ApprovalRequestStatus::Rejected], true)) {
                $approvalRequest = $this->approvalRequestService->create($payload, (int) $actor->id);
            } else {
                $approvalRequest = $this->approvalRequestService->updateDraft($approvalRequest, $payload);
            }

            $approvalRequest = $this->approvalRequestService->submit($approvalRequest, $actor);
            $this->equipmentMovementApprovalService->syncFromApprovalRequest($approvalRequest, (int) $actor->id);

            return $this->freshMovement($movement);
        });
    }

    public function receive(EquipmentMovement $movement, array $data, User $actor, array $images = []): EquipmentMovement
    {
        return DB::transaction(function () use ($movement, $data, $actor, $images) {
            $movement = EquipmentMovement::query()
                ->with(['equipment', 'sourceSite', 'destinationSite'])
                ->lockForUpdate()
                ->findOrFail($movement->id);

            if (! in_array($movement->status, [EquipmentMovementStatus::InTransit, EquipmentMovementStatus::Dispatched], true)) {
                throw ValidationException::withMessages([
                    'status' => __('Only dispatched or in-transit equipment movements can be received.'),
                ]);
            }

            $equipment = Equipment::query()->with('assignments')->lockForUpdate()->findOrFail($movement->equipment_id);
            $this->equipmentService->assertMeterRegressionNotAllowed(
                $equipment,
                $data['receipt_mileage_reading'] ?? null,
                $data['receipt_hour_meter_reading'] ?? null
            );

            if ($data['receipt_mileage_reading'] !== null && (float) $data['receipt_mileage_reading'] < (float) ($movement->mileage_reading ?? 0)) {
                throw ValidationException::withMessages([
                    'receipt_mileage_reading' => __('Receipt mileage cannot be less than the dispatch mileage snapshot.'),
                ]);
            }

            if ($data['receipt_hour_meter_reading'] !== null && (float) $data['receipt_hour_meter_reading'] < (float) ($movement->hour_meter_reading ?? 0)) {
                throw ValidationException::withMessages([
                    'receipt_hour_meter_reading' => __('Receipt hour meter cannot be less than the dispatch hour-meter snapshot.'),
                ]);
            }

            $receivedAt = Carbon::parse($data['received_at']);
            $receivedBy = (int) ($data['received_by'] ?? $actor->id);
            $destinationStoreId = $movement->destination_store_id;

            if (array_key_exists('destination_store_id', $data)) {
                if (filled($data['destination_store_id'])) {
                    if (! filled($movement->destination_site_id)) {
                        throw ValidationException::withMessages([
                            'destination_store_id' => __('An arrival store cannot be assigned without a destination site.'),
                        ]);
                    }

                    $destinationStoreId = SiteStore::query()
                        ->whereKey((int) $data['destination_store_id'])
                        ->where('site_id', (int) $movement->destination_site_id)
                        ->value('id');

                    if (! $destinationStoreId) {
                        throw ValidationException::withMessages([
                            'destination_store_id' => __('The selected arrival store does not belong to the movement destination site.'),
                        ]);
                    }
                } else {
                    $destinationStoreId = null;
                }
            }

            $openSourceAssignment = EquipmentAssignment::query()
                ->where('equipment_id', $equipment->id)
                ->where('site_id', $movement->source_site_id)
                ->whereNull('assigned_to')
                ->latest('assigned_from')
                ->first();

            $openSourceAssignment?->update([
                'assigned_to' => $receivedAt,
                'end_mileage' => $movement->mileage_reading ?? $equipment->current_mileage,
                'end_hour_meter' => $movement->hour_meter_reading ?? $equipment->current_hour_meter,
                'condition_on_return' => $movement->machine_condition?->value ?? $movement->machine_condition,
            ]);

            $destinationAssignment = null;

            if ($movement->destination_site_id) {
                $destinationAssignment = EquipmentAssignment::query()->create([
                    'equipment_id' => $equipment->id,
                    'site_id' => $movement->destination_site_id,
                    'store_id' => $destinationStoreId,
                    'assigned_from' => $receivedAt,
                    'assigned_by' => $movement->approved_by ?? $actor->id,
                    'received_by' => $receivedBy,
                    'start_mileage' => $data['receipt_mileage_reading'] ?? $movement->mileage_reading ?? $equipment->current_mileage,
                    'start_hour_meter' => $data['receipt_hour_meter_reading'] ?? $movement->hour_meter_reading ?? $equipment->current_hour_meter,
                    'condition_on_assignment' => $data['receipt_condition'],
                    'remarks' => $data['discrepancy_notes'] ?? $movement->remarks,
                ]);
            }

            $meterReading = EquipmentMeterReading::query()->create([
                'equipment_id' => $equipment->id,
                'site_id' => $movement->destination_site_id,
                'recorded_by' => $actor->id,
                'reading_at' => $receivedAt,
                'mileage_reading' => $data['receipt_mileage_reading'] ?? $equipment->current_mileage,
                'hour_meter_reading' => $data['receipt_hour_meter_reading'] ?? $equipment->current_hour_meter,
                'location_snapshot' => $data['receipt_location'],
                'remarks' => $data['discrepancy_notes'] ?? $movement->remarks,
            ]);

            $equipment->update([
                'assigned_site_id' => $movement->destination_site_id,
                'assigned_store_id' => $destinationStoreId,
                'current_location' => $data['receipt_location'] ?? $equipment->current_location,
                'working_status' => EquipmentStatus::Available->value,
                'condition_status' => $data['receipt_condition'],
                'current_mileage' => $data['receipt_mileage_reading'] ?? $equipment->current_mileage,
                'current_hour_meter' => $data['receipt_hour_meter_reading'] ?? $equipment->current_hour_meter,
                'updated_by' => $actor->id,
            ]);

            $movement->update([
                'received_by' => $receivedBy,
                'received_at' => $receivedAt,
                'destination_store_id' => $destinationStoreId,
                'receipt_mileage_reading' => $data['receipt_mileage_reading'] ?? null,
                'receipt_hour_meter_reading' => $data['receipt_hour_meter_reading'] ?? null,
                'receipt_condition' => $data['receipt_condition'],
                'receipt_working_status' => $data['receipt_working_status'],
                'receipt_location' => $data['receipt_location'] ?? null,
                'discrepancy_notes' => $data['discrepancy_notes'] ?? null,
                'discrepancy_data' => $data['discrepancy_data'] ?? $this->buildDiscrepancyData($movement, $data),
                'metadata' => array_merge($movement->metadata ?? [], [
                    'arrival_approved_by' => $data['approved_by'] ?? data_get($movement->metadata, 'arrival_approved_by'),
                ]),
                'status' => EquipmentMovementStatus::Completed->value,
                'updated_by' => $actor->id,
            ]);

            foreach ($images as $image) {
                if (! $image instanceof UploadedFile) {
                    continue;
                }

                $this->attachmentService->storeFor($movement, $image, (int) $actor->id, [
                    'purpose' => 'movement_discrepancy_evidence',
                    'site_id' => $movement->destination_site_id ?? $movement->source_site_id,
                    'media_folder_id' => filled($data['image_folder_id'] ?? null) ? (int) $data['image_folder_id'] : null,
                    'media_category_id' => filled($data['image_category_id'] ?? null) ? (int) $data['image_category_id'] : null,
                    'metadata' => ['notes' => $data['discrepancy_notes'] ?? null],
                    'allowed_extensions' => ['jpg', 'jpeg', 'png', 'pdf'],
                ]);
            }

            $this->equipmentService->recordHistoryEvent($equipment, [
                'action_type' => 'received',
                'site_id' => $movement->destination_site_id,
                'equipment_assignment_id' => $destinationAssignment?->id,
                'equipment_meter_reading_id' => $meterReading->id,
                'from_status' => $movement->working_status,
                'to_status' => EquipmentStatus::Available->value,
                'from_condition' => $movement->machine_condition,
                'to_condition' => $data['receipt_condition'],
                'location_snapshot' => $data['receipt_location'] ?? $equipment->current_location,
                'mileage_snapshot' => $data['receipt_mileage_reading'] ?? $equipment->current_mileage,
                'hour_meter_snapshot' => $data['receipt_hour_meter_reading'] ?? $equipment->current_hour_meter,
                'remarks' => $data['discrepancy_notes'] ?? $movement->remarks,
                'metadata' => [
                    'equipment_movement_id' => $movement->id,
                    'scenario' => data_get($movement->metadata, 'scenario'),
                    'receipt_working_status' => $data['receipt_working_status'],
                    'discrepancy_data' => $movement->fresh()->discrepancy_data,
                ],
                'changed_by' => $actor->id,
                'changed_at' => $receivedAt,
            ]);

            return $this->freshMovement($movement);
        });
    }

    public function dispatch(EquipmentMovement $movement, User $actor): EquipmentMovement
    {
        return DB::transaction(function () use ($movement, $actor) {
            $movement = EquipmentMovement::query()
                ->with('equipment')
                ->lockForUpdate()
                ->findOrFail($movement->id);

            if ($movement->status !== EquipmentMovementStatus::Approved) {
                throw ValidationException::withMessages([
                    'status' => __('Only approved equipment movements can be dispatched.'),
                ]);
            }

            $equipment = Equipment::query()->lockForUpdate()->findOrFail($movement->equipment_id);
            $this->ensureMovementDraftAllowed($equipment, [
                'scenario' => data_get($movement->metadata, 'scenario', 'transfer'),
                'source_site_id' => $movement->source_site_id,
                'source_store_id' => $movement->source_store_id,
                'destination_site_id' => $movement->destination_site_id,
                'destination_store_id' => $movement->destination_store_id,
            ]);

            $dispatchedAt = now();

            $movement->update([
                'status' => EquipmentMovementStatus::InTransit->value,
                'dispatched_by' => $actor->id,
                'movement_date' => $dispatchedAt->toDateString(),
                'movement_time' => $dispatchedAt->format('H:i:s'),
                'updated_by' => $actor->id,
            ]);

            $meterReading = EquipmentMeterReading::query()->create([
                'equipment_id' => $equipment->id,
                'site_id' => $movement->source_site_id,
                'recorded_by' => $actor->id,
                'reading_at' => $dispatchedAt,
                'mileage_reading' => $movement->mileage_reading ?? $equipment->current_mileage,
                'hour_meter_reading' => $movement->hour_meter_reading ?? $equipment->current_hour_meter,
                'location_snapshot' => $equipment->current_location,
                'remarks' => $movement->remarks,
            ]);

            $equipment->update([
                'working_status' => EquipmentStatus::InTransit->value,
                'condition_status' => $movement->machine_condition?->value ?? $movement->machine_condition,
                'current_mileage' => $movement->mileage_reading ?? $equipment->current_mileage,
                'current_hour_meter' => $movement->hour_meter_reading ?? $equipment->current_hour_meter,
                'updated_by' => $actor->id,
            ]);

            $this->equipmentService->recordHistoryEvent($equipment, [
                'action_type' => 'dispatched',
                'site_id' => $movement->source_site_id,
                'equipment_meter_reading_id' => $meterReading->id,
                'from_status' => $movement->working_status,
                'to_status' => EquipmentStatus::InTransit->value,
                'from_condition' => $equipment->getOriginal('condition_status'),
                'to_condition' => $movement->machine_condition,
                'location_snapshot' => $equipment->current_location,
                'mileage_snapshot' => $movement->mileage_reading ?? $equipment->current_mileage,
                'hour_meter_snapshot' => $movement->hour_meter_reading ?? $equipment->current_hour_meter,
                'remarks' => $movement->remarks,
                'metadata' => [
                    'equipment_movement_id' => $movement->id,
                    'scenario' => data_get($movement->metadata, 'scenario'),
                ],
                'changed_by' => $actor->id,
                'changed_at' => $dispatchedAt,
            ]);

            return $this->freshMovement($movement);
        });
    }

    private function resolveStores(Equipment $equipment, array $data): array
    {
        $sourceStoreId = $data['source_store_id'] ?? $equipment->assigned_store_id;
        $sourceStore = null;

        if (filled($sourceStoreId) && filled($data['source_site_id'] ?? $equipment->assigned_site_id)) {
            $sourceStore = SiteStore::query()
                ->whereKey((int) $sourceStoreId)
                ->where('site_id', (int) ($data['source_site_id'] ?? $equipment->assigned_site_id))
                ->firstOrFail();
        }

        $destinationStore = null;

        if (($data['scenario'] ?? 'transfer') !== 'return' && filled($data['destination_store_id'] ?? null) && filled($data['destination_site_id'] ?? null)) {
            $destinationStore = SiteStore::query()
                ->whereKey((int) $data['destination_store_id'])
                ->where('site_id', (int) $data['destination_site_id'])
                ->firstOrFail();
        }

        if ($sourceStore && $destinationStore && (int) $sourceStore->id === (int) $destinationStore->id) {
            throw ValidationException::withMessages([
                'destination_store_id' => __('Source and destination stores must be different.'),
            ]);
        }

        return [$sourceStore, $destinationStore];
    }

    public function cancel(EquipmentMovement $movement, User $actor, ?string $remarks = null): EquipmentMovement
    {
        return DB::transaction(function () use ($movement, $actor, $remarks) {
            $movement = EquipmentMovement::query()->with('approvalRequests')->lockForUpdate()->findOrFail($movement->id);

            if (! in_array($movement->status, [
                EquipmentMovementStatus::Draft,
                EquipmentMovementStatus::PendingApproval,
                EquipmentMovementStatus::Returned,
                EquipmentMovementStatus::Approved,
            ], true)) {
                throw ValidationException::withMessages([
                    'status' => __('This movement cannot be cancelled in its current state.'),
                ]);
            }

            if ($movement->status === EquipmentMovementStatus::Approved && ($movement->dispatched_by || $movement->received_at)) {
                throw ValidationException::withMessages([
                    'status' => __('Dispatched or received equipment movements cannot be cancelled.'),
                ]);
            }

            $approvalRequest = $movement->approvalRequests()->latest('id')->first();

            if ($approvalRequest && in_array($approvalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)) {
                $this->approvalRequestService->cancel($approvalRequest, $actor, $remarks);
                $this->equipmentMovementApprovalService->syncFromApprovalRequest($approvalRequest->fresh(), (int) $actor->id, $remarks);
            } else {
                $movement->update([
                    'status' => EquipmentMovementStatus::Cancelled->value,
                    'updated_by' => $actor->id,
                ]);
            }

            return $this->freshMovement($movement);
        });
    }

    private function freshMovement(EquipmentMovement $movement): EquipmentMovement
    {
        return EquipmentMovement::query()->with([
            'equipment.assignedSite.project',
            'sourceSite.project',
            'sourceStore.site',
            'destinationSite.project',
            'destinationStore.site',
            'creator',
            'dispatcher',
            'receiver',
            'approver',
            'approvalRequests.currentStep',
            'attachments.uploader',
        ])->findOrFail($movement->id);
    }

    private function ensureNoOpenMovement(int $equipmentId): void
    {
        $hasOpenMovement = EquipmentMovement::query()
            ->where('equipment_id', $equipmentId)
            ->whereIn('status', [
                EquipmentMovementStatus::Draft->value,
                EquipmentMovementStatus::PendingApproval->value,
                EquipmentMovementStatus::Returned->value,
                EquipmentMovementStatus::Approved->value,
                EquipmentMovementStatus::Dispatched->value,
                EquipmentMovementStatus::InTransit->value,
            ])
            ->exists();

        if ($hasOpenMovement) {
            throw ValidationException::withMessages([
                'equipment' => __('This equipment already has an open movement. Receive or close that movement before creating another one.'),
            ]);
        }
    }

    private function ensureMovementDraftAllowed(Equipment $equipment, array $data): void
    {
        if (! filled($equipment->assigned_site_id)) {
            throw ValidationException::withMessages([
                'equipment_id' => __('Equipment must have a current assigned site before it can be dispatched or transferred.'),
            ]);
        }

        if ($equipment->working_status !== EquipmentStatus::Available) {
            throw ValidationException::withMessages([
                'equipment_id' => __('Only available equipment can be dispatched or transferred.'),
            ]);
        }

        if ($data['scenario'] === 'transfer' && ! filled($data['destination_site_id'])) {
            throw ValidationException::withMessages([
                'destination_site_id' => __('A destination site is required for transfer movements.'),
            ]);
        }

        if (filled($data['source_site_id'] ?? null) && (int) $data['source_site_id'] !== (int) $equipment->assigned_site_id) {
            throw ValidationException::withMessages([
                'source_site_id' => __('The source site must match the equipment current assigned site.'),
            ]);
        }

        if (filled($equipment->assigned_store_id) && filled($data['source_store_id'] ?? null) && (int) $data['source_store_id'] !== (int) $equipment->assigned_store_id) {
            throw ValidationException::withMessages([
                'source_store_id' => __('The source store must match the equipment current assigned store.'),
            ]);
        }

        if ($data['scenario'] !== 'transfer') {
            return;
        }

        if (
            (int) $data['destination_site_id'] === (int) $equipment->assigned_site_id
            && (int) ($data['destination_store_id'] ?? 0) === (int) ($equipment->assigned_store_id ?? 0)
        ) {
            throw ValidationException::withMessages([
                'destination_store_id' => __('Choose a destination store different from the current store.'),
            ]);
        }
    }

    private function resolveMovementType(array $data): EquipmentMovementType
    {
        return match ($data['scenario'] ?? 'transfer') {
            'return' => EquipmentMovementType::Return,
            'maintenance_move' => EquipmentMovementType::MaintenanceMove,
            default => EquipmentMovementType::Transfer,
        };
    }

    private function approvalPayload(EquipmentMovement $movement, ApprovalWorkflow $workflow): array
    {
        $scenarioLabel = $movement->scenarioLabel();

        return [
            'workflow_id' => $workflow->id,
            'approvable_type' => EquipmentMovement::class,
            'approvable_id' => $movement->id,
            'site_id' => $movement->source_site_id ?? $movement->destination_site_id,
            'title' => sprintf('%s %s for %s', $scenarioLabel, $movement->movement_number, $movement->equipment?->equipment_name ?? 'equipment'),
            'summary' => $movement->remarks ?: sprintf(
                'Move %s from %s to %s.',
                $movement->equipment?->equipment_code ?? 'equipment',
                $movement->sourceSite?->site_name ?? 'unassigned source',
                $movement->destinationSite?->site_name ?? 'central pool'
            ),
            'payload' => [
                'movement_number' => $movement->movement_number,
                'scenario' => data_get($movement->metadata, 'scenario'),
            ],
        ];
    }

    private function resolveSubmissionWorkflow(EquipmentMovement $movement, ?ApprovalWorkflow $approvalWorkflow = null): ?ApprovalWorkflow
    {
        if (
            $approvalWorkflow
            && $approvalWorkflow->is_active
            && $approvalWorkflow->applies_to_type === EquipmentMovement::class
        ) {
            return $approvalWorkflow;
        }

        $workflowId = (int) data_get($movement->metadata, 'workflow_id');

        if ($workflowId > 0) {
            $workflow = ApprovalWorkflow::query()->find($workflowId);

            if (
                $workflow
                && $workflow->is_active
                && $workflow->applies_to_type === EquipmentMovement::class
            ) {
                return $workflow;
            }
        }

        return $this->workflowQuery()->first();
    }

    private function workflowQuery()
    {
        return ApprovalWorkflow::query()
            ->where('is_active', true)
            ->where('applies_to_type', EquipmentMovement::class)
            ->orderBy('name');
    }

    private function buildDiscrepancyData(EquipmentMovement $movement, array $data): array
    {
        $dispatchMileage = $movement->mileage_reading !== null ? (float) $movement->mileage_reading : null;
        $dispatchHour = $movement->hour_meter_reading !== null ? (float) $movement->hour_meter_reading : null;
        $receiptMileage = isset($data['receipt_mileage_reading']) ? (float) $data['receipt_mileage_reading'] : null;
        $receiptHour = isset($data['receipt_hour_meter_reading']) ? (float) $data['receipt_hour_meter_reading'] : null;

        return [
            'mileage_difference' => $dispatchMileage !== null && $receiptMileage !== null ? round($receiptMileage - $dispatchMileage, 2) : null,
            'hour_meter_difference' => $dispatchHour !== null && $receiptHour !== null ? round($receiptHour - $dispatchHour, 2) : null,
            'condition_changed' => ($movement->machine_condition?->value ?? $movement->machine_condition) !== $data['receipt_condition'],
            'status_changed' => ($movement->working_status?->value ?? $movement->working_status) !== $data['receipt_working_status'],
        ];
    }
}
