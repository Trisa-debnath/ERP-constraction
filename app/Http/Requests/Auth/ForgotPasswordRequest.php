<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\BaseFormRequest;

class ForgotPasswordRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone'      => 'required|exists:users,phone',
            'phone_code' => 'required|exists:users,phone_code',
        ];
    }

    public function attributes(): array
    {
        return [
            'phone'      => 'Phone',
            'phone_code' => 'Phone Code',
        ];
    }

    public function messages(): array
    {
        return [
            'phone.required'      => __('The phone field is required.'),
            'phone.exists'        => __('No account found with this phone number.'),
            'phone_code.required' => __('The phone code field is required.'),
            'phone_code.exists'   => __('The phone code does not exist.'),
        ];
    }
}
