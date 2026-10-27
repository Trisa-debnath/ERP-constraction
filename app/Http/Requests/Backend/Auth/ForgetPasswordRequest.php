<?php

namespace App\Http\Requests\Backend\Auth;

use App\Http\Requests\BaseFormRequest;

class ForgetPasswordRequest extends BaseFormRequest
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
            'user_id'  => 'required|exists:users,id',
            'password' => 'required|confirmed|min:6|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'User is required.',
            'password.required' => 'Password is required.',
            'password.confirmed' => 'Password confirmation does not match.',
            'password.min'      => 'Password must be at least 6 characters.',
            'password.max'      => 'Password cannot exceed 20 characters.',
        ];
    }
}
