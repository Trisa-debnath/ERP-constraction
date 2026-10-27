<?php

namespace App\Http\Requests\Backend\Attendance;

use App\Enums\AttendanceSource;
use App\Enums\AttendanceStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class StoreAttendanceRecordRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'site_id' => ['required', 'exists:sites,id'],
            'shift_id' => ['nullable', 'exists:attendance_shifts,id'],
            'attendance_date' => ['required', 'date'],
            'check_in_at' => ['nullable', 'date'],
            'check_out_at' => ['nullable', 'date', 'after:check_in_at'],
            'status' => ['required', Rule::in(AttendanceStatus::values())],
            'source' => ['required', Rule::in(AttendanceSource::values())],
            'check_in_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'check_in_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'check_out_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'check_out_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
