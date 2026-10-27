<?php

namespace App\Modules\Approvals\Services;

use App\Enums\ApprovalRequestStatus;
use App\Enums\ApprovalStepApproverType;
use App\Models\ApprovalRequest;
use App\Models\ApprovalRequestStep;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class ApprovalEligibilityService
{
    public function canActOnCurrentStep(User $user, ApprovalRequest $approvalRequest): bool
    {
        if ($approvalRequest->currentStep === null) {
            return false;
        }

        if (! in_array($approvalRequest->status, [ApprovalRequestStatus::Submitted, ApprovalRequestStatus::InProgress], true)) {
            return false;
        }

        return $this->canActOnStep($user, $approvalRequest, $approvalRequest->currentStep);
    }

    public function canActOnStep(User $user, ApprovalRequest $approvalRequest, ApprovalRequestStep $step): bool
    {
        if ($user->isSuperAdministrator()) {
            return true;
        }

        $matchesApprover = match ($step->approver_type) {
            ApprovalStepApproverType::User => (int) $step->user_id === (int) $user->id,
            ApprovalStepApproverType::Role => $step->role?->name ? $user->hasRole($step->role->name) : false,
        };

        if (! $matchesApprover) {

            return false;
        }

        return true;
    }

    public function inboxQuery(User $user): Builder
    {
        return $this->visibleQuery($user, true)
            ->with(['workflow', 'site.project', 'creator', 'submitter', 'currentStep.role', 'currentStep.user',])
            ->whereIn('status', ['submitted', 'in_progress'])
            ->whereHas('currentStep');
    }

    public function visibleQuery(User $user, bool $currentOnly = false): Builder
    {
        $query = ApprovalRequest::query();

        if ($user->isSuperAdministrator()) {
            return $query;
        }

        return $query->where(function (Builder $builder) use ($user, $currentOnly) {
            $builder->where('created_by', $user->id)
                ->orWhere('submitted_by', $user->id)
                ->orWhereHas('actions', fn (Builder $actionQuery) => $actionQuery->where('action_by', $user->id))
                ->orWhereHas($currentOnly ? 'currentStep' : 'steps', function (Builder $stepQuery) use ($user) {
                    $this->applyStepVisibilityConstraints($stepQuery, $user);
                });
        });
    }

    private function applyStepVisibilityConstraints(Builder $query, User $user): void
    {
        $query->where(function (Builder $builder) use ($user) {
            $builder->where(function (Builder $namedUser) use ($user) {
                $namedUser->where('approver_type', ApprovalStepApproverType::User->value)
                    ->where('user_id', $user->id);
            })->orWhere(function (Builder $globalRole) use ($user) {
                $globalRole->where('approver_type', ApprovalStepApproverType::Role->value)
                    ->whereHas('role', fn (Builder $roleQuery) => $roleQuery->whereIn('name', $user->getRoleNames()->all()));
            });
        });
    }
}
