<?php

namespace App\Http\Requests\Backend\HR;

use App\Http\Requests\BaseFormRequest;

class UpdateEmployeeAssignmentsRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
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
