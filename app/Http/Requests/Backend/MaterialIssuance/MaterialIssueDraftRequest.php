<?php

namespace App\Http\Requests\Backend\MaterialIssuance;

use App\Http\Requests\BaseFormRequest;

class MaterialIssueDraftRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_id' => ['required', 'integer', 'exists:sites,id'],
            'store_id' => ['required', 'integer', 'exists:site_stores,id'],
            'requested_for_employee_id' => ['nullable', 'integer', 'exists:employees,id'],
            'receiver_name' => ['nullable', 'string', 'max:180'],
            'purpose_of_use' => ['required', 'string'],
            'issue_date' => ['nullable', 'date'],
            'remarks' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.material_id' => ['nullable', 'integer', 'exists:materials,id'],
            'items.*.quantity_requested' => ['nullable', 'numeric', 'gt:0'],
            'items.*.remarks' => ['nullable', 'string'],
        ];
    }
}
