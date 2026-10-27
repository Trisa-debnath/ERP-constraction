<?php

namespace App\Http\Requests\Backend\Driver;

use App\Http\Requests\BaseFormRequest;

class DriverAutomatedRuleRequest extends BaseFormRequest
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
            // 'zones' => 'required|array|min:1',
            // 'zones.*' => 'exists:zones,id',
            'zone_id' => ['nullable', 'exists:zones,id'],
            'min_driver_per_zone' => ['required', 'regex:/^\d+$/'],
            'min_accept_rate' => ['required', 'numeric', 'between:0,100'],
            'max_cancle_rate' => ['required', 'numeric', 'between:0,100'],
            'min_rating' => ['required', 'numeric', 'between:0,5'],
            'max_delay' => ['required', 'numeric'],
            'inactivity_days' => ['required', 'numeric'],
            'warning_threshold' => ['required', 'regex:/^\d+$/'],
            'suspend_threshold' => ['required', 'regex:/^\d+$/'],
            'deactive_threshold' => ['required', 'regex:/^\d+$/'],
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            // 'zone' => 'Zone',
            'zone_id' => 'Zone',
            'min_driver_per_zone' => 'Min Driver Per Zone',
            'min_accept_rate' => 'Min Accept Rate',
            'max_cancle_rate' => 'Max Cancle Rate',
            'min_rating' => 'Min Rating',
            'max_delay' => 'Max Delay',
            'inactivity_days' => 'Inactivity Days',
            'warning_threshold' => 'Warning Threshold',
            'suspend_threshold' => 'Suspend Threshold',
            'deactive_threshold' => 'Deactive Threshold',
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            // 'zones.*.required' => __('Zone is required'),
            // 'zones.*.exists' => __('Zone does not exist'),
            'zone_id.required' => __('Zone is required'),
            'zone_id.exists' => __('Zone does not exist'),
            'min_driver_per_zone.required' => __('Min Driver Per Zone is required'),
            'min_driver_per_zone.numeric' => __('Min Driver Per Zone must be a number'),
            'min_accept_rate.required' => __('Min Accept Rate is required'),
            'min_accept_rate.numeric' => __('Min Accept Rate must be a number'),
            'max_cancle_rate.required' => __('Max Cancle Rate is required'),
            'max_cancle_rate.numeric' => __('Max Cancle Rate must be a number'),
            'min_rating.required' => __('Min Rating is required'),
            'min_rating.numeric' => __('Min Rating must be a number'),
            'max_delay.required' => __('Max Delay is required'),
            'max_delay.numeric' => __('Max Delay must be a number'),
            'inactivity_days.required' => __('Inactivity Days is required'),
            'inactivity_days.numeric' => __('Inactivity Days must be a number'),
            'warning_threshold.required' => __('Warning Threshold is required'),
            'warning_threshold.numeric' => __('Warning Threshold must be a number'),
            'suspend_threshold.required' => __('Suspend Threshold is required'),
            'suspend_threshold.numeric' => __('Suspend Threshold must be a number'),
            'deactive_threshold.required' => __('Deactive Threshold is required'),
            'deactive_threshold.numeric' => __('Deactive Threshold must be a number'),
        ];
    }
}
