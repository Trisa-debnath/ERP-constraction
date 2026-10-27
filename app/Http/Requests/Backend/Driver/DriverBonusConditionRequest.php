<?php

namespace App\Http\Requests\Backend\Driver;

use App\Http\Requests\BaseFormRequest;

class DriverBonusConditionRequest extends BaseFormRequest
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
     */
    public function rules(): array
    {
        return [
            'delivery_count' => 'required|integer|min:0',
            'min_rating' => 'required|numeric|between:0,5',
            'acceptance_rate' => 'required|numeric|min:0|max:100',
            'cancellation_rate' => 'required|numeric|min:0|max:100',
        ];
    }
       /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'delivery_count' => 'Delivery Count',
            'min_rating' => 'Minimum Rating',
            'acceptance_rate' => 'Acceptance Rate',
            'cancellation_rate' => 'Cancellation Rate',
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'delivery_count.required' => __('Delivery Count is required'),
            'delivery_count.integer' => __('Delivery Count must be an integer'),
            'delivery_count.min' => __('Delivery Count must be at least 0'),
            'min_rating.required' => __('Minimum Rating is required'),
            'min_rating.numeric' => __('Minimum Rating must be a number'),
            'min_rating.min' => __('Minimum Rating must be at least 0'),
            'acceptance_rate.required' => __('Acceptance Rate is required'),
            'acceptance_rate.numeric' => __('Acceptance Rate must be a number'),
            'acceptance_rate.min' => __('Acceptance Rate must be at least 0'),
            'cancellation_rate.required' => __('Cancellation Rate is required'),
            'cancellation_rate.numeric' => __('Cancellation Rate must be a number'),
            'cancellation_rate.min' => __('Cancellation Rate must be at least 0'),
        ];
    }
}
