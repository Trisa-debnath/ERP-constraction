<?php

namespace App\Http\Requests\Backend\RestaurantCuisine;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class UpdateRestaurantCuisineRequest extends BaseFormRequest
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
            'restaurant_id' => ['sometimes', 'exists:restaurants,id'],
            'cuisine_type_id' => ['sometimes', 'exists:cuisine_types,id']
        ];
    }
     /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'restaurant_id' => 'Restaurant ID',
            'cuisine_type_id' => 'Cuisine Type ID'
        ];
    }
     /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'restaurant_id.exists' => __('Restaurant ID does not exist'),
            'cuisine_type_id.exists' => __('Cuisine Type ID does not exist'),
        ];
    }
}
