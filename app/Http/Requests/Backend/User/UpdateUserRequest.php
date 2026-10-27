<?php

namespace App\Http\Requests\Backend\User;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends BaseFormRequest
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
        $user = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'min:8', 'max:20', 'unique:users,phone,'.($user->id ?? null)],
            'email' => ['required', 'email:rfc', 'max:255', 'unique:users,email,'.($user->id ?? null)],
            'password' => ['nullable', 'min:8', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['string', Rule::exists('roles', 'name')->where('guard_name', 'web')],
        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'name' => 'Name',
            'phone' => 'Phone',
            'email' => 'Email',
            'password' => 'Password',
            'roles' => 'Roles',
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     */
    public function messages(): array
    {
        return [
            'name.required' => __('The name field is required.'),
            'name.string' => __('The name must be a string.'),
            'name.max' => __('The name must be less than 150 characters.'),
            'phone.required' => __('The phone field is required.'),
            'phone.string' => __('The phone must be a string.'),
            'phone.min' => __('The phone must be at least 8 characters.'),
            'phone.max' => __('The phone must be less than 15 characters.'),
            'phone.unique' => __('The phone has already been taken.'),
            'email.email' => __('The email must be a valid email address.'),
            'email.max' => __('The email must be less than 255 characters.'),
            'email.unique' => __('The email has already been taken.'),
            'password.min' => __('The password must be at least 8 characters.'),
            'roles.required' => __('At least one role is required.'),
        ];
    }
}
