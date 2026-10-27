<?php

namespace App\Http\Requests\Backend\MarketingPackage;

use App\Http\Requests\BaseFormRequest;

class UpdateMarketingPackageRequest extends BaseFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    /**
     *  Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'price' => ['required', 'numeric', 'min:0'],
            'duration' => ['required', 'numeric', 'min:0'],
            'max_restaurants' => ['required', 'numeric', 'min:0'],
            'boast_multiplier' => ['required', 'numeric', 'min:0'],
            'features' => ['required', 'array', 'min:1'],
            'features.*' => ['required', 'string', 'max:255'],
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */

    public function attributes(): array
    {
        return [
            'max_restaurants' => 'max restaurants',
            'boast_multiplier' => 'boost multiplier',
            'features.*' => 'feature',
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'price.required' => __('Price is required'),
            'price.numeric' => __('Price must be a number'),
            'price.min' => __('Price must be at least 0'),
            'duration.required' => __('Duration is required'),
            'duration.numeric' => __('Duration must be a number'),
            'duration.min' => __('Duration must be at least 0'),
            'max_restaurants.required' => __('Max Restaurants is required'),
            'max_restaurants.numeric' => __('Max Restaurants must be a number'),
            'max_restaurants.min' => __('Max Restaurants must be at least 0'),
            'boast_multiplier.required' => __('Boost Multiplier is required'),
            'boast_multiplier.numeric' => __('Boost Multiplier must be a number'),
            'boast_multiplier.min' => __('Boost Multiplier must be at least 0'),
            'features.required' => __('Features is required'),
            'features.*.min' => __('Feature must be at least 1 character'),
            'features.*.max' => __('Feature must be less than 255 characters'),
            'features.*.required' => __('Feature is required'),
            'features.*.string' => __('Feature must be a string'),
        ];
    }
}
