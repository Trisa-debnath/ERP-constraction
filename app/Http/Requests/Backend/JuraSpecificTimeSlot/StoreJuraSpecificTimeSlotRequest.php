<?php

namespace App\Http\Requests\Backend\JuraSpecificTimeSlot;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class StoreJuraSpecificTimeSlotRequest extends BaseFormRequest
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
            'name'             => ['required', 'string'],
            'type'             => ['required', 'string', 'in:fixed,percentage'],
            'start_time'       => ['nullable', 'date'],
            'end_time'         => ['nullable', 'date', 'after:start_time'],
            'percentage_value' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'fixed_value'      => ['nullable', 'numeric', 'min:0'],
        ];
    }
    /**
     * Attributes
     */
    public function attributes(): array
    {
        return [
            'name'             => 'Name',
            'start_time'       => 'Starting Date & Time',
            'end_time'         => 'End Date & Time',
            'percentage_value' => 'Percentage Value',
            'fixed_value'      => 'Fixed Value'
        ];
    }
    /**
     *
     */
    public function messages(): array
    {
        return [
            'name.required' => __('Name is required'),
            'name.regex' => __('Name must be float'),

            'start_time.date'        => __('Start Date & Time format is invalid'),
            'end_time.date'          => __('End Date & Time format is invalid'),
            'end_time.after'         => __('End Date & Time must be after Start Date & Time'),

            'percentage_value.required' => __('Percentage Value is required'),
            'percentage_value.max' => __('Percentage Value not greater than 100'),

            'fixed_value.required' => __('Fixed Value is required'),
            'fixed_value.regex' => __('Fixed Value must be float'),
        ];
    }

}
