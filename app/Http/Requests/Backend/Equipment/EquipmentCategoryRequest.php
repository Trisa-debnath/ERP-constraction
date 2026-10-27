<?php

namespace App\Http\Requests\Backend\Equipment;

use App\Enums\RecordStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class EquipmentCategoryRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->route('category')?->id;

        return [
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:60', Rule::unique('equipment_categories', 'code')->ignore($categoryId)],
            'description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in(RecordStatus::values())],
        ];
    }
}
