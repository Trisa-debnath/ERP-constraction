<?php

namespace App\Http\Requests\Backend\Attendance;

use App\Enums\RecordStatus;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class AttendanceShiftRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $shiftId = $this->route('shift')?->id;

        return [
            'name' => ['required', 'string', 'max:120'],
            'code' => ['required', 'string', 'max:40', Rule::unique('attendance_shifts', 'code')->ignore($shiftId)],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'break_minutes' => ['nullable', 'integer', 'min:0', 'max:720'],
            'grace_minutes' => ['nullable', 'integer', 'min:0', 'max:180'],
            'status' => ['required', Rule::in(RecordStatus::values())],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
