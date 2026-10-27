<?php

namespace App\Http\Requests\Backend\Driver;

use App\Http\Requests\BaseFormRequest;

class PasswordResetRequest extends BaseFormRequest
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
            'password' => ['required', 'confirmed', 'min:6', 'max:20','confirmed'],
        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     *
     */
    public function attributes(): array
    {
        return [
            'password' => 'Password',
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     *
     */
    public function messages(): array
    {
        return [
            'password.required' => __('Password is required'),
            'password.confirmed' => __('Password does not match'),
            'password.min' => __('Password must be at least 6 characters'),
            'password.max' => __('Password must be at most 20 characters'),
            'password.confirmed' => __('Password does not match'),
        ];
    }
}
