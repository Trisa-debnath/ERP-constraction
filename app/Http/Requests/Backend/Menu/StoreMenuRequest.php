<?php

namespace App\Http\Requests\Backend\Menu;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class StoreMenuRequest extends BaseFormRequest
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
            'image'                             => ['nullable','image'],
            'restaurant_id'                     => ['nullable', 'exists:restaurants,id'],
            'category_id'                       => ['nullable', 'exists:menu_categories,id'],
            'cuisine_type_id'                   => ['nullable', 'exists:cuisine_types,id'],
            'name'                              => ['required', 'string', 'max:255'],
            'description'                       => ['nullable', 'string'],
            'price'                             => ['required', 'numeric', 'min:0'],
            'discount_price'                    => ['nullable', 'numeric', 'min:0'],
            'calories'                          => ['nullable', 'integer', 'min:0'],
            'preparation_time_minutes'          => ['nullable', 'integer', 'min:0'],
            'is_veg'                            => ['nullable', 'boolean'],
            'is_available'                      => ['nullable', 'boolean'],
            'is_system'                         => ['nullable', 'boolean'],
            'groups'                            => ['nullable', 'array'],
            'groups.*.name'                     => ['required_with:groups', 'string', 'max:255'],
            'groups.*.price'                    => ['nullable', 'numeric', 'min:0'],
            'groups.*.min_select'               => ['nullable', 'integer', 'min:0'],
            'groups.*.max_select'               => ['nullable', 'integer', 'min:0'],
            'groups.*.is_active'                => ['nullable', 'boolean'],
            'options'                                   => ['nullable', 'array'],
            'options.*.name'                            => ['required_with:options', 'string', 'max:255'],
            'options.*.additional_price'                => ['nullable', 'numeric', 'min:0'],
            'options.*.is_available'                    => ['nullable', 'boolean'],
            'options.*.addons'                          => ['nullable', 'array'],
            'options.*.addons.*.name'                   => ['required_with:options.*.addons', 'string', 'max:255'],
            'options.*.addons.*.additional_price'       => ['nullable', 'numeric', 'min:0'],
            'options.*.addons.*.is_available'           => ['nullable', 'boolean'],
        ];
    }
    /**
     * Validation Message Show
     */
    public function messages(): array
    {
        return [
            'image_id.image'                    => 'Image must be an Image',
            'restaurant_id.exists'              => 'The selected restaurant does not exist.',
            'category_id.exists'                => 'The selected category does not exist.',
            'cuisine_type_id.exists'            => 'The selected cuisine type does not exist.',
            'name.required'                     => 'Menu name is required.',
            'name.max'                          => 'Menu name may not exceed 255 characters.',
            'description.required'              => 'Description is required.',
            'price.required'                    => 'Price is required.',
            'price.numeric'                     => 'Price must be a valid number.',
            'discount_price.numeric'            => 'Discount price must be a valid number.',
            'calories.integer'                  => 'Calories must be an integer.',
            'preperation_time_minutes.integer'  => 'Preparation time must be an integer.',
        ];
    }
    /**
     * Attributes
     */
    public function attributes(): array
    {
        return [
            'image_id'                 => 'Menu image',
            'restaurant_id'            => 'Restaurant',
            'category_id'              => 'Category',
            'cuisine_type_id'          => 'Cuisine type',
            'name'                     => 'Menu name',
            'description'              => 'Description',
            'price'                    => 'Price',
            'discount_price'           => 'Discount price',
            'is_veg'                   => 'Vegetarian option',
            'is_available'             => 'Availability',
            'calories'                 => 'Calories',
            'preperation_time_minutes' => 'Preparation time (minutes)',
        ];
    }
}
