<?php

namespace App\Modules\Progress\Services;

use App\Enums\ApprovalRequestStatus;
use App\Enums\ProgressReportStatus;
use App\Models\ApprovalRequest;
use App\Models\ApprovalWorkflow;
use App\Models\ProgressReport;
use App\Models\User;
use App\Modules\Approvals\Services\ApprovalRequestService;
use Illuminate\Validation\ValidationException;

class ProgressReportApprovalService
{
    public function __construct(
        private readonly ApprovalRequestService $approvalRequestService,
        private readonly ProgressReportService $progressReportService,
    ) {}

    public function usesApprovalEngine(ProgressReport $report): bool
    {
        return $this->workflowQuery()->exists() || $report->approvalRequests()->exists();
    }

    public function submitForApproval(ProgressReport $report, User $actor): ?ApprovalRequest
    {
        $approvalRequest = $report->approvalRequests()->latest('id')->first();

        if ($approvalRequest && in_array($approvalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)) {
            return $approvalRequest;
        }

        if ($approvalRequest && $approvalRequest->status === ApprovalRequestStatus::Approved) {
            throw ValidationException::withMessages([
                'approval' => __('The linked approval request has already been approved. Create a revision before submitting again.'),
            ]);
        }

        if ($approvalRequest && $approvalRequest->status === ApprovalRequestStatus::Cancelled) {
            $approvalRequest = null;
        }

        if (! $approvalRequest) {
            $workflow = $this->workflowQuery()->first();

            if (! $workflow) {
                return null;
            }

            $approvalRequest = $this->approvalRequestService->create(
                $this->approvalPayload($report, $workflow),
                (int) $actor->id
            );
        } else {
            $approvalRequest = $this->approvalRequestService->updateDraft(
                $approvalRequest,
                $this->approvalPayload($report, $approvalRequest->workflow)
            );
        }

        return $this->approvalRequestService->submit($approvalRequest, $actor);
    }

    public function syncFromApprovalRequest(ApprovalRequest $approvalRequest, int $actorId, ?string $remarks = null): void
    {
        if ($approvalRequest->approvable_type !== ProgressReport::class || ! $approvalRequest->approvable_id) {
            return;
        }

        $report = ProgressReport::query()->find($approvalRequest->approvable_id);

        if (! $report) {
            return;
        }

        if (in_array($approvalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)
            && in_array($report->status, [ProgressReportStatus::Draft, ProgressReportStatus::Returned], true)) {
            $report = $this->progressReportService->submit($report, $actorId);
        }

        if ($approvalRequest->status === ApprovalRequestStatus::InProgress && $report->fresh()->status === ProgressReportStatus::Submitted) {
            $this->progressReportService->startReview($report->fresh(), $actorId);

            return;
        }

        if ($approvalRequest->status === ApprovalRequestStatus::Approved) {
            $report = $report->fresh();

            if ($report->status === ProgressReportStatus::Submitted) {
                $report = $this->progressReportService->startReview($report, $actorId);
            }

            if ($report->status === ProgressReportStatus::UnderReview) {
                $this->progressReportService->approve($report, $remarks, $actorId);
            }

            return;
        }

        if (in_array($approvalRequest->status, [ApprovalRequestStatus::Returned, ApprovalRequestStatus::Rejected, ApprovalRequestStatus::Cancelled], true)) {
            $report = $report->fresh();

            if (in_array($report->status, [ProgressReportStatus::Submitted, ProgressReportStatus::UnderReview], true)) {
                $this->progressReportService->returnForRevision(
                    $report,
                    $remarks ?: __('Approval workflow returned this report for revision.'),
                    $actorId
                );
            }
        }
    }

    private function workflowQuery()
    {
        return ApprovalWorkflow::query()
            ->where('applies_to_type', ProgressReport::class)
            ->where('is_active', true)
            ->orderBy('id');
    }

    private function approvalPayload(ProgressReport $report, ApprovalWorkflow $workflow): array
    {
        return [
            'workflow_id' => $workflow->id,
            'approvable_type' => ProgressReport::class,
            'approvable_id' => $report->id,
            'site_id' => $report->site_id,
            'title' => __('Progress Report Approval :number', ['number' => $report->report_number]),
            'summary' => $report->summary ?: $report->work_completed ?: __('Approval requested for progress report :number.', ['number' => $report->report_number]),
            'payload' => [
                'report_id' => $report->id,
                'report_number' => $report->report_number,
                'period_type' => $report->period_type?->value,
                'report_date' => $report->report_date?->toDateString(),
                'revision_number' => $report->revision_number,
                'progress_percentage' => $report->progress_percentage,
            ],
        ];
    }
}
