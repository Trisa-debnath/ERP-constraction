<?php

namespace App\Modules\Attendance\Services;

use App\Enums\AttendanceStatus;
use App\Models\AttendanceRecord;
use App\Models\Employee;
use App\Repositories\AttendanceRecordRepository;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class AttendanceReportService
{
    public function build(array $filters, $user): array
    {
        $filters = $this->normalizeFilters($filters);
        $month = Carbon::createFromFormat('Y-m', $filters['month'])->startOfMonth();
        $days = $this->days($month);
        $employees = $this->employees($filters, $user);
        $records = $this->records($filters, $user);
        $summary = [
            'employees' => $employees->count(),
            'present' => 0,
            'late' => 0,
            'absent' => 0,
            'days_in_month' => $month->daysInMonth,
        ];

        $rows = $employees->map(function (Employee $employee) use ($days, $records, &$summary) {
            $employeeRecords = $records->get($employee->id, collect());
            $row = [
                'employee' => [
                    'name' => $employee->name,
                    'employee_number' => $employee->employee_number,
                    'designation' => $employee->designation?->name ?? __('No designation'),
                ],
            ];

            foreach ($days as $day) {
                $record = $employeeRecords->get($day['date']->toDateString());
                $cell = $this->statusCell($record, $day['date']);

                if ($cell['state'] === 'present') {
                    $summary['present']++;
                } elseif ($cell['state'] === 'late') {
                    $summary['late']++;
                } elseif ($cell['state'] === 'absent') {
                    $summary['absent']++;
                }

                $row['day_'.$day['day']] = $cell;
            }

            return (object) $row;
        })->values();

        return [
            'filters' => $filters,
            'month' => $month,
            'days' => $days,
            'rows' => $rows,
            'summary' => $summary,
        ];
    }

    public function exportData(array $filters, $user): array
    {
        $report = $this->build($filters, $user);
        $days = $report['days'];
        $rows = $report['rows'];

        return [
            'title' => 'Attendance Report - '.$report['month']->format('F Y'),
            'summary' => [
                'Employees' => $report['summary']['employees'],
                'Present' => $report['summary']['present'],
                'Late' => $report['summary']['late'],
                'Absent' => $report['summary']['absent'],
            ],
            'headings' => array_merge(
                ['Employee'],
                $days->map(fn (array $day) => $day['day'].' ('.$day['weekday_short'].')')->all()
            ),
            'rows' => $rows->map(function (object $row) use ($days) {
                return array_merge(
                    [$this->employeeExportLabel($row->employee)],
                    $days->map(fn (array $day) => $row->{'day_'.$day['day']}['label'])->all()
                );
            })->all(),
            'row_count' => $rows->count(),
        ];
    }

    public function tableRows(array $filters, $user): Collection
    {
        return $this->build($filters, $user)['rows'];
    }

    public function normalizeFilters(array $filters): array
    {
        $month = $filters['month'] ?? now()->format('Y-m');

        if (! is_string($month) || ! preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = now()->format('Y-m');
        }

        return [
            'month' => $month,
            'employee_id' => filled($filters['employee_id'] ?? null) ? (int) $filters['employee_id'] : null,
        ];
    }

    private function employees(array $filters, $user): Collection
    {
        return app(AttendanceService::class)
            ->accessibleEmployees($user)
            ->when(
                filled($filters['employee_id'] ?? null),
                fn (Collection $employees) => $employees->where('id', (int) $filters['employee_id'])
            )
            ->values();
    }

    private function records(array $filters, $user): Collection
    {
        $month = Carbon::createFromFormat('Y-m', $filters['month'])->startOfMonth();

        return AttendanceRecordRepository::accessibleQuery($user)
            ->whereBetween('attendance_date', [$month->copy()->startOfMonth()->toDateString(), $month->copy()->endOfMonth()->toDateString()])
            ->when(filled($filters['employee_id'] ?? null), fn ($builder) => $builder->where('employee_id', $filters['employee_id']))
            ->orderBy('employee_id')
            ->orderBy('attendance_date')
            ->get()
            ->groupBy('employee_id')
            ->map(fn (Collection $group) => $group->keyBy(fn (AttendanceRecord $record) => $record->attendance_date?->toDateString()));
    }

    private function days(Carbon $month): Collection
    {
        return collect(range(1, $month->daysInMonth))->map(function (int $day) use ($month) {
            $date = $month->copy()->day($day);

            return [
                'day' => $day,
                'date' => $date,
                'weekday_short' => $date->format('D'),
            ];
        });
    }

    private function statusCell(?AttendanceRecord $record, Carbon $date): array
    {
        if (! $record) {
            if ($date->isFuture()) {
                return [
                    'state' => 'future',
                    'label' => '—',
                ];
            }

            return [
                'state' => 'absent',
                'label' => __('Absent'),
                'icon' => 'fa-times',
            ];
        }

        $status = $record->status instanceof AttendanceStatus
            ? $record->status
            : AttendanceStatus::tryFrom((string) $record->status);

        return match ($status) {
            AttendanceStatus::Present => ['state' => 'present', 'label' => __('Present'), 'icon' => 'fa-check'],
            AttendanceStatus::Late => ['state' => 'late', 'label' => __('Late'), 'icon' => 'fa-exclamation-circle'],
            AttendanceStatus::Absent => ['state' => 'absent', 'label' => __('Absent'), 'icon' => 'fa-times'],
            AttendanceStatus::HalfDay => ['state' => 'half_day', 'label' => __('Half Day'), 'text' => 'HD'],
            AttendanceStatus::Leave => ['state' => 'leave', 'label' => __('Leave'), 'text' => 'L'],
            AttendanceStatus::Holiday => ['state' => 'holiday', 'label' => __('Holiday'), 'text' => 'H'],
            AttendanceStatus::Weekend => ['state' => 'weekend', 'label' => __('Weekend'), 'text' => 'W'],
            AttendanceStatus::OnDuty => ['state' => 'on_duty', 'label' => __('On Duty'), 'text' => 'OD'],
            default => ['state' => 'future', 'label' => '—'],
        };
    }

    private function employeeExportLabel(array $employee): string
    {
        return collect([
            $employee['name'] ?? null,
            $employee['employee_number'] ?? null,
            $employee['designation'] ?? null,
        ])->filter()->implode(' | ');
    }
}
