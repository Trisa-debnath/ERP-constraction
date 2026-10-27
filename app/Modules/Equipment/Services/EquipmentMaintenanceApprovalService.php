<?php

namespace App\Modules\Equipment\Services;

use App\Enums\ApprovalRequestStatus;
use App\Enums\EquipmentMaintenanceStatus;
use App\Models\ApprovalRequest;
use App\Models\EquipmentMaintenanceRecord;
use Illuminate\Support\Facades\DB;

class EquipmentMaintenanceApprovalService
{
    public function syncFromApprovalRequest(ApprovalRequest $approvalRequest, int $actorId, ?string $remarks = null): void
    {
        if ($approvalRequest->approvable_type !== EquipmentMaintenanceRecord::class || ! $approvalRequest->approvable_id) {
            return;
        }

        DB::transaction(function () use ($approvalRequest, $actorId, $remarks) {
            $record = EquipmentMaintenanceRecord::query()->lockForUpdate()->find($approvalRequest->approvable_id);

            if (! $record) {
                return;
            }

            if (in_array($approvalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)) {
                $record->update([
                    'status' => EquipmentMaintenanceStatus::Pending->value,
                    'updated_by' => $actorId,
                ]);

                return;
            }

            if ($approvalRequest->status === ApprovalRequestStatus::Approved) {
                $record->update([
                    'status' => EquipmentMaintenanceStatus::Pending->value,
                    'approved_by' => $actorId,
                    'approved_at' => now(),
                    'updated_by' => $actorId,
                ]);

                app(EquipmentMaintenanceRecordService::class)->appendHistory($record, [
                    'action_type' => 'approved',
                    'from_status' => $record->getOriginal('status'),
                    'to_status' => EquipmentMaintenanceStatus::Pending->value,
                    'notes' => $remarks ?: 'Maintenance approved.',
                    'actor_id' => $actorId,
                    'happened_at' => now(),
                ]);

                return;
            }

            if (in_array($approvalRequest->status, [ApprovalRequestStatus::Rejected, ApprovalRequestStatus::Returned], true)) {
                $record->update([
                    'status' => EquipmentMaintenanceStatus::Scheduled->value,
                    'updated_by' => $actorId,
                ]);

                app(EquipmentMaintenanceRecordService::class)->appendHistory($record, [
                    'action_type' => strtolower($approvalRequest->status->value),
                    'from_status' => $record->getOriginal('status'),
                    'to_status' => EquipmentMaintenanceStatus::Scheduled->value,
                    'notes' => $remarks,
                    'actor_id' => $actorId,
                    'happened_at' => now(),
                ]);

                return;
            }

            if ($approvalRequest->status === ApprovalRequestStatus::Cancelled) {
                $record->update([
                    'status' => EquipmentMaintenanceStatus::Cancelled->value,
                    'updated_by' => $actorId,
                ]);
            }
        });
    }
}
