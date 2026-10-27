<?php

namespace App\Http\Requests\Backend\HR;

use App\Enums\RecordStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $employeeId = $this->route('employee')?->id;

        return [
            'user_id' => ['nullable', 'exists:users,id', Rule::unique('employees', 'user_id')->ignore($employeeId)],
            'employee_number' => ['required', 'string', 'max:80', Rule::unique('employees', 'employee_number')->ignore($employeeId)],
            'name' => ['required', 'string', 'max:180'],
            'email' => ['nullable', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:50'],
            'designation_id' => ['nullable', 'exists:designations,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'hourly_rate' => ['required', 'numeric', 'min:0'],
            'daily_rate' => ['required', 'numeric', 'min:0'],
            'monthly_salary' => ['required', 'numeric', 'min:0'],
            'join_date' => ['nullable', 'date'],
            'leaving_date' => ['nullable', 'date', 'after_or_equal:join_date'],
            'status' => ['required', Rule::in(RecordStatus::values())],
            'emergency_contact_name' => ['nullable', 'string', 'max:180'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'assignments' => ['nullable', 'array'],
            'assignments.*.id' => ['nullable', 'integer', 'exists:employee_site_assignments,id'],
            'assignments.*.site_id' => ['nullable', 'integer', 'exists:sites,id'],
            'assignments.*.designation_id' => ['nullable', 'integer', 'exists:designations,id'],
            'assignments.*.assigned_from' => ['nullable', 'date'],
            'assignments.*.assigned_to' => ['nullable', 'date', 'after_or_equal:assignments.*.assigned_from'],
            'assignments.*.is_primary' => ['nullable', 'boolean'],
            'assignments.*.remarks' => ['nullable', 'string'],
        ];
    }
}
