<?php

namespace App\Http\Requests\Backend\MenuItemOption;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class StoreMenuItemOptionRequest extends BaseFormRequest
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
            'group_id' => ['required','exists:menu_item_groups,id'],
            'name' => ['required','string','max:255'],
            'additional_price' => ['required', 'numeric', 'min:0'],
            'is_available'     => ['nullable', 'boolean'],
        ];
    }
    /**
     * Attributes
     */
    public function attributes():array
    {
        return [
            'group_id' => 'Group Id',
            'name' => 'Name',
            'additional_price' => 'Additional Price',
            'is_active' => 'Status'
        ];

    }
    /**
     * Validation Message
     */
    public function messages():array
    {
        return [
            'group_id.required' => __('Menu Item Group Field is required'),
            'group_id.exists' => __('Menu Item Group id does not exists'),

            'name.required' => __('Name field is required'),
            'name.max' => __('Name Field within 255 character'),

            'additional_price.required' => __('Additional Price field is required'),
            'additional_price.integer' => __('Additional Price field Must be a number'),
        ];
    }
}
