<?php

namespace App\Http\Requests\Backend\RestaurantCommission;

use App\Enums\CommissionStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class StoreRestaurantCommissionSettingRequest extends BaseFormRequest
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
            'commission_rate_percentage' => ['required', 'integer'],
            'status' => ['nullable', 'string', 'in.'.implode(','.CommissionStatus::getValues())],
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'restaurant_id' => 'Restaurant ID',
            'commission_rate_percentage' => 'Commission Rate Percentage',
            'status' => 'Status',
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

            'commission_rate_percentage.required' => __('This Field is required'),
            'commission_rate_percentage.integer' => __('This must be a number'),
        ];
    }
}
