<?php

namespace App\Http\Requests\Backend\AdminEmployee;

use App\Enums\Roles;
use App\Http\Requests\BaseFormRequest;

class StoreAdminEmployeeRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $excludedRoles = [Roles::Customer->value, Roles::Driver->value, Roles::Restaurant->value];

        return [
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'      => ['required', 'string', 'min:6'],
            'role'          => ['required', 'string', 'exists:roles,name', function ($attr, $value, $fail) use ($excludedRoles) {
                if (in_array($value, $excludedRoles)) {
                    $fail(__('This role cannot be assigned here.'));
                }
            }],
            'is_active'     => ['nullable', 'boolean'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }
}
