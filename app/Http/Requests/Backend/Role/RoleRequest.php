<?php

namespace App\Http\Requests\Backend\Role;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class RoleRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $roleId = $this->route('id') ?? $this->route('role');

        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('roles', 'name')
                    ->where(fn ($query) => $query->where('guard_name', 'web'))
                    ->ignore($roleId),
            ],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [
                'integer',
                Rule::exists('permissions', 'id')->where(fn ($query) => $query->where('guard_name', 'web')),
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Role name',
            'permissions' => 'Permissions',
            'permissions.*' => 'Permission',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('Role name is required'),
            'name.unique' => __('This role name already exists'),
            'permissions.array' => __('Permissions must be a valid list'),
            'permissions.*.exists' => __('One or more selected permissions are invalid'),
        ];
    }
}
