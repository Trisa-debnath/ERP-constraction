<?php

namespace App\Modules\HR\Services;

use App\Enums\RecordStatus;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\EmployeeSiteAssignment;
use App\Repositories\DepartmentRepository;
use App\Repositories\DesignationRepository;
use App\Repositories\EmployeeRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class HrMasterDataService
{
    public function createDepartment(array $data): Department
    {
        return DepartmentRepository::create($data);
    }

    public function updateDepartment(Department $department, array $data): Department
    {
        $department->update($data);

        return $department->fresh();
    }

    public function toggleDepartmentArchive(Department $department): Department
    {
        $department->update([
            'status' => $department->status === RecordStatus::Archived ? RecordStatus::Active : RecordStatus::Archived,
        ]);

        return $department->fresh();
    }

    public function createDesignation(array $data): Designation
    {
        return DesignationRepository::create($data);
    }

    public function updateDesignation(Designation $designation, array $data): Designation
    {
        $designation->update($data);

        return $designation->fresh('department');
    }

    public function toggleDesignationArchive(Designation $designation): Designation
    {
        $designation->update([
            'status' => $designation->status === RecordStatus::Archived ? RecordStatus::Active : RecordStatus::Archived,
        ]);

        return $designation->fresh('department');
    }

    public function createEmployee(array $data, int $actorId): Employee
    {
        return DB::transaction(function () use ($data, $actorId) {
            $employee = EmployeeRepository::create(array_merge($this->employeePayload($data), [
                'created_by' => $actorId,
            ]));

            $this->syncAssignments($employee, collect($data['assignments'] ?? []), $actorId);

            return $employee->fresh([
                'department',
                'designation.department',
                'user',
                'assignedSite.project',
                'siteAssignments.site.project',
                'siteAssignments.designation',
                'siteAssignments.assignedBy',
            ]);
        });
    }

    public function updateEmployee(Employee $employee, array $data, int $actorId): Employee
    {
        return DB::transaction(function () use ($employee, $data, $actorId) {
            $employee->update(array_merge($this->employeePayload($data), [
                'updated_by' => $actorId,
            ]));

            $this->syncAssignments($employee, collect($data['assignments'] ?? []), $actorId);

            return $employee->fresh([
                'department',
                'designation.department',
                'user',
                'assignedSite.project',
                'siteAssignments.site.project',
                'siteAssignments.designation',
                'siteAssignments.assignedBy',
            ]);
        });
    }

    public function updateEmployeeAssignments(Employee $employee, array $data, int $actorId): Employee
    {
        return DB::transaction(function () use ($employee, $data, $actorId) {
            $this->syncAssignments($employee, collect($data['assignments'] ?? []), $actorId, true);

            $employee->update([
                'updated_by' => $actorId,
            ]);

            return $employee->fresh([
                'department',
                'designation.department',
                'user',
                'assignedSite.project',
                'siteAssignments.site.project',
                'siteAssignments.designation',
                'siteAssignments.assignedBy',
            ]);
        });
    }

    public function toggleEmployeeArchive(Employee $employee, int $actorId): Employee
    {
        $employee->update([
            'status' => $employee->status === RecordStatus::Archived ? RecordStatus::Active : RecordStatus::Archived,
            'updated_by' => $actorId,
        ]);

        return $employee->fresh([
            'department',
            'designation.department',
            'assignedSite.project',
        ]);
    }

    private function employeePayload(array $data): array
    {
        return [
            'user_id' => $data['user_id'] ?? null,
            'employee_number' => $data['employee_number'],
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'designation_id' => $data['designation_id'] ?? null,
            'department_id' => $data['department_id'] ?? null,
            'hourly_rate' => $data['hourly_rate'],
            'daily_rate' => $data['daily_rate'],
            'monthly_salary' => $data['monthly_salary'],
            'address' => $data['address'] ?? null,
            'emergency_contact_name' => $data['emergency_contact_name'] ?? null,
            'emergency_contact_phone' => $data['emergency_contact_phone'] ?? null,
            'join_date' => $data['join_date'] ?? null,
            'leaving_date' => $data['leaving_date'] ?? null,
            'status' => $data['status'],
        ];
    }

    private function syncAssignments(Employee $employee, Collection $assignments, int $actorId, bool $pruneMissing = false): void
    {
        $normalized = $assignments
            ->map(fn (array $assignment): array => [
                'id' => $assignment['id'] ?? null,
                'site_id' => filled($assignment['site_id'] ?? null) ? (int) $assignment['site_id'] : null,
                'designation_id' => filled($assignment['designation_id'] ?? null) ? (int) $assignment['designation_id'] : null,
                'assigned_from' => $assignment['assigned_from'] ?? null,
                'assigned_to' => $assignment['assigned_to'] ?? null,
                'is_primary' => (bool) ($assignment['is_primary'] ?? false),
                'remarks' => $assignment['remarks'] ?? null,
            ])
            ->filter(fn (array $assignment): bool => filled($assignment['site_id']) && filled($assignment['assigned_from']))
            ->values();

        $this->ensureValidPrimaryAssignments($normalized);

        $keepIds = [];

        foreach ($normalized as $assignmentData) {
            $assignment = EmployeeSiteAssignment::query()->updateOrCreate(
                [
                    'id' => $assignmentData['id'],
                    'employee_id' => $employee->id,
                ],
                [
                    'site_id' => $assignmentData['site_id'],
                    'designation_id' => $assignmentData['designation_id'],
                    'assigned_from' => $assignmentData['assigned_from'],
                    'assigned_to' => $assignmentData['assigned_to'],
                    'is_primary' => $assignmentData['is_primary'],
                    'assigned_by' => $actorId,
                    'remarks' => $assignmentData['remarks'],
                ]
            );

            $keepIds[] = $assignment->id;
        }

        if ($pruneMissing) {
            $employee->siteAssignments()
                ->when(
                    count($keepIds) > 0,
                    fn ($query) => $query->whereNotIn('id', $keepIds),
                    fn ($query) => $query
                )
                ->delete();
        }

        $currentPrimaryAssignment = $employee->siteAssignments()
            ->where('is_primary', true)
            ->where('assigned_from', '<=', now()->toDateString())
            ->where(function ($query) {
                $query->whereNull('assigned_to')
                    ->orWhere('assigned_to', '>=', now()->toDateString());
            })
            ->latest('assigned_from')
            ->first();

        $employee->update([
            'assigned_site_id' => $currentPrimaryAssignment?->site_id,
        ]);
    }

    private function ensureValidPrimaryAssignments(Collection $assignments): void
    {
        $primaryAssignments = $assignments
            ->filter(fn (array $assignment): bool => $assignment['is_primary'])
            ->sortBy('assigned_from')
            ->values();

        for ($index = 0; $index < $primaryAssignments->count(); $index++) {
            $current = $primaryAssignments[$index];
            $currentStart = $current['assigned_from'];
            $currentEnd = $current['assigned_to'] ?? '9999-12-31';

            for ($compareIndex = $index + 1; $compareIndex < $primaryAssignments->count(); $compareIndex++) {
                $next = $primaryAssignments[$compareIndex];
                $nextStart = $next['assigned_from'];
                $nextEnd = $next['assigned_to'] ?? '9999-12-31';

                if ($currentStart <= $nextEnd && $nextStart <= $currentEnd) {
                    throw ValidationException::withMessages([
                        'assignments' => __('Primary site assignments cannot overlap.'),
                    ]);
                }
            }
        }
    }
}
