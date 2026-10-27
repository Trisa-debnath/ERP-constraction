<?php

namespace App\Http\Requests\Backend\CuisineType;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class UpdateCuisineTypeRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $cuisineType = $this->route('cuisineType');
        $cuisineTypeId = is_object($cuisineType) ? $cuisineType->id : $cuisineType;

        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('cuisine_types', 'name')->ignore($cuisineTypeId),
            ],
            'icon_id' => ['nullable', 'mimes:' . (config('setting.image_mime_types') ?: 'jpeg,jpg,png,gif,webp,heic'), 'max:' . (config('setting.image_max_size') ?: 2048)],
            'remove_icon_id' => ['nullable', 'boolean'],
            'is_active' => ['sometimes','boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Name',
            'icon_id' => 'Icon',
            'remove_icon_id' => 'Remove icon',
            'is_active' => 'Status',
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => __('Name must be unique'),
            'name.string' => __('Name must be a string'),
            'name.max' => __('Name must be less than 100 characters'),
            'icon_id.mimes' => __('Icon must be a valid image file'),
            'icon_id.max' => __('Icon must not exceed the maximum allowed size'),
            'remove_icon_id.boolean' => __('Remove icon flag must be a boolean value'),
            'is_active.boolean' => __('Status must be a boolean value'),
        ];
    }
}
