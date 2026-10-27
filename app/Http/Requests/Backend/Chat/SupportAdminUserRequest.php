<?php

namespace App\Http\Requests\Backend\Chat;

use App\Http\Requests\BaseFormRequest;

class SupportAdminUserRequest extends BaseFormRequest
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
            'user_id' => ['required', 'exists:users,id'],
            'subject' => ['required', 'string', 'max:255'],
             'message' => 'required|string',
        ];
    }
    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'user_id' => 'User ID',
            'subject' => 'Subject',
        ];
    }
    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'user_id.required' => __('Customer ID is required'),
            'user_id.exists' => __('Customer ID does not exist'),
            'subject.required' => __('Subject is required'),
            'subject.string' => __('Subject must be a string'),
            'subject.max' => __('Subject must not exceed 255 characters'),
        ];
    }
}
