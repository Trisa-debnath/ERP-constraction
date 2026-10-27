<?php

namespace App\Modules\Approvals\Services;

use App\Enums\ApprovalActionDecision;
use App\Enums\ApprovalRequestStatus;
use App\Enums\ApprovalRequestStepStatus;
use App\Models\ApprovalAction;
use App\Models\ApprovalRequest;
use App\Models\ApprovalRequestStep;
use App\Models\ApprovalWorkflow;
use App\Models\User;
use App\Modules\Approvals\Events\ApprovalRequestCompleted;
use App\Modules\Common\Documents\DocumentNumberService;
use App\Modules\Common\Exceptions\InvalidWorkflowTransitionException;
use App\Modules\Notifications\Services\ConstructionNotificationService;
use App\Repositories\ApprovalRequestRepository;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ApprovalRequestService
{
    public function __construct(
        private readonly DocumentNumberService $documentNumberService,
        private readonly ApprovalEligibilityService $approvalEligibilityService,
    ) {}

    public function create(array $data, int $actorId): ApprovalRequest
    {
        return DB::transaction(function () use ($data, $actorId) {
            $workflow = ApprovalWorkflow::query()->with('steps')->findOrFail($data['workflow_id']);
            $this->ensureWorkflowUsable($workflow);

            $request = ApprovalRequestRepository::create([
                'workflow_id' => $workflow->id,
                'request_number' => $this->reserveUniqueRequestNumber($workflow->id),
                'approvable_type' => $data['approvable_type'] ?? null,
                'approvable_id' => $data['approvable_id'] ?? null,
                'site_id' => $data['site_id'] ?? null,
                'title' => $data['title'],
                'summary' => $data['summary'] ?? null,
                'payload' => $data['payload'] ?? null,
                'status' => ApprovalRequestStatus::Draft->value,
                'created_by' => $actorId,
            ]);

            $this->seedRequestSteps($request, $workflow->steps);

            return $request->fresh(['workflow.steps', 'steps.role', 'steps.user', 'site', 'creator']);
        });
    }

    public function updateDraft(ApprovalRequest $approvalRequest, array $data): ApprovalRequest
    {
        if (! in_array($approvalRequest->status, [ApprovalRequestStatus::Draft, ApprovalRequestStatus::Returned], true)) {
            throw InvalidWorkflowTransitionException::fromState('approval_request_update', $approvalRequest->status->value, ApprovalRequestStatus::Draft->value);
        }

        $approvalRequest->update([
            'site_id' => $data['site_id'] ?? null,
            'title' => $data['title'],
            'summary' => $data['summary'] ?? null,
            'payload' => $data['payload'] ?? null,
        ]);

        return $approvalRequest->fresh(['workflow.steps', 'steps.role', 'steps.user', 'site', 'creator', 'submitter']);
    }

    public function submit(ApprovalRequest $approvalRequest, User $actor, ?HttpRequest $httpRequest = null): ApprovalRequest
    {
        return DB::transaction(function () use ($approvalRequest, $actor, $httpRequest) {
            $approvalRequest->refresh()->loadMissing(['workflow', 'steps', 'creator']);
            $wasDraft = $approvalRequest->status === ApprovalRequestStatus::Draft;

            if (! in_array($approvalRequest->status, [ApprovalRequestStatus::Draft, ApprovalRequestStatus::Returned], true)) {
                throw InvalidWorkflowTransitionException::fromState('approval_request_submit', $approvalRequest->status->value, ApprovalRequestStatus::Submitted->value);
            }

            $firstPendingStep = $approvalRequest->steps()
                ->whereIn('status', [ApprovalRequestStepStatus::Pending->value, ApprovalRequestStepStatus::Returned->value])
                ->orderBy('step_order')
                ->first();

            if ($firstPendingStep === null) {
                throw ValidationException::withMessages([
                    'workflow' => __('No pending approval steps are available for this request.'),
                ]);
            }

            $approvalRequest->steps()
                ->where('status', ApprovalRequestStepStatus::Returned->value)
                ->update([
                    'status' => ApprovalRequestStepStatus::Pending->value,
                    'acted_by' => null,
                    'acted_at' => null,
                    'remarks' => null,
                ]);

            $firstPendingStep->update([
                'status' => ApprovalRequestStepStatus::Current,
                'started_at' => now(),
            ]);

            $nextStatus = $wasDraft
                ? ApprovalRequestStatus::Submitted
                : ApprovalRequestStatus::InProgress;

            $approvalRequest->update([
                'current_step_order' => $firstPendingStep->step_order,
                'current_request_step_id' => $firstPendingStep->id,
                'status' => $nextStatus->value,
                'submitted_by' => $actor->id,
                'submitted_at' => $approvalRequest->submitted_at ?? now(),
            ]);

            $this->recordAction(
                $approvalRequest,
                null,
                null,
                $actor->id,
                $wasDraft ? ApprovalActionDecision::Submitted : ApprovalActionDecision::Resubmitted,
                null,
                $httpRequest
            );

            $approvalRequest = $approvalRequest->fresh(['workflow.steps', 'steps.role', 'steps.user', 'steps.actor', 'site', 'creator', 'submitter', 'currentStep']);

            app(ConstructionNotificationService::class)->notifyApprovalPending($approvalRequest);

            return $approvalRequest;
        });
    }

    public function approve(ApprovalRequest $approvalRequest, User $actor, ?string $remarks = null, ?HttpRequest $httpRequest = null): ApprovalRequest
    {
        return DB::transaction(function () use ($approvalRequest, $actor, $remarks, $httpRequest) {
            $approvalRequest = $this->lockAndLoad($approvalRequest);
            $currentStep = $this->guardCurrentStepAction($approvalRequest, $actor);

            if (! $actor->isSuperAdministrator() && ! $approvalRequest->workflow->allow_self_approval && (int) $approvalRequest->creator->id === (int) $actor->id) {
                throw ValidationException::withMessages([
                    'approval' => __('Self-approval is not allowed for this workflow.'),
                ]);
            }

            $currentStep->update([
                'status' => ApprovalRequestStepStatus::Approved,
                'acted_by' => $actor->id,
                'acted_at' => now(),
                'remarks' => $remarks,
            ]);

            $nextStep = $approvalRequest->steps()
                ->where('step_order', '>', $currentStep->step_order)
                ->orderBy('step_order')
                ->first();

            $this->recordAction($approvalRequest, $currentStep, $currentStep->workflowStep, $actor->id, ApprovalActionDecision::Approved, $remarks, $httpRequest);

            if ($nextStep) {
                $nextStep->update([
                    'status' => ApprovalRequestStepStatus::Current,
                    'started_at' => now(),
                ]);

                $approvalRequest->update([
                    'current_step_order' => $nextStep->step_order,
                    'current_request_step_id' => $nextStep->id,
                    'status' => ApprovalRequestStatus::InProgress->value,
                ]);
            } else {
                $approvalRequest->update([
                    'current_step_order' => null,
                    'current_request_step_id' => null,
                    'status' => ApprovalRequestStatus::Approved->value,
                    'completed_at' => now(),
                ]);

                event(new ApprovalRequestCompleted($approvalRequest->fresh()));
            }

            $approvalRequest = $approvalRequest->fresh(['workflow.steps', 'steps.role', 'steps.user', 'steps.actor', 'site', 'creator', 'submitter', 'currentStep', 'actions.actor']);

            if ($nextStep) {
                app(ConstructionNotificationService::class)->notifyApprovalPending($approvalRequest);
            } else {
                app(ConstructionNotificationService::class)->notifyApprovalCompleted($approvalRequest);
            }

            return $approvalRequest;
        });
    }

    public function reject(ApprovalRequest $approvalRequest, User $actor, string $remarks, ?HttpRequest $httpRequest = null): ApprovalRequest
    {
        return DB::transaction(function () use ($approvalRequest, $actor, $remarks, $httpRequest) {
            if (blank($remarks)) {
                throw ValidationException::withMessages([
                    'remarks' => __('Remarks are required when rejecting a request.'),
                ]);
            }

            $approvalRequest = $this->lockAndLoad($approvalRequest);
            $currentStep = $this->guardCurrentStepAction($approvalRequest, $actor);

            if (! $currentStep->can_reject) {
                throw ValidationException::withMessages([
                    'approval' => __('The current approval step cannot reject this request.'),
                ]);
            }

            $currentStep->update([
                'status' => ApprovalRequestStepStatus::Rejected,
                'acted_by' => $actor->id,
                'acted_at' => now(),
                'remarks' => $remarks,
            ]);

            $approvalRequest->steps()
                ->where('step_order', '>', $currentStep->step_order)
                ->whereIn('status', [ApprovalRequestStepStatus::Pending->value, ApprovalRequestStepStatus::Current->value])
                ->update(['status' => ApprovalRequestStepStatus::Cancelled->value]);

            $approvalRequest->update([
                'current_step_order' => null,
                'current_request_step_id' => null,
                'status' => ApprovalRequestStatus::Rejected->value,
                'completed_at' => now(),
            ]);

            $this->recordAction($approvalRequest, $currentStep, $currentStep->workflowStep, $actor->id, ApprovalActionDecision::Rejected, $remarks, $httpRequest);
            event(new ApprovalRequestCompleted($approvalRequest->fresh()));

            $approvalRequest = $approvalRequest->fresh(['workflow.steps', 'steps.role', 'steps.user', 'steps.actor', 'site', 'creator', 'submitter', 'currentStep', 'actions.actor']);
            app(ConstructionNotificationService::class)->notifyApprovalCompleted($approvalRequest);

            return $approvalRequest;
        });
    }

    public function returnForRevision(ApprovalRequest $approvalRequest, User $actor, string $remarks, ?HttpRequest $httpRequest = null): ApprovalRequest
    {
        return DB::transaction(function () use ($approvalRequest, $actor, $remarks, $httpRequest) {
            if (blank($remarks)) {
                throw ValidationException::withMessages([
                    'remarks' => __('Remarks are required when returning a request.'),
                ]);
            }

            $approvalRequest = $this->lockAndLoad($approvalRequest);
            $currentStep = $this->guardCurrentStepAction($approvalRequest, $actor);

            if (! $currentStep->can_return) {
                throw ValidationException::withMessages([
                    'approval' => __('The current approval step cannot return this request.'),
                ]);
            }

            $currentStep->update([
                'status' => ApprovalRequestStepStatus::Returned,
                'acted_by' => $actor->id,
                'acted_at' => now(),
                'remarks' => $remarks,
            ]);

            $approvalRequest->steps()
                ->where('step_order', '>', $currentStep->step_order)
                ->whereIn('status', [ApprovalRequestStepStatus::Pending->value, ApprovalRequestStepStatus::Current->value])
                ->update(['status' => ApprovalRequestStepStatus::Pending->value]);

            $approvalRequest->update([
                'current_step_order' => $currentStep->step_order,
                'current_request_step_id' => $currentStep->id,
                'status' => ApprovalRequestStatus::Returned->value,
            ]);

            $this->recordAction($approvalRequest, $currentStep, $currentStep->workflowStep, $actor->id, ApprovalActionDecision::Returned, $remarks, $httpRequest);

            $approvalRequest = $approvalRequest->fresh(['workflow.steps', 'steps.role', 'steps.user', 'steps.actor', 'site', 'creator', 'submitter', 'currentStep', 'actions.actor']);
            app(ConstructionNotificationService::class)->notifyApprovalCompleted($approvalRequest);

            return $approvalRequest;
        });
    }

    public function cancel(ApprovalRequest $approvalRequest, User $actor, ?string $remarks = null, ?HttpRequest $httpRequest = null): ApprovalRequest
    {
        return DB::transaction(function () use ($approvalRequest, $actor, $remarks, $httpRequest) {
            $approvalRequest = $this->lockAndLoad($approvalRequest);

            if ((int) $approvalRequest->created_by !== (int) $actor->id && ! $actor->isSuperAdministrator()) {
                throw ValidationException::withMessages([
                    'approval' => __('Only the requester or a super administrator can cancel this request.'),
                ]);
            }

            if ($approvalRequest->status->isTerminal()) {
                throw InvalidWorkflowTransitionException::fromState('approval_request_cancel', $approvalRequest->status->value, ApprovalRequestStatus::Cancelled->value);
            }

            $approvalRequest->steps()
                ->whereIn('status', [
                    ApprovalRequestStepStatus::Pending->value,
                    ApprovalRequestStepStatus::Current->value,
                    ApprovalRequestStepStatus::Returned->value,
                ])
                ->update(['status' => ApprovalRequestStepStatus::Cancelled->value]);

            $approvalRequest->update([
                'current_step_order' => null,
                'current_request_step_id' => null,
                'status' => ApprovalRequestStatus::Cancelled->value,
                'completed_at' => now(),
            ]);

            $this->recordAction($approvalRequest, null, null, $actor->id, ApprovalActionDecision::Cancelled, $remarks, $httpRequest);
            event(new ApprovalRequestCompleted($approvalRequest->fresh()));

            $approvalRequest = $approvalRequest->fresh(['workflow.steps', 'steps.role', 'steps.user', 'steps.actor', 'site', 'creator', 'submitter', 'currentStep', 'actions.actor']);
            app(ConstructionNotificationService::class)->notifyApprovalCompleted($approvalRequest);

            return $approvalRequest;
        });
    }

    private function ensureWorkflowUsable(ApprovalWorkflow $workflow): void
    {
        if (! $workflow->is_active) {
            throw ValidationException::withMessages([
                'workflow_id' => __('Inactive workflows cannot be used for new approval requests.'),
            ]);
        }

        if ($workflow->steps->isEmpty()) {
            throw ValidationException::withMessages([
                'workflow_id' => __('The selected workflow has no approval steps configured.'),
            ]);
        }
    }

    private function seedRequestSteps(ApprovalRequest $approvalRequest, Collection $workflowSteps): void
    {
        foreach ($workflowSteps as $workflowStep) {
            ApprovalRequestStep::create([
                'approval_request_id' => $approvalRequest->id,
                'workflow_step_id' => $workflowStep->id,
                'step_order' => $workflowStep->step_order,
                'step_name' => $workflowStep->step_name,
                'approver_type' => $workflowStep->approver_type->value,
                'role_id' => $workflowStep->role_id,
                'user_id' => $workflowStep->user_id,
                'required_permission_id' => $workflowStep->required_permission_id,
                'can_reject' => $workflowStep->can_reject,
                'can_return' => $workflowStep->can_return,
                'is_mandatory' => $workflowStep->is_mandatory,
                'status' => ApprovalRequestStepStatus::Pending->value,
            ]);
        }
    }

    private function lockAndLoad(ApprovalRequest $approvalRequest): ApprovalRequest
    {
        return ApprovalRequest::query()
            ->with(['workflow', 'creator', 'steps.workflowStep', 'steps.role', 'steps.user', 'currentStep.workflowStep', 'currentStep.role', 'currentStep.user'])
            ->lockForUpdate()
            ->findOrFail($approvalRequest->id);
    }

    private function guardCurrentStepAction(ApprovalRequest $approvalRequest, User $actor): ApprovalRequestStep
    {
        if (! in_array($approvalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)) {
            throw InvalidWorkflowTransitionException::fromState('approval_request_action', $approvalRequest->status->value, ApprovalRequestStatus::InProgress->value);
        }

        $currentStep = $approvalRequest->currentStep;

        if ($currentStep === null || $currentStep->status !== ApprovalRequestStepStatus::Current) {
            throw ValidationException::withMessages([
                'approval' => __('This request does not have an active approval step.'),
            ]);
        }

        if (! $this->approvalEligibilityService->canActOnStep($actor, $approvalRequest, $currentStep)) {
            throw ValidationException::withMessages([
                'approval' => __('You are not authorized to act on the current approval step.'),
            ]);
        }

        return $currentStep;
    }

    private function recordAction(
        ApprovalRequest $approvalRequest,
        ?ApprovalRequestStep $requestStep,
        $workflowStep,
        int $actorId,
        ApprovalActionDecision $decision,
        ?string $remarks,
        ?HttpRequest $httpRequest = null,
    ): ApprovalAction {
        return ApprovalAction::create([
            'approval_request_id' => $approvalRequest->id,
            'request_step_id' => $requestStep?->id,
            'workflow_step_id' => $workflowStep?->id,
            'action_by' => $actorId,
            'decision' => $decision->value,
            'remarks' => $remarks,
            'metadata' => [
                'request_status' => $approvalRequest->status->value,
                'step_order' => $requestStep?->step_order,
            ],
            'action_at' => now(),
            'ip_address' => $httpRequest?->ip(),
        ]);
    }

    private function nextRequestNumber(int $workflowId): string
    {
        return $this->documentNumberService->next(
            type: 'approval_request',
            scope: (string) $workflowId,
            prefix: 'APR',
        );
    }

    private function reserveUniqueRequestNumber(int $workflowId): string
    {
        $attempts = 0;

        do {
            $attempts++;
            $requestNumber = $this->nextRequestNumber($workflowId);
        } while (
            ApprovalRequest::query()->where('request_number', $requestNumber)->exists()
            && $attempts < 20
        );

        if (ApprovalRequest::query()->where('request_number', $requestNumber)->exists()) {
            throw ValidationException::withMessages([
                'workflow_id' => __('Unable to reserve a unique approval request number. Please try again.'),
            ]);
        }

        return $requestNumber;
    }
}
