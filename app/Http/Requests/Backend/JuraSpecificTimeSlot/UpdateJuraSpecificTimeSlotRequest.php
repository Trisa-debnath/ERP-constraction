<?php

namespace App\Http\Requests\Backend\JuraSpecificTimeSlot;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Http\Requests\BaseFormRequest;

class UpdateJuraSpecificTimeSlotRequest extends BaseFormRequest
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
            'name'             => ['sometimes', 'string'],
            'type'             => ['sometimes', 'string', 'in:fixed,percentage'],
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
            'name'       => 'Name',
            'start_time' => 'Starting Date & Time',
            'end_time'   => 'End Date & Time',
            'percentage_value' => 'Percentage Value',
            'fixed_value'      => 'Fixed Value'
        ];
    }
    /**
     *validation message show
     */
    public function messages(): array
    {
        return [
            'name.required'          => __('Name field is required'),
            'start_time.date'        => __('Start Date & Time format is invalid'),
            'end_time.date'          => __('End Date & Time format is invalid'),
            'end_time.after'         => __('End Date & Time must be after Start Date & Time'),
            'percentage_value.max'   => __('Percentage Value not greater than 100'),
            
        ];
    }

}
