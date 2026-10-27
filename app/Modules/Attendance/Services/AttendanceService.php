<?php

namespace App\Modules\Attendance\Services;

use App\Enums\AttendanceStatus;
use App\Enums\ConstructionRole;
use App\Enums\RecordStatus;
use App\Models\AttendanceChangeLog;
use App\Models\AttendanceRecord;
use App\Models\AttendanceShift;
use App\Models\Employee;
use App\Models\User;
use App\Repositories\AttendanceShiftRepository;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttendanceService
{
    public function createShift(array $data): AttendanceShift
    {
        return AttendanceShiftRepository::create($data);
    }

    public function updateShift(AttendanceShift $shift, array $data): AttendanceShift
    {
        $shift->update($data);

        return $shift->fresh();
    }

    public function createRecord(array $data, User $actor): AttendanceRecord
    {
        return DB::transaction(function () use ($data, $actor) {
            $employee = Employee::query()->findOrFail($data['employee_id']);

            $this->ensureSiteAssignment($employee, (int) $data['site_id'], $data['attendance_date']);
            $this->ensureNoDuplicate($employee->id, (int) $data['site_id'], $data['attendance_date']);

            $payload = $this->buildRecordPayload($data, $actor, false);

            return AttendanceRecord::query()->create($payload)->fresh([
                'employee.department',
                'employee.designation',
                'site.project',
                'shift',
                'recorder',
            ]);
        });
    }

    public function updateRecord(AttendanceRecord $record, array $data, User $actor): AttendanceRecord
    {
        return DB::transaction(function () use ($record, $data, $actor) {
            $employee = Employee::query()->findOrFail($data['employee_id']);

            $this->ensureSiteAssignment($employee, (int) $data['site_id'], $data['attendance_date']);
            $this->ensureNoDuplicate($employee->id, (int) $data['site_id'], $data['attendance_date'], $record->id);

            $oldValues = $this->historySnapshot($record);
            $payload = $this->buildRecordPayload($data, $actor, true);
            $payload['recorded_by'] = $record->recorded_by;

            $record->update($payload);

            AttendanceChangeLog::query()->create([
                'attendance_record_id' => $record->id,
                'requested_by' => $actor->id,
                'approved_by' => $actor->id,
                'old_values' => $oldValues,
                'new_values' => $this->historySnapshot($record->fresh()),
                'reason' => $data['correction_reason'],
                'requested_at' => now(),
                'approved_at' => now(),
                'changed_at' => now(),
            ]);

            return $record->fresh([
                'employee.department',
                'employee.designation',
                'site.project',
                'shift',
                'recorder',
                'editor',
                'correctionHistory.requester',
                'correctionHistory.approver',
            ]);
        });
    }

    public function accessibleEmployees(User $user)
    {
        if ($user->isSuperAdministrator() || $user->hasRole(ConstructionRole::HrAttendanceOfficer->value)) {
            return Employee::query()
                ->with(['assignedSite.project', 'designation', 'department'])
                ->where('status', RecordStatus::Active->value)
                ->orderBy('name')
                ->get();
        }

        return Employee::query()
            ->with(['assignedSite.project', 'designation', 'department'])
            ->where('status', RecordStatus::Active->value)
            ->whereHas('siteAssignments.site.siteAccesses', function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->where(function ($dateQuery) {
                        $dateQuery->whereNull('starts_at')
                            ->orWhere('starts_at', '<=', now()->toDateString());
                    })
                    ->where(function ($dateQuery) {
                        $dateQuery->whereNull('ends_at')
                            ->orWhere('ends_at', '>=', now()->toDateString());
                    });
            })
            ->orderBy('name')
            ->get();
    }

    private function buildRecordPayload(array $data, User $actor, bool $isUpdate): array
    {
        $checkIn = filled($data['check_in_at'] ?? null) ? Carbon::parse($data['check_in_at']) : null;
        $checkOut = filled($data['check_out_at'] ?? null) ? Carbon::parse($data['check_out_at']) : null;
        $shift = filled($data['shift_id'] ?? null) ? AttendanceShift::query()->find($data['shift_id']) : null;

        [$workingMinutes, $overtimeMinutes] = $this->calculateDurations(
            $checkIn,
            $checkOut,
            $shift,
            AttendanceStatus::from($data['status'])
        );

        return [
            'employee_id' => $data['employee_id'],
            'site_id' => $data['site_id'],
            'shift_id' => $data['shift_id'] ?? null,
            'attendance_date' => $data['attendance_date'],
            'check_in_at' => $checkIn,
            'check_out_at' => $checkOut,
            'check_in_latitude' => $data['check_in_latitude'] ?? null,
            'check_in_longitude' => $data['check_in_longitude'] ?? null,
            'check_out_latitude' => $data['check_out_latitude'] ?? null,
            'check_out_longitude' => $data['check_out_longitude'] ?? null,
            'status' => $data['status'],
            'working_minutes' => $workingMinutes,
            'overtime_minutes' => $overtimeMinutes,
            'source' => $data['source'],
            'recorded_by' => $isUpdate ? $actor->id : $actor->id,
            'edited_by' => $isUpdate ? $actor->id : null,
            'edit_reason' => $isUpdate ? $data['correction_reason'] : null,
            'remarks' => $data['remarks'] ?? null,
        ];
    }

    private function calculateDurations(?Carbon $checkIn, ?Carbon $checkOut, ?AttendanceShift $shift, AttendanceStatus $status): array
    {
        if (! $checkIn || ! $checkOut) {
            return [0, 0];
        }

        $worked = max(0, $checkIn->diffInMinutes($checkOut));
        $worked = max(0, $worked - (int) ($shift?->break_minutes ?? 0));

        $shiftMinutes = $shift ? $this->shiftDurationInMinutes($shift) : $worked;
        $overtimeMinutes = max(0, $worked - $shiftMinutes);

        if (in_array($status, [AttendanceStatus::Absent, AttendanceStatus::Leave, AttendanceStatus::Holiday, AttendanceStatus::Weekend], true)) {
            return [0, 0];
        }

        return [$worked, $overtimeMinutes];
    }

    private function shiftDurationInMinutes(AttendanceShift $shift): int
    {
        $start = Carbon::parse($shift->start_time);
        $end = Carbon::parse($shift->end_time);

        if ($end->lessThanOrEqualTo($start)) {
            $end->addDay();
        }

        return max(0, $start->diffInMinutes($end) - (int) $shift->break_minutes);
    }

    private function ensureSiteAssignment(Employee $employee, int $siteId, string $attendanceDate): void
    {
        $assigned = $employee->siteAssignments()
            ->where('site_id', $siteId)
            ->whereDate('assigned_from', '<=', $attendanceDate)
            ->where(function ($query) use ($attendanceDate) {
                $query->whereNull('assigned_to')
                    ->orWhereDate('assigned_to', '>=', $attendanceDate);
            })
            ->exists();

        if (! $assigned) {
            throw ValidationException::withMessages([
                'site_id' => __('The employee is not assigned to this site on the selected attendance date.'),
            ]);
        }
    }

    private function ensureNoDuplicate(int $employeeId, int $siteId, string $attendanceDate, ?int $ignoreId = null): void
    {
        $duplicate = AttendanceRecord::query()
            ->where('employee_id', $employeeId)
            ->where('site_id', $siteId)
            ->whereDate('attendance_date', $attendanceDate)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'attendance_date' => __('Attendance for this employee, site, and date already exists.'),
            ]);
        }
    }

    private function historySnapshot(AttendanceRecord $record): array
    {
        return [
            'employee_id' => $record->employee_id,
            'site_id' => $record->site_id,
            'shift_id' => $record->shift_id,
            'attendance_date' => optional($record->attendance_date)->toDateString(),
            'check_in_at' => optional($record->check_in_at)->toDateTimeString(),
            'check_out_at' => optional($record->check_out_at)->toDateTimeString(),
            'status' => $record->status?->value,
            'working_minutes' => $record->working_minutes,
            'overtime_minutes' => $record->overtime_minutes,
            'source' => $record->source?->value,
            'remarks' => $record->remarks,
            'edit_reason' => $record->edit_reason,
        ];
    }
}
