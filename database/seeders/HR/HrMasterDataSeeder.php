<?php

namespace Database\Seeders\HR;

use App\Enums\RecordStatus;
use App\Models\Department;
use App\Models\Designation;
use Illuminate\Database\Seeder;

class HrMasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name' => 'Human Resources', 'code' => 'HR', 'description' => 'HR operations and staff administration.'],
            ['name' => 'Engineering', 'code' => 'ENG', 'description' => 'Project engineering and technical oversight.'],
            ['name' => 'Procurement', 'code' => 'PROC', 'description' => 'Material sourcing and supplier coordination.'],
        ];

        foreach ($departments as $departmentData) {
            $department = Department::query()->firstOrCreate(
                ['code' => $departmentData['code']],
                array_merge($departmentData, ['status' => RecordStatus::Active->value])
            );

            foreach ($this->designationMap()[$department->code] ?? [] as $designation) {
                Designation::query()->firstOrCreate(
                    ['department_id' => $department->id, 'code' => $designation['code']],
                    array_merge($designation, ['status' => RecordStatus::Active->value])
                );
            }
        }
    }

    private function designationMap(): array
    {
        return [
            'HR' => [
                ['name' => 'HR Officer', 'code' => 'HR-OFC', 'description' => 'Handles employee records and attendance.'],
            ],
            'ENG' => [
                ['name' => 'Site Engineer', 'code' => 'SITE-ENG', 'description' => 'Oversees field engineering activities.'],
                ['name' => 'Supervisor', 'code' => 'SUP', 'description' => 'Coordinates daily site execution.'],
            ],
            'PROC' => [
                ['name' => 'Procurement Executive', 'code' => 'PROC-EXEC', 'description' => 'Handles supplier and purchasing coordination.'],
            ],
        ];
    }
}
