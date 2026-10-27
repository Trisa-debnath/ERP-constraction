<?php

namespace App\Http\Requests\Backend\MaterialIssuance;

use App\Http\Requests\BaseFormRequest;

class MaterialIssueRejectRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'remarks' => ['required', 'string'],
        ];
    }
}
