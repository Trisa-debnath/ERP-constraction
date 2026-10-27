<?php

namespace App\Http\Requests\Backend\Purchasing;

use App\Http\Requests\BaseFormRequest;

class PurchaseReorderRequestFormRequest extends BaseFormRequest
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
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'required_date' => ['nullable', 'date'],
            'remarks' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.material_id' => ['nullable', 'integer', 'exists:materials,id'],
            'items.*.requested_quantity' => ['nullable', 'numeric', 'gt:0'],
            'items.*.estimated_unit_cost' => ['nullable', 'numeric', 'min:0'],
            'items.*.supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'items.*.remarks' => ['nullable', 'string'],
        ];
    }
}
