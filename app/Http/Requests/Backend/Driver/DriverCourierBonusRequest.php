<?php

namespace App\Http\Requests\Backend\Driver;

use App\Enums\DriverBonusPeriod;
use App\Enums\DriverBonusType;
use App\Http\Requests\BaseFormRequest;

class DriverCourierBonusRequest extends BaseFormRequest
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
            'bonus_type' => 'required|in:' . implode(',', DriverBonusType::getValues()),
            'target_deliveries' => 'required|integer|min:0',
            'bonus_amount' => 'required|numeric|min:0',
            'bonus_period' => 'required|in:'. implode(',', DriverBonusPeriod::getValues()),
            'status' => 'required|boolean',
            'zones' => 'nullable|array',
            'zones.*' => 'integer|exists:zones,id',
        ];
    }
       /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'bonus_type' => 'Bonus Type',
            'target_deliveries' => 'Target Deliveries',
            'bonus_amount' => 'Bonus Amount',
            'bonus_period' => 'Bonus Period',
            'status' => 'Status',
            'zones' => 'Zones',
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'bonus_type.required' => __('Bonus Type is required'),
            'bonus_type.in' => __('Bonus Type is invalid'),
            'target_deliveries.required' => __('Target Deliveries is required'),
            'target_deliveries.integer' => __('Target Deliveries must be an integer'),
            'target_deliveries.min' => __('Target Deliveries must be at least 0'),
            'bonus_amount.required' => __('Bonus Amount is required'),
            'bonus_amount.numeric' => __('Bonus Amount must be a number'),
            'bonus_amount.min' => __('Bonus Amount must be at least 0'),
            'bonus_period.required' => __('Bonus Period is required'),
            'bonus_period.in' => __('Bonus Period is invalid'),
            'status.required' => __('Status is required'),
            'status.boolean' => __('Status must be true or false'),
            'zones.array' => __('Zones must be an array'),
            'zones.*.integer' => __('Each zone must be an integer'),
            'zones.*.exists' => __('Each zone must exist'),
        ];
    }
}
