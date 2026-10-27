<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\BaseFormRequest;

class ResetPasswordRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone'                 => 'required|exists:users,phone',
            'phone_code'            => 'required|exists:users,phone_code',
            'reset_token'           => 'required|string',
            'password'              => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required|string',
        ];
    }

    public function attributes(): array
    {
        return [
            'phone'                 => 'Phone',
            'phone_code'            => 'Phone Code',
            'password'              => 'Password',
            'password_confirmation' => 'Password confirmation',
        ];
    }

    public function messages(): array
    {
        return [
            'phone.exists'        => __('No account found with this phone number.'),
            'password.min'        => __('Password must be at least 8 characters.'),
            'password.confirmed'  => __('Password confirmation does not match.'),
        ];
    }
}
