<?php

namespace App\Http\Requests\Backend\Campaign;

use App\Http\Requests\BaseFormRequest;

class UpdateCampaignRequest extends BaseFormRequest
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
     */
    public function rules(): array
    {
        return [
            'restaurant_id' => ['sometimes', 'exists:restaurants,id'],
            'package' => ['sometimes', 'in:Bronze,Silver,Gold'],
            'start_date' => ['sometimes', 'date'],
            'end_date' => ['sometimes', 'date', 'after:start_date'],
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'restaurant_id' => 'Restaurant ID',
            'package' => 'Package',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'restaurant_id.exists' => __('Restaurant ID does not exist'),
            'package.in' => __('Package must be one of: Bronze, Silver, Gold'),
            'start_date.date' => __('Start Date must be a valid date'),
            'end_date.date' => __('End Date must be a valid date'),
            'end_date.after' => __('End Date must be after Start Date'),
        ];
    }
}
