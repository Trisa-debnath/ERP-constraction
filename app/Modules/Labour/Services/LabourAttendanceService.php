<?php

namespace App\Modules\Labour\Services;

use App\Models\LabourAttendance;
use App\Models\User;

class LabourAttendanceService
{
    /**
     * Record (or update) a single labour attendance for a day.
     */
    public function record(array $data, User $actor): LabourAttendance
    {
        return LabourAttendance::updateOrCreate(
            [
                'labour_id' => $data['labour_id'],
                'work_date' => $data['work_date'],
            ],
            [
                'site_id' => $data['site_id'],
                'present' => (bool) ($data['present'] ?? true),
                'day_value' => $data['day_value'] ?? 1,
                'recorded_by' => $actor->id,
            ]
        );
    }
}
