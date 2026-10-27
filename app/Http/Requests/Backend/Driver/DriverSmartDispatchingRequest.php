<?php

namespace App\Http\Requests\Backend\Driver;

use App\Http\Requests\BaseFormRequest;

class DriverSmartDispatchingRequest extends BaseFormRequest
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
            'maximum_distance' => 'required|numeric',
            'reassign_time_sec' => 'required|numeric',
            'max_attempts' => 'required|regex:/^\d+$/',
            'dispatch_priority' => ['required', 'string', 'in:' . implode(',', \App\Enums\DispatchPriority::getValues())],
            'auto_dispatched' => 'sometimes|boolean',
            'balance_orders' => 'sometimes|boolean',
            'prioritize_top_performers' => 'sometimes|boolean',
        ];
    }
       /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'maximum_distance' => 'Maximum Distance',
            'reassign_time_sec' => 'Reassign Time (sec)',
            'max_attempts' => 'Max Attempts',
            'dispatch_priority' => 'Dispatch Priority',
            'auto_dispatched' => 'Auto Dispatched',
            'balance_orders' => 'Balance Orders',
            'prioritize_top_performers' => 'Prioritize Top Performers',
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'maximum_distance.required' => __('Maximum Distance is required'),
            'maximum_distance.numeric' => __('Maximum Distance must be a number'),
            'reassign_time_sec.required' => __('Reassign Time (sec) is required'),
            'reassign_time_sec.numeric' => __('Reassign Time (sec) must be a number'),
            'max_attempts.required' => __('Max Attempts is required'),
            'max_attempts.regex' => __('Max Attempts must be an integer'),
            'dispatch_priority.required' => __('Dispatch Priority is required'),
            'dispatch_priority.string' => __('Dispatch Priority must be a string'),
            'dispatch_priority.in' => __('Dispatch Priority must be one of: :values'),
            'auto_dispatched.boolean' => __('Auto Dispatched must be true or false'),
            'balance_orders.boolean' => __('Balance Orders must be true or false'),
            'prioritize_top_performers.boolean' => __('Prioritize Top Performers must be true or false'),
        ];
    }
}
