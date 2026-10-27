<?php

namespace App\Modules\Equipment\Services;

use App\Enums\ApprovalRequestStatus;
use App\Enums\EquipmentMovementStatus;
use App\Models\ApprovalRequest;
use App\Models\EquipmentMovement;
use Illuminate\Support\Facades\DB;

class EquipmentMovementApprovalService
{
    public function __construct(
        private readonly EquipmentService $equipmentService,
    ) {}

    public function syncFromApprovalRequest(ApprovalRequest $approvalRequest, int $actorId, ?string $remarks = null): void
    {
        if ($approvalRequest->approvable_type !== EquipmentMovement::class || ! $approvalRequest->approvable_id) {
            return;
        }

        DB::transaction(function () use ($approvalRequest, $actorId, $remarks) {
            $movement = EquipmentMovement::query()
                ->with('equipment')
                ->lockForUpdate()
                ->find($approvalRequest->approvable_id);

            if (! $movement) {
                return;
            }

            if (in_array($approvalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)) {
                $movement->update([
                    'status' => EquipmentMovementStatus::PendingApproval->value,
                ]);

                return;
            }

            if ($approvalRequest->status === ApprovalRequestStatus::Approved) {
                $approvedAt = now();

                $movement->update([
                    'status' => EquipmentMovementStatus::Approved->value,
                    'approved_by' => $actorId,
                    'approved_at' => $approvedAt,
                    'updated_by' => $actorId,
                ]);

                $this->equipmentService->recordHistoryEvent($movement->equipment, [
                    'action_type' => 'transfer_approved',
                    'site_id' => $movement->source_site_id,
                    'from_status' => $movement->equipment?->working_status,
                    'to_status' => $movement->equipment?->working_status,
                    'from_condition' => $movement->equipment?->condition_status,
                    'to_condition' => $movement->equipment?->condition_status,
                    'location_snapshot' => $movement->equipment?->current_location,
                    'mileage_snapshot' => $movement->mileage_reading ?? $movement->equipment?->current_mileage,
                    'hour_meter_snapshot' => $movement->hour_meter_reading ?? $movement->equipment?->current_hour_meter,
                    'remarks' => $remarks ?: $movement->remarks,
                    'metadata' => [
                        'equipment_movement_id' => $movement->id,
                        'scenario' => data_get($movement->metadata, 'scenario'),
                    ],
                    'changed_by' => $actorId,
                    'changed_at' => $approvedAt,
                ]);

                return;
            }

            if ($approvalRequest->status === ApprovalRequestStatus::Rejected) {
                $movement->update([
                    'status' => EquipmentMovementStatus::Rejected->value,
                    'updated_by' => $actorId,
                ]);

                return;
            }

            if ($approvalRequest->status === ApprovalRequestStatus::Returned) {
                $movement->update([
                    'status' => EquipmentMovementStatus::Returned->value,
                    'updated_by' => $actorId,
                ]);

                return;
            }

            if ($approvalRequest->status === ApprovalRequestStatus::Cancelled) {
                $movement->update([
                    'status' => EquipmentMovementStatus::Cancelled->value,
                    'updated_by' => $actorId,
                ]);
            }
        });
    }
}
