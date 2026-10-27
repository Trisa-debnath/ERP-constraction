<?php

namespace App\Http\Requests\Backend\MaterialIssuance;

use App\Http\Requests\BaseFormRequest;

class MaterialIssuePostRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'receiver_name' => ['required', 'string', 'max:180'],
            'receiver_employee_id' => ['nullable', 'integer', 'exists:employees,id'],
            'issue_date' => ['required', 'date'],
            'remarks' => ['nullable', 'string'],
            'receiver_signature' => ['nullable', 'file', 'max:4096'],
            'signature_folder_id' => ['nullable', 'integer', 'exists:media_folders,id'],
            'signature_category_id' => ['nullable', 'integer', 'exists:media_categories,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.material_issue_item_id' => ['nullable', 'integer', 'exists:material_issue_items,id'],
            'items.*.quantity_issued' => ['nullable', 'numeric', 'min:0'],
            'items.*.remarks' => ['nullable', 'string'],
        ];
    }
}
