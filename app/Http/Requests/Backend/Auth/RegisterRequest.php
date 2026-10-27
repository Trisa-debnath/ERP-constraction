<?php

namespace App\Http\Requests\Backend\Auth;

use App\Http\Requests\BaseFormRequest;

class RegisterRequest extends BaseFormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email', 'email:rfc,dns'],
            'phone'    => ['required', 'string', 'max:20', 'regex:/^\+[1-9]\d{1,14}$/'],
            'password' => ['required', 'string', 'min:6'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The name field is required.',
            'email.required' => 'The email field is required.',
            'email.email' => 'The email must be a valid email address.',
            'phone.required' => 'The phone field is required.',
            'password.required' => 'The password field is required.',
            'name.max' => 'The name field must not exceed 255 characters.',
            'email.unique' => 'The email has already been taken.',
            'phone.max' => 'The phone field must not exceed 20 characters.',
            'phone.regex' => 'The phone number must be in E.164 format (e.g., +1234567890).',
            'password.min' => 'The password must be at least 6 characters.',
        ];
    }
}
