<?php

namespace App\Http\Requests\Backend\Approvals;

use App\Http\Requests\BaseFormRequest;
use App\Models\ApprovalWorkflow;
use App\Modules\Approvals\Services\ApprovalApprovableLookupService;

class ApprovalRequestFormRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $workflow = ApprovalWorkflow::query()->find($this->input('workflow_id'));
        $recordRequired = $workflow && app(ApprovalApprovableLookupService::class)->isModelBacked($workflow->applies_to_type);

        return [
            'workflow_id' => ['required', 'integer', 'exists:approval_workflows,id'],
            'approvable_id' => [$recordRequired ? 'required' : 'nullable', 'integer'],
            'site_id' => ['nullable', 'integer', 'exists:sites,id'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'payload' => ['nullable', 'array'],
        ];
    }
}
