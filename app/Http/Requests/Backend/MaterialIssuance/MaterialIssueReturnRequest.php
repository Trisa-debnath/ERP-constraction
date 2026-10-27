<?php

namespace App\Http\Requests\Backend\MaterialIssuance;

use App\Http\Requests\BaseFormRequest;

class MaterialIssueReturnRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'return_date' => ['required', 'date'],
            'remarks' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.material_issue_item_id' => ['nullable', 'integer', 'exists:material_issue_items,id'],
            'items.*.quantity_returned' => ['nullable', 'numeric', 'min:0'],
            'items.*.remarks' => ['nullable', 'string'],
        ];
    }
}
