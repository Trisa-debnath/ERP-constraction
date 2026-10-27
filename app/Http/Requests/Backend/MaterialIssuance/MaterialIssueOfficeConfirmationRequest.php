<?php

namespace App\Http\Requests\Backend\MaterialIssuance;

use App\Http\Requests\BaseFormRequest;

class MaterialIssueOfficeConfirmationRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'remarks' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.material_issue_item_id' => ['nullable', 'integer', 'exists:material_issue_items,id'],
            'items.*.quantity_confirmed' => ['nullable', 'numeric', 'min:0'],
            'items.*.remarks' => ['nullable', 'string'],
        ];
    }
}
