<?php

namespace App\Http\Requests\Backend\RestaurantPriceRange;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class StoreRestaurantPriceRangeRequest extends BaseFormRequest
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
            'restaurant_id' => ['required', 'exists:restaurants,id'],
            'price_range_id' => ['required', 'exists:price_ranges,id']
        ];
    }
     /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'restaurant_id' => 'Restaurant ID',
            'price_range_id' => 'Price Range ID'
        ];
    }
     /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'restaurant_id.required' => __('Restaurant ID is required'),
            'restaurant_id.exists' => __('Restaurant ID does not exist'),

            'price_range_id.required' => __('Price Range ID is required'),
            'price_range_id.exists' => __('Price Range ID does not exist'),

        ];
    }
}
