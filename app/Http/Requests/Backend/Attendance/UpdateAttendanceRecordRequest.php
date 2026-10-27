<?php

namespace App\Http\Requests\Backend\Attendance;

class UpdateAttendanceRecordRequest extends StoreAttendanceRecordRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'correction_reason' => ['required', 'string', 'min:5'],
        ]);
    }
}
