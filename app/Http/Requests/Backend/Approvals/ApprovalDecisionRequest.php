<?php

namespace App\Http\Requests\Backend\Approvals;

use App\Http\Requests\BaseFormRequest;

class ApprovalDecisionRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'remarks' => ['nullable', 'string'],
        ];
    }
}
