<?php

namespace App\Http\Requests\Backend\Attendance;

use App\Http\Requests\BaseFormRequest;

class AttendanceReportRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_id' => ['nullable', 'exists:employees,id'],
            'month' => ['nullable', 'date_format:Y-m'],
        ];
    }
}
