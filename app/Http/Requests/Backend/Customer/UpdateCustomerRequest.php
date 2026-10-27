<?php

namespace App\Http\Requests\Backend\Customer;

use App\Http\Requests\BaseFormRequest;

class UpdateCustomerRequest extends BaseFormRequest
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
        $customerId = (int) $this->route('customer');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email,' . $customerId],
            'phone_code' => ['required', 'string', 'max:10'],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone,' . $customerId],
            'password' => ['nullable', 'string', 'min:6'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'is_active' => ['required', 'boolean'],
            'addresses' => ['nullable', 'array'],
            'addresses.*.label' => ['nullable', 'string', 'max:100'],
            'addresses.*.address' => ['required_with:addresses', 'string', 'max:500'],
            'addresses.*.latitude' => ['nullable', 'string', 'max:50'],
            'addresses.*.longitude' => ['nullable', 'string', 'max:50'],
        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     */
    public function attributes(): array
    {
        return [
            'name' => 'Name',
            'email' => 'Email',
            'phone_code' => 'Phone Code',
            'phone' => 'Phone',
            'password' => 'Password',
            'profile_photo' => 'Profile Photo',
            'is_active' => 'Status',
        ];
    }
}
