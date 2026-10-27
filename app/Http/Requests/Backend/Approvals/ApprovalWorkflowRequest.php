<?php

namespace App\Http\Requests\Backend\Approvals;

use App\Enums\ApprovalStepApproverType;
use App\Http\Requests\BaseFormRequest;
use App\Models\EquipmentMaintenanceRecord;
use App\Models\EquipmentMovement;
use App\Models\MaterialIssueRequest;
use App\Models\MaterialTransfer;
use App\Models\ProgressReport;
use App\Models\PurchaseReorderRequest;
use Illuminate\Validation\Rule;

class ApprovalWorkflowRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $workflowId = $this->route('workflow')?->id;

        return [
            'name' => ['required', 'string', 'max:180'],
            'code' => ['required', 'string', 'max:100', Rule::unique('approval_workflows', 'code')->ignore($workflowId)],
            'applies_to_type' => ['required', 'string', Rule::in([
                MaterialTransfer::class,
                MaterialIssueRequest::class,
                PurchaseReorderRequest::class,
                ProgressReport::class,
                EquipmentMovement::class,
                EquipmentMaintenanceRecord::class,
            ])],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'allow_self_approval' => ['nullable', 'boolean'],
            'steps' => ['required', 'array', 'min:1'],
            'steps.*.id' => ['nullable', 'integer', 'exists:approval_workflow_steps,id'],
            'steps.*.step_name' => ['nullable', 'string', 'max:180'],
            'steps.*.approver_type' => ['nullable', Rule::in(ApprovalStepApproverType::values())],
            'steps.*.role_id' => ['nullable', 'integer', 'exists:roles,id'],
            'steps.*.user_id' => ['nullable', 'integer', 'exists:users,id'],
            // 'steps.*.required_permission_id' => ['nullable', 'integer', 'exists:permissions,id'],
            'steps.*.is_mandatory' => ['nullable', 'boolean'],
            'steps.*.can_reject' => ['nullable', 'boolean'],
            'steps.*.can_return' => ['nullable', 'boolean'],
        ];
    }
}
