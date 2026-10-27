<?php

namespace App\Http\Controllers\Backend\Attendance;

use App\DataTables\AttendanceRecordDataTable;
use App\Enums\AttendanceSource;
use App\Enums\AttendanceStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Attendance\StoreAttendanceRecordRequest;
use App\Http\Requests\Backend\Attendance\UpdateAttendanceRecordRequest;
use App\Models\AttendanceRecord;
use App\Models\AttendanceShift;
use App\Modules\Attendance\Services\AttendanceService;
use App\Repositories\AttendanceRecordRepository;
use App\Repositories\SiteRepository;

class AttendanceRecordController extends Controller
{
    public function index(AttendanceRecordDataTable $dataTable)
    {
        $service = app(AttendanceService::class);

        return $dataTable->render('admin.attendance.records.index', [
            'sites' => SiteRepository::accessibleQuery(auth()->user())->orderBy('site_name')->get(),
            'employees' => $service->accessibleEmployees(auth()->user()),
            'shifts' => AttendanceShift::query()->orderBy('name')->get(),
            'statuses' => AttendanceStatus::options(),
            'sources' => AttendanceSource::options(),
        ]);
    }

    public function create()
    {
        return view('admin.attendance.records.create', $this->formData(new AttendanceRecord([
            'attendance_date' => now()->toDateString(),
            'status' => AttendanceStatus::Present,
            'source' => AttendanceSource::Manual,
        ])));
    }

    public function store(StoreAttendanceRecordRequest $request)
    {
        $record = app(AttendanceService::class)->createRecord($request->validated(), $request->user());

        activity()->causedBy($request->user())->performedOn($record)->event('created')->log('Created attendance record');

        return to_route('admin.attendance.records.show', $record)->withSuccess(__('Attendance record created successfully.'));
    }

    public function show(AttendanceRecord $record)
    {
        $record = AttendanceRecordRepository::accessibleFindOrFail(auth()->user(), $record->id);
        $record->load([
            'employee.department',
            'employee.designation',
            'site.project',
            'shift',
            'recorder',
            'editor',
            'correctionHistory.requester',
            'correctionHistory.approver',
        ]);

        return view('admin.attendance.records.show', [
            'record' => $record,
        ]);
    }

    public function edit(AttendanceRecord $record)
    {
        $record = AttendanceRecordRepository::accessibleFindOrFail(auth()->user(), $record->id);

        return view('admin.attendance.records.edit', $this->formData($record));
    }

    public function update(UpdateAttendanceRecordRequest $request, AttendanceRecord $record)
    {
        $record = AttendanceRecordRepository::accessibleFindOrFail($request->user(), $record->id);
        $record = app(AttendanceService::class)->updateRecord($record, $request->validated(), $request->user());

        activity()->causedBy($request->user())->performedOn($record)->event('updated')->log('Updated attendance record');

        return to_route('admin.attendance.records.show', $record)->withSuccess(__('Attendance correction saved successfully.'));
    }

    private function formData(AttendanceRecord $record): array
    {
        $service = app(AttendanceService::class);

        $record->loadMissing(['employee', 'site', 'shift']);

        return [
            'record' => $record,
            'employees' => $service->accessibleEmployees(auth()->user()),
            'sites' => SiteRepository::accessibleQuery(auth()->user())->orderBy('site_name')->get(),
            'shifts' => AttendanceShift::query()->orderBy('name')->get(),
            'statuses' => AttendanceStatus::options(),
            'sources' => AttendanceSource::options(),
        ];
    }
}
