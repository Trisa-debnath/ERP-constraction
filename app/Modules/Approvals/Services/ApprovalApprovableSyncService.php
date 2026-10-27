<?php

namespace App\Modules\Approvals\Services;

use App\Models\ApprovalRequest;
use App\Models\EquipmentMovement;
use App\Models\EquipmentMaintenanceRecord;
use App\Models\MaterialIssueRequest;
use App\Models\MaterialTransfer;
use App\Models\ProgressReport;
use App\Models\PurchaseReorderRequest;
use App\Modules\Equipment\Services\EquipmentMovementApprovalService;
use App\Modules\Equipment\Services\EquipmentMaintenanceApprovalService;
use App\Modules\MaterialIssuance\Services\MaterialIssuanceApprovalService;
use App\Modules\MaterialTransfers\Services\MaterialTransferApprovalService;
use App\Modules\Progress\Services\ProgressReportApprovalService;
use App\Modules\Purchasing\Services\PurchaseReorderService;

class ApprovalApprovableSyncService
{
    public function __construct(
        private readonly MaterialIssuanceApprovalService $materialIssuanceApprovalService,
        private readonly MaterialTransferApprovalService $materialTransferApprovalService,
        private readonly EquipmentMovementApprovalService $equipmentMovementApprovalService,
        private readonly EquipmentMaintenanceApprovalService $equipmentMaintenanceApprovalService,
        private readonly ProgressReportApprovalService $progressReportApprovalService,
        private readonly PurchaseReorderService $purchaseReorderService,
    ) {}

    public function syncAfterSubmission(ApprovalRequest $approvalRequest, int $actorId): void
    {
        $this->sync($approvalRequest, $actorId, null);
    }

    public function syncAfterDecision(ApprovalRequest $approvalRequest, int $actorId, ?string $remarks = null): void
    {
        $this->sync($approvalRequest, $actorId, $remarks);
    }

    private function sync(ApprovalRequest $approvalRequest, int $actorId, ?string $remarks): void
    {
        match ($approvalRequest->approvable_type) {
            MaterialIssueRequest::class => $this->materialIssuanceApprovalService->syncFromApprovalRequest($approvalRequest, $actorId, $remarks),
            MaterialTransfer::class => $this->materialTransferApprovalService->syncFromApprovalRequest($approvalRequest, $actorId, $remarks),
            EquipmentMovement::class => $this->equipmentMovementApprovalService->syncFromApprovalRequest($approvalRequest, $actorId, $remarks),
            EquipmentMaintenanceRecord::class => $this->equipmentMaintenanceApprovalService->syncFromApprovalRequest($approvalRequest, $actorId, $remarks),
            ProgressReport::class => $this->progressReportApprovalService->syncFromApprovalRequest($approvalRequest, $actorId, $remarks),
            PurchaseReorderRequest::class => $this->purchaseReorderService->syncFromApprovalRequest($approvalRequest, $actorId),
            default => null,
        };
    }
}
