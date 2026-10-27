<?php

namespace App\Modules\Approvals\Services;

use App\Enums\ApprovalStepApproverType;
use App\Models\ApprovalWorkflow;
use App\Models\ApprovalWorkflowStep;
use App\Repositories\ApprovalWorkflowRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ApprovalWorkflowService
{
    public function create(array $data): ApprovalWorkflow
    {
        return DB::transaction(function () use ($data) {
            $workflow = ApprovalWorkflowRepository::create($this->workflowPayload($data));
            $this->syncSteps($workflow, collect($data['steps'] ?? []));

            return $workflow->fresh(['steps.role', 'steps.user', 'steps.requiredPermission']);
        });
    }

    public function update(ApprovalWorkflow $workflow, array $data): ApprovalWorkflow
    {
        return DB::transaction(function () use ($workflow, $data) {
            $workflow->update($this->workflowPayload($data));
            $this->syncSteps($workflow, collect($data['steps'] ?? []));

            return $workflow->fresh(['steps.role', 'steps.user', 'steps.requiredPermission']);
        });
    }

    private function workflowPayload(array $data): array
    {
        return [
            'name' => $data['name'],
            'code' => $data['code'],
            'applies_to_type' => $data['applies_to_type'],
            'description' => $data['description'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? true),
            'allow_self_approval' => (bool) ($data['allow_self_approval'] ?? false),
        ];
    }

    private function syncSteps(ApprovalWorkflow $workflow, Collection $steps): void
    {
        $normalizedSteps = $steps
            ->map(function (array $step, int $index): array {
                $approverType = ApprovalStepApproverType::from((string) ($step['approver_type'] ?? ApprovalStepApproverType::Role->value));

                return [
                    'id' => $step['id'] ?? null,
                    'step_order' => $index + 1,
                    'step_name' => $step['step_name'] ?? null,
                    'approver_type' => $approverType,
                    'role_id' => filled($step['role_id'] ?? null) ? (int) $step['role_id'] : null,
                    'user_id' => filled($step['user_id'] ?? null) ? (int) $step['user_id'] : null,
                    'required_permission_id' => filled($step['required_permission_id'] ?? null) ? (int) $step['required_permission_id'] : null,
                    'is_mandatory' => (bool) ($step['is_mandatory'] ?? true),
                    'can_reject' => (bool) ($step['can_reject'] ?? true),
                    'can_return' => (bool) ($step['can_return'] ?? false),
                ];
            })
            ->filter(fn (array $step): bool => filled($step['step_name']))
            ->values();

        if ($normalizedSteps->isEmpty()) {
            throw ValidationException::withMessages([
                'steps' => __('At least one workflow step is required.'),
            ]);
        }

        foreach ($normalizedSteps as $step) {
            $this->validateApproverTarget($step);
            ApprovalWorkflowStep::query()->updateOrCreate(
                [
                    'id' => $step['id'],
                    'workflow_id' => $workflow->id,
                ],
                [
                    'step_order' => $step['step_order'],
                    'step_name' => $step['step_name'],
                    'approver_type' => $step['approver_type']->value,
                    'role_id' => $step['role_id'],
                    'user_id' => $step['user_id'],
                    'required_permission_id' => $step['required_permission_id'],
                    'is_mandatory' => $step['is_mandatory'],
                    'can_reject' => $step['can_reject'],
                    'can_return' => $step['can_return'],
                ]
            );
        }

        $workflow->steps()->whereNotIn('step_order', $normalizedSteps->pluck('step_order')->all())->delete();
    }

    private function validateApproverTarget(array $step): void
    {
        if ($step['approver_type'] === ApprovalStepApproverType::Role && ! $step['role_id']) {
            throw ValidationException::withMessages([
                'steps' => __('Role-based workflow steps require a role selection.'),
            ]);
        }

        if ($step['approver_type'] === ApprovalStepApproverType::User && ! $step['user_id']) {
            throw ValidationException::withMessages([
                'steps' => __('Named-user workflow steps require a user selection.'),
            ]);
        }
    }
}
