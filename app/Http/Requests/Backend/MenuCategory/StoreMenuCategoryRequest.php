<?php

namespace App\Http\Requests\Backend\MenuCategory;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class StoreMenuCategoryRequest extends BaseFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'restaurant_id' => ['nullable', 'exists:restaurants,id'],
            'name'          => ['required', 'string', 'max:255'],
            'description'   => ['nullable', 'string'],
            'sort_order'    => ['nullable', 'integer', 'min:0'],
            'is_active'     => ['nullable', 'boolean'],
            'is_system'     => ['nullable', 'boolean'],
        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'restaurant_id' => 'Restaurant ID',
            'name' => 'Name',
            'description' => 'Description',
            'sort_order' => 'Sort Order',
            'is_active' => 'Is Active',
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'restaurant_id.exists' => __('Restaurant ID does not exist'),
            'name.required' => __('Name is required.'),
            'name.string' => __('Name must be a string.'),
            'name.max' => __('Name must be less than 255 characters.'),
            'description.required' => __('Description is required'),
            'description.string' => __('Description must be a string.'),
            'sort_order.boolean' => __('Sort Order must be a boolean.'),
            'is_active.boolean' => __('Is Active must be a boolean.'),
        ];
    }
}
