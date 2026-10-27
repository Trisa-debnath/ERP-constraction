<?php

namespace App\Http\Requests\Backend\Inventory;

use App\Enums\RecordStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class MaterialRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $materialId = $this->route('material')?->id;

        return [
            'material_code' => ['required', 'string', 'max:80', Rule::unique('materials', 'material_code')->ignore($materialId)],
            'material_name' => ['required', 'string', 'max:220'],
            'category_id' => ['nullable', 'integer', 'exists:material_categories,id'],
            'unit_id' => ['required', 'integer', 'exists:units_of_measure,id'],
            'default_reorder_level' => ['required', 'numeric', 'min:0'],
            'maximum_stock_level' => ['nullable', 'numeric', 'gte:default_reorder_level'],
            'purchase_cost' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(RecordStatus::values())],
        ];
    }
}
