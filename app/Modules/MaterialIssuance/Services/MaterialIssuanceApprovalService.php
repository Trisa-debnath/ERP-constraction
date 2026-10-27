<?php

namespace App\Modules\MaterialIssuance\Services;

use App\Enums\ApprovalActionDecision;
use App\Enums\ApprovalRequestStatus;
use App\Enums\MaterialIssueStatus;
use App\Models\ApprovalAction;
use App\Models\ApprovalRequest;
use App\Models\MaterialIssueRequest;
use App\Modules\Common\Documents\DocumentNumberService;
use App\Modules\Notifications\Services\ConstructionNotificationService;

class MaterialIssuanceApprovalService
{
    public function __construct(private readonly DocumentNumberService $documentNumberService) {}

    public function syncFromApprovalRequest(ApprovalRequest $approvalRequest, int $actorId, ?string $remarks = null): void
    {
        if ($approvalRequest->approvable_type !== MaterialIssueRequest::class || ! $approvalRequest->approvable_id) {
            return;
        }

        $issueRequest = MaterialIssueRequest::query()->find($approvalRequest->approvable_id);

        if (! $issueRequest) {
            return;
        }

        if ($approvalRequest->status === ApprovalRequestStatus::Submitted) {
            $issueRequest->update([
                'status' => MaterialIssueStatus::PendingSiteManagerApproval->value,
                'submitted_at' => $issueRequest->submitted_at ?? now(),
            ]);

            app(ConstructionNotificationService::class)->notifyMaterialIssuanceStage($issueRequest->fresh(['site.project', 'requester']));

            return;
        }

        if ($approvalRequest->status === ApprovalRequestStatus::InProgress) {
            $currentStepOrder = (int) ($approvalRequest->current_step_order ?? 0);

            if ($currentStepOrder === 2) {
                $issueRequest->update([
                    'site_manager_approval_status' => 'approved',
                    'site_manager_approved_by' => $actorId,
                    'site_manager_approved_at' => $issueRequest->site_manager_approved_at ?? now(),
                    'site_manager_remarks' => $remarks,
                    'status' => MaterialIssueStatus::PendingOfficeAdminConfirmation->value,
                ]);

                app(ConstructionNotificationService::class)->notifyMaterialIssuanceStage($issueRequest->fresh(['site.project', 'requester']));
            }

            return;
        }

        if ($approvalRequest->status === ApprovalRequestStatus::Approved) {
            $issueRequest->update([
                'office_admin_confirmation_status' => 'approved',
                'office_admin_confirmed_by' => $actorId,
                'office_admin_confirmed_at' => $issueRequest->office_admin_confirmed_at ?? now(),
                'office_admin_remarks' => $remarks,
                'confirmation_receipt_number' => $issueRequest->confirmation_receipt_number ?: $this->documentNumberService->next(
                    'material_issue_confirmation',
                    scope: (string) $issueRequest->site_id,
                    prefix: 'MIC',
                ),
                'status' => MaterialIssueStatus::Confirmed->value,
            ]);

            app(ConstructionNotificationService::class)->notifyMaterialIssuanceStage($issueRequest->fresh(['site.project', 'requester']));

            return;
        }

        if ($approvalRequest->status === ApprovalRequestStatus::Rejected) {
            $latestAction = ApprovalAction::query()
                ->with('requestStep')
                ->where('approval_request_id', $approvalRequest->id)
                ->where('decision', ApprovalActionDecision::Rejected->value)
                ->latest('action_at')
                ->first();

            $stepOrder = (int) ($latestAction?->requestStep?->step_order ?? 0);

            if ($stepOrder === 1) {
                $issueRequest->update([
                    'site_manager_approval_status' => 'rejected',
                    'site_manager_approved_by' => $actorId,
                    'site_manager_approved_at' => now(),
                    'site_manager_remarks' => $remarks,
                    'status' => MaterialIssueStatus::SiteManagerRejected->value,
                ]);

                app(ConstructionNotificationService::class)->notifyMaterialIssuanceStage($issueRequest->fresh(['site.project', 'requester']));
            }

            return;
        }

        if (in_array($approvalRequest->status, [ApprovalRequestStatus::Returned, ApprovalRequestStatus::Cancelled], true)) {
            $issueRequest->update([
                'status' => MaterialIssueStatus::Draft->value,
            ]);

            app(ConstructionNotificationService::class)->notifyMaterialIssuanceStage($issueRequest->fresh(['site.project', 'requester']));
        }
    }
}
