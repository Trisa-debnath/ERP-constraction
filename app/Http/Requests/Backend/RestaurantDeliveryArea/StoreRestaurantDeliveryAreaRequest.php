<?php

namespace App\Http\Requests\Backend\RestaurantDeliveryArea;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class StoreRestaurantDeliveryAreaRequest extends BaseFormRequest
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
            'zone_id' => ['required', 'exists:zones,id'],
            'delivery_radius_km' => ['required', 'numeric', 'min:0'],
            'delivery_fee' => ['required', 'numeric', 'min:0'],
        ];
    }
    /**
     * Attribute
     */
    public function attributes()
    {
        return [
            'restaurant_id' => 'Restaurant Id',
            'zone_id' => 'Zone Id',
            'delivery_radius_km' => 'Delivery Radius in Kilometer',
            'delivery_fee' => 'Delivery Fee'
        ];
    }
    /**
     * validation message
     */
    public function messages(): array
    {
        return [
            'restaurant_id.required' => __('Restaurant ID is required'),
            'restaurant_id.exists' => __('Restaurant ID does not exist'),

            'zone_id.required' => __('Zone ID is required'),
            'zone_id.exists' => __('Zone ID does not exist'),

            'deliveru_radius_km.required' => __('Delivery Radius Field is required'),
            'deliveru_radius_km.integer' => __('This field must be a number'),

            'deliveru_fee.required' => __('Delivery fee is required'),
            'deliveru_fee.integer' => __('This field must be a number'),


        ];
    }
}
