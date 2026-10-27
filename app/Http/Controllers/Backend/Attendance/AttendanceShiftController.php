<?php

namespace App\Http\Controllers\Backend\Attendance;

use App\Enums\RecordStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Attendance\AttendanceShiftRequest;
use App\Models\AttendanceShift;
use App\Modules\Attendance\Services\AttendanceService;

class AttendanceShiftController extends Controller
{
    public function index()
    {
        return view('admin.attendance.shifts.index', [
            'shifts' => AttendanceShift::query()->withCount('attendanceRecords')->latest()->paginate(12),
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function create()
    {
        return view('admin.attendance.shifts.create', [
            'shift' => new AttendanceShift(['status' => RecordStatus::Active]),
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function store(AttendanceShiftRequest $request)
    {
        $shift = app(AttendanceService::class)->createShift($request->validated());

        activity()->causedBy($request->user())->performedOn($shift)->event('created')->log('Created attendance shift');

        return to_route('admin.attendance.shifts.index')->withSuccess(__('Attendance shift created successfully.'));
    }

    public function edit(AttendanceShift $shift)
    {
        return view('admin.attendance.shifts.edit', [
            'shift' => $shift,
            'statuses' => RecordStatus::options(),
        ]);
    }

    public function update(AttendanceShiftRequest $request, AttendanceShift $shift)
    {
        $shift = app(AttendanceService::class)->updateShift($shift, $request->validated());

        activity()->causedBy($request->user())->performedOn($shift)->event('updated')->log('Updated attendance shift');

        return to_route('admin.attendance.shifts.index')->withSuccess(__('Attendance shift updated successfully.'));
    }
}
