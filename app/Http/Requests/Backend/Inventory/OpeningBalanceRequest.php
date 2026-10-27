<?php

namespace App\Http\Requests\Backend\Inventory;

use App\Http\Requests\BaseFormRequest;

class OpeningBalanceRequest extends BaseFormRequest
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
            'material_id' => ['required', 'integer', 'exists:materials,id'],
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'unit_cost' => ['nullable', 'numeric', 'min:0'],
            'reorder_level' => ['nullable', 'numeric', 'min:0'],
            'maximum_stock_level' => ['nullable', 'numeric', 'gte:reorder_level'],
            'reason' => ['nullable', 'string', 'max:255'],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
