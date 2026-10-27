<?php

namespace App\Http\Requests\Backend\SystemLog;

use App\Http\Requests\BaseFormRequest;

class UpdateSystemLogRequest extends BaseFormRequest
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
            'user_id' => ['sometimes', 'exists:users,id'],
            'action' => ['sometimes', 'string', 'max:255'],
            'ip' => ['sometimes', 'string', 'max:45'],
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'user_id' => 'User ID',
            'action' => 'Action',
            'ip' => 'IP',
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'user_id.exists' => __('User ID does not exist'),
            'action.string' => __('Action must be a string'),
            'action.max' => __('Action must be less than 255 characters'),
            'ip.string' => __('IP must be a string'),
            'ip.max' => __('IP must be less than 45 characters'),
        ];
    }
}
