<?php

namespace App\Http\Requests\Backend\CuisineType;

use App\Http\Requests\BaseFormRequest;

class StoreCuisineTypeRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100|unique:cuisine_types,name',
            'icon_id' => ['nullable', 'mimes:' . (config('setting.image_mime_types') ?: 'jpeg,jpg,png,gif,webp,heic'), 'max:' . (config('setting.image_max_size') ?: 2048)],
            'is_active' => 'nullable|boolean',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Name',
            'icon_id' => 'Icon',
            'is_active' => 'Status',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('Name is required'),
            'name.string' => __('Name must be a string'),
            'name.max' => __('Name must be less than 100 characters'),
            'name.unique' => __('This cuisine type name already exists'),
            'icon_id.mimes' => __('Icon must be a valid image file'),
            'icon_id.max' => __('Icon must not exceed the maximum allowed size'),
            'is_active.boolean' => __('Status must be a boolean value'),
        ];
    }
}
