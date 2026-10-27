<?php

namespace App\Http\Requests\Backend\BlockedIp;

use App\Http\Requests\BaseFormRequest;

class UpdateBlockedIpRequest extends BaseFormRequest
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
            'ip' => ['sometimes', 'string', 'max:45'],
            'reason' => ['nullable', 'string', 'max:255'],
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'ip' => 'IP',
            'reason' => 'Reason',
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'ip.string' => __('IP must be a string'),
            'ip.max' => __('IP must be less than 45 characters'),
            'ip.unique' => __('IP already exists'),
            'reason.max' => __('Reason must not exceed 255 characters'),
        ];
    }
}
