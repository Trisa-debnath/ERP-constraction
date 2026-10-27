<?php

namespace App\Http\Requests\Backend\RestaurantClosure;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class UpdateRestaurantClosureRequest extends BaseFormRequest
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
            'start_date' => ['sometimes', 'date'],
            'end_date' => ['sometimes', 'date', 'after:start_date'],
            'reason' => ['sometimes', 'string', 'max:255']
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
            'restaurant_id.exists' => __('Restaurant ID does not exist'),
            'start_date.date' => __('Start Date must be a valid date'),
            'end_date.date' => __('End Date must be a valid date'),
            'end_date.after' => __('End Date must be after Start Date'),
            'reason.max' => __('Reason must not exceed 255 characters'),
        ];
    }

}
