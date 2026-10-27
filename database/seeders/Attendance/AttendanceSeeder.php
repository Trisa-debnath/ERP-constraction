<?php

namespace Database\Seeders\Attendance;

use App\Enums\AttendanceSource;
use App\Enums\AttendanceStatus;
use App\Enums\RecordStatus;
use App\Models\AttendanceRecord;
use App\Models\AttendanceShift;
use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $dayShift = AttendanceShift::query()->updateOrCreate(
            ['code' => 'DAY'],
            [
                'name' => 'Day Shift',
                'start_time' => '08:00',
                'end_time' => '17:00',
                'break_minutes' => 60,
                'grace_minutes' => 15,
                'status' => RecordStatus::Active->value,
                'remarks' => 'Standard site operations shift.',
            ]
        );

        $nightShift = AttendanceShift::query()->updateOrCreate(
            ['code' => 'NIGHT'],
            [
                'name' => 'Night Shift',
                'start_time' => '20:00',
                'end_time' => '05:00',
                'break_minutes' => 60,
                'grace_minutes' => 10,
                'status' => RecordStatus::Active->value,
                'remarks' => 'Night supervision and access support.',
            ]
        );

        Employee::query()
            ->with(['siteAssignments' => fn ($query) => $query->orderByDesc('assigned_from')])
            ->whereHas('siteAssignments')
            ->limit(12)
            ->get()
            ->each(function (Employee $employee, int $index) use ($dayShift, $nightShift) {
                $assignment = $employee->siteAssignments->first();

                if (! $assignment) {
                    return;
                }

                foreach (range(1, 5) as $daysBack) {
                    $date = now()->subDays($daysBack)->toDateString();
                    $shift = $index % 4 === 0 ? $nightShift : $dayShift;
                    $status = match (true) {
                        $daysBack === 1 && $index % 5 === 0 => AttendanceStatus::Absent,
                        $daysBack === 2 && $index % 3 === 0 => AttendanceStatus::Late,
                        default => AttendanceStatus::Present,
                    };

                    $checkIn = $status === AttendanceStatus::Absent
                        ? null
                        : Carbon::parse($date.' '.($shift->code === 'NIGHT' ? '20:05:00' : '08:05:00'));

                    $checkOut = $status === AttendanceStatus::Absent
                        ? null
                        : ($shift->code === 'NIGHT'
                            ? Carbon::parse($date.' 20:05:00')->addHours(9)
                            : Carbon::parse($date.' 08:05:00')->addHours(9));

                    AttendanceRecord::query()->updateOrCreate(
                        [
                            'employee_id' => $employee->id,
                            'site_id' => $assignment->site_id,
                            'attendance_date' => $date,
                        ],
                        [
                            'shift_id' => $shift->id,
                            'check_in_at' => $checkIn,
                            'check_out_at' => $checkOut,
                            'status' => $status->value,
                            'working_minutes' => $status === AttendanceStatus::Absent ? 0 : 480,
                            'overtime_minutes' => $status === AttendanceStatus::Present ? 60 : 0,
                            'source' => $index % 2 === 0 ? AttendanceSource::Biometric->value : AttendanceSource::Manual->value,
                            'recorded_by' => $employee->user_id,
                            'remarks' => 'Seeded attendance sample',
                        ]
                    );
                }
            });
    }
}
