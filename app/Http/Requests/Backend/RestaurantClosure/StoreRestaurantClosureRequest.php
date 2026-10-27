<?php

namespace App\Http\Requests\Backend\RestaurantClosure;

use App\Http\Requests\BaseFormRequest;

class StoreRestaurantClosureRequest extends BaseFormRequest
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
            'restaurant_id' => ['required', 'exists:restaurants,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'reason' => ['required', 'string', 'max:255']
        ];
    }
    /**
     * Attribute
     */
    public function attributes(): array
    {
        return [
            'restaurant_id' => 'Restaurant ID',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'reason' => 'Reason'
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

            'start_date.required' => __('Start Date is required'),
            'start_date.date' => __('Start Date must be a valid date'),
            'end_date.required' => __('End Date is required'),
            'end_date.date' => __('End Date must be a valid date'),
            'end_date.after' => __('End Date must be after Start Date'),

            'reason.required' => __('Reason Field is Required'),
            'reason.max' => __('Reason must not exceed 255 characters'),
        ];
    }
}
