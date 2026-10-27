<?php

namespace App\Modules\MaterialTransfers\Services;

use App\Enums\ApprovalRequestStatus;
use App\Enums\MaterialTransferStatus;
use App\Models\ApprovalRequest;
use App\Models\MaterialTransfer;

class MaterialTransferApprovalService
{
    public function syncFromApprovalRequest(ApprovalRequest $approvalRequest, int $actorId, ?string $remarks = null): void
    {
        if ($approvalRequest->approvable_type !== MaterialTransfer::class || ! $approvalRequest->approvable_id) {
            return;
        }

        $transfer = MaterialTransfer::query()->find($approvalRequest->approvable_id);

        if (! $transfer) {
            return;
        }

        if (in_array($approvalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)) {
            $transfer->update([
                'status' => MaterialTransferStatus::Pending->value,
                'submitted_at' => $transfer->submitted_at ?? now(),
            ]);

            return;
        }

        if ($approvalRequest->status === ApprovalRequestStatus::Approved) {
            $transfer->update([
                'status' => MaterialTransferStatus::Approved->value,
                'approved_by' => $actorId,
                'approved_at' => now(),
                'rejected_by' => null,
                'rejected_at' => null,
            ]);

            return;
        }

        if ($approvalRequest->status === ApprovalRequestStatus::Rejected) {
            $transfer->update([
                'status' => MaterialTransferStatus::Rejected->value,
                'rejected_by' => $actorId,
                'rejected_at' => now(),
            ]);

            return;
        }

        if ($approvalRequest->status === ApprovalRequestStatus::Returned) {
            $transfer->update([
                'status' => MaterialTransferStatus::Draft->value,
                'approved_by' => null,
                'approved_at' => null,
            ]);

            return;
        }

        if ($approvalRequest->status === ApprovalRequestStatus::Cancelled) {
            $transfer->update([
                'status' => MaterialTransferStatus::Cancelled->value,
            ]);
        }
    }
}
