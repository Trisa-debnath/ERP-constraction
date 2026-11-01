<?php

namespace Database\Seeders\Demo;

use App\Enums\ConstructionRole;
use App\Enums\ProjectStatus;
use App\Enums\RecordStatus;
use App\Models\ApprovalRequest;
use App\Models\ApprovalWorkflow;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\EmployeeSiteAssignment;
use App\Models\Project;
use App\Models\Site;
use App\Models\SiteManagerAssignment;
use App\Models\SiteStatusHistory;
use App\Models\SiteStore;
use App\Models\User;
use App\Models\UserSiteAccess;
use App\Modules\Approvals\Services\ApprovalRequestService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;

class ConstructionDemoSeeder extends Seeder
{
    public function run(): void
    {
        $users = $this->seedUsers();
        $departments = $this->seedDepartmentsAndDesignations();
        $projects = $this->seedProjects($users);
        $sites = $this->seedSites($projects, $users);
        $this->seedEmployees($departments, $sites, $users);
        $this->seedApprovals($users, $sites);
    }

    private function seedUsers(): Collection
    {
        return collect([
            [
                'key' => 'super_admin',
                'name' => 'Md. Arif Hossain',
                'email' => env('SUPER_ADMIN_EMAIL', 'admin@erp.com'),
                'phone' => env('SUPER_ADMIN_PHONE', '01700000000'),
                'role' => ConstructionRole::SuperAdministrator,
                'last_login_at' => now()->subMinutes(15),
                'last_login_ip' => '192.168.10.10',
            ],
            [
                'key' => 'hr_officer',
                'name' => 'Nusrat Jahan',
                'email' => 'hr@capitalicon.test',
                'phone' => '01711000001',
                'role' => ConstructionRole::HrAttendanceOfficer,
                'last_login_at' => now()->subHours(2),
                'last_login_ip' => '192.168.10.21',
            ],
            [
                'key' => 'inventory_manager',
                'name' => 'Shakil Ahmed',
                'email' => 'inventory@capitalicon.test',
                'phone' => '01711000002',
                'role' => ConstructionRole::InventoryManager,
                'last_login_at' => now()->subHour(),
                'last_login_ip' => '192.168.10.31',
            ],
            [
                'key' => 'site_office_admin',
                'name' => 'Farzana Akter',
                'email' => 'siteoffice@capitalicon.test',
                'phone' => '01711000003',
                'role' => ConstructionRole::SiteOfficeAdmin,
                'last_login_at' => now()->subMinutes(40),
                'last_login_ip' => '192.168.10.41',
            ],
            [
                'key' => 'reporting_user',
                'name' => 'Tanvir Hasan',
                'email' => 'reporting@capitalicon.test',
                'phone' => '01711000004',
                'role' => ConstructionRole::ReportingUser,
                'last_login_at' => now()->subHours(5),
                'last_login_ip' => '192.168.10.51',
            ],
            [
                'key' => 'project_manager_1',
                'name' => 'Engr. Rezaul Karim',
                'email' => 'rezaul.karim@capitalicon.test',
                'phone' => '01711000011',
                'role' => ConstructionRole::SiteManager,
                'last_login_at' => now()->subHours(3),
                'last_login_ip' => '192.168.11.11',
            ],
            [
                'key' => 'project_manager_2',
                'name' => 'Engr. Sadiya Rahman',
                'email' => 'sadiya.rahman@capitalicon.test',
                'phone' => '01711000012',
                'role' => ConstructionRole::SiteManager,
                'last_login_at' => now()->subDay(),
                'last_login_ip' => '192.168.11.12',
            ],
            [
                'key' => 'site_manager_1',
                'name' => 'Mahmudul Islam',
                'email' => 'mahmudul.islam@capitalicon.test',
                'phone' => '01711000021',
                'role' => ConstructionRole::SiteManager,
                'last_login_at' => now()->subHours(4),
                'last_login_ip' => '192.168.12.21',
            ],
            [
                'key' => 'site_manager_2',
                'name' => 'Rashida Sultana',
                'email' => 'rashida.sultana@capitalicon.test',
                'phone' => '01711000022',
                'role' => ConstructionRole::SiteManager,
                'last_login_at' => now()->subHours(6),
                'last_login_ip' => '192.168.12.22',
            ],
            [
                'key' => 'site_manager_3',
                'name' => 'Jahangir Alam',
                'email' => 'jahangir.alam@capitalicon.test',
                'phone' => '01711000023',
                'role' => ConstructionRole::SiteManager,
                'last_login_at' => now()->subHours(8),
                'last_login_ip' => '192.168.12.23',
            ],
            [
                'key' => 'site_manager_4',
                'name' => 'Engr. Tariqul Islam',
                'email' => 'tariqul.islam@capitalicon.test',
                'phone' => '01711000024',
                'role' => ConstructionRole::SiteManager,
                'last_login_at' => now()->subHours(5),
                'last_login_ip' => '192.168.12.24',
            ],
            [
                'key' => 'site_manager_5',
                'name' => 'Engr. Kamal Hossain',
                'email' => 'kamal.hossain@capitalicon.test',
                'phone' => '01711000025',
                'role' => ConstructionRole::SiteManager,
                'last_login_at' => now()->subHours(4),
                'last_login_ip' => '192.168.12.25',
            ],
            [
                'key' => 'supervisor_1',
                'name' => 'Mst. Salma Begum',
                'email' => 'salma.begum@capitalicon.test',
                'phone' => '01711000031',
                'role' => ConstructionRole::Supervisor,
                'last_login_at' => now()->subHours(7),
                'last_login_ip' => '192.168.13.31',
            ],
            [
                'key' => 'supervisor_2',
                'name' => 'Saiful Bari',
                'email' => 'saiful.bari@capitalicon.test',
                'phone' => '01711000032',
                'role' => ConstructionRole::Supervisor,
                'last_login_at' => now()->subHours(9),
                'last_login_ip' => '192.168.13.32',
            ],
            [
                'key' => 'supervisor_3',
                'name' => 'Rafiqul Islam',
                'email' => 'rafiqul.islam@capitalicon.test',
                'phone' => '01711000033',
                'role' => ConstructionRole::Supervisor,
                'last_login_at' => now()->subHours(6),
                'last_login_ip' => '192.168.13.33',
            ],
        ])->mapWithKeys(function (array $userData) {
            $user = User::withTrashed()
                ->where('email', $userData['email'])
                ->orWhere('phone', $userData['phone'])
                ->first() ?? new User;

            $user->fill([
                'email' => $userData['email'],
                'name' => $userData['name'],
                'phone' => $userData['phone'],
                'is_active' => true,
                'password' => Hash::make(env('SUPER_ADMIN_PASSWORD', 'secret')),
                'last_login_at' => $userData['last_login_at'],
                'last_login_ip' => $userData['last_login_ip'],
            ]);

            if ($user->trashed()) {
                $user->restore();
            }

            $user->save();
            $user->syncRoles([$userData['role']->value]);

            return [$userData['key'] => $user];
        });
    }

    private function seedDepartmentsAndDesignations(): Collection
    {
        return collect([
            [
                'code' => 'HR',
                'name' => 'Human Resources',
                'description' => 'HR operations, staffing, compliance, and attendance management.',
                'designations' => [
                    ['code' => 'HR-OFC', 'name' => 'HR Officer', 'description' => 'Handles employee records and attendance.'],
                ],
            ],
            [
                'code' => 'ENG',
                'name' => 'Engineering',
                'description' => 'Field engineering, planning, and technical delivery.',
                'designations' => [
                    ['code' => 'PM', 'name' => 'Project Manager', 'description' => 'Leads project delivery and cross-site execution.'],
                    ['code' => 'SITE-ENG', 'name' => 'Site Engineer', 'description' => 'Oversees field engineering and progress tracking.'],
                    ['code' => 'SUP', 'name' => 'Supervisor', 'description' => 'Coordinates daily site execution and workforce flow.'],
                ],
            ],
            [
                'code' => 'PROC',
                'name' => 'Procurement',
                'description' => 'Supplier management, stock coordination, and purchasing operations.',
                'designations' => [
                    ['code' => 'PROC-EXEC', 'name' => 'Procurement Executive', 'description' => 'Handles supplier and purchasing coordination.'],
                    ['code' => 'STORE-KEEP', 'name' => 'Store Keeper', 'description' => 'Maintains store-level material control and issuance readiness.'],
                ],
            ],
            [
                'code' => 'FIN',
                'name' => 'Finance & Admin',
                'description' => 'Cost tracking, commercial support, and administrative coordination.',
                'designations' => [
                    ['code' => 'ADMIN-OFC', 'name' => 'Admin Officer', 'description' => 'Supports site administration and coordination.'],
                    ['code' => 'REPORT-ANL', 'name' => 'Reporting Analyst', 'description' => 'Prepares dashboards and consolidated reports.'],
                ],
            ],
        ])->mapWithKeys(function (array $departmentData) {
            $department = Department::query()->updateOrCreate(
                ['code' => $departmentData['code']],
                [
                    'name' => $departmentData['name'],
                    'description' => $departmentData['description'],
                    'status' => RecordStatus::Active->value,
                ]
            );

            foreach ($departmentData['designations'] as $designationData) {
                Designation::query()->updateOrCreate(
                    ['department_id' => $department->id, 'code' => $designationData['code']],
                    [
                        'name' => $designationData['name'],
                        'description' => $designationData['description'],
                        'status' => RecordStatus::Active->value,
                    ]
                );
            }

            return [$departmentData['code'] => $department->fresh('designations')];
        });
    }

    private function seedProjects(Collection $users): Collection
    {
        $actorId = $users['super_admin']->id;

        return collect([
            [
                'code' => 'PRJ-MTRO-01',
                'name' => 'Metro Tower Commercial Complex',
                'description' => 'Twelve-floor commercial complex with basement parking and mixed retail frontage in Uttara.',
                'start_date' => '2026-01-15',
                'expected_end_date' => '2027-02-28',
                'estimated_budget' => '185000000.00',
                'status' => ProjectStatus::Active->value,
                'manager_key' => 'project_manager_1',
            ],
            [
                'code' => 'PRJ-RVR-02',
                'name' => 'River View Residential Blocks',
                'description' => 'Four residential towers, utility zone, and site accommodation package in Keraniganj.',
                'start_date' => '2025-09-01',
                'expected_end_date' => '2026-12-20',
                'estimated_budget' => '132500000.00',
                'status' => ProjectStatus::OnHold->value,
                'manager_key' => 'project_manager_2',
            ],
            [
                'code' => 'PRJ-DPT-03',
                'name' => 'Depot Support Facility Upgrade',
                'description' => 'Completed upgrade of service yard, workshop bay, and drainage improvement works.',
                'start_date' => '2024-04-10',
                'expected_end_date' => '2025-02-15',
                'actual_end_date' => '2025-02-09',
                'estimated_budget' => '48750000.00',
                'status' => ProjectStatus::Completed->value,
                'manager_key' => 'project_manager_1',
            ],
            [
                'code' => 'PRJ-GLS-04',
                'name' => 'Gulshan Lakefront Luxury Condominiums',
                'description' => 'Twin 24-storey high-rise luxury residential towers with triple basements and infinity pool.',
                'start_date' => '2025-10-01',
                'expected_end_date' => '2028-06-30',
                'estimated_budget' => '420000000.00',
                'status' => ProjectStatus::Active->value,
                'manager_key' => 'project_manager_1',
            ],
            [
                'code' => 'PRJ-EPZ-05',
                'name' => 'Savar Industrial Logistics Hub & Warehouses',
                'description' => 'Pre-engineered steel building (PEB) central distribution warehouse and container loading apron.',
                'start_date' => '2025-11-15',
                'expected_end_date' => '2027-04-30',
                'estimated_budget' => '95000000.00',
                'status' => ProjectStatus::Active->value,
                'manager_key' => 'project_manager_2',
            ],
            [
                'code' => 'PRJ-CTG-06',
                'name' => 'Chattogram Port Multimodal Container Yard',
                'description' => 'Heavy-duty concrete block paving, high-mast lighting, stormwater drainage and customs gate facility.',
                'start_date' => '2026-03-01',
                'expected_end_date' => '2027-08-31',
                'estimated_budget' => '165000000.00',
                'status' => ProjectStatus::Planning->value,
                'manager_key' => 'project_manager_1',
            ],
            [
                'code' => 'PRJ-BRG-07',
                'name' => 'Meghna Expressway Elevated Flyover Package',
                'description' => 'Four-lane prestressed concrete box girder flyover structure with ramps and toll plaza.',
                'start_date' => '2025-06-01',
                'expected_end_date' => '2027-11-30',
                'estimated_budget' => '580000000.00',
                'status' => ProjectStatus::Active->value,
                'manager_key' => 'project_manager_2',
            ],
            [
                'code' => 'PRJ-MED-08',
                'name' => 'Central Specialized Medical College & Hospital Wing',
                'description' => 'Ten-storey 500-bed hospital expansion, cleanrooms, medical gas risers, and oncology bunker.',
                'start_date' => '2026-02-01',
                'expected_end_date' => '2028-03-31',
                'estimated_budget' => '310000000.00',
                'status' => ProjectStatus::Planning->value,
                'manager_key' => 'project_manager_1',
            ],
            [
                'code' => 'PRJ-TECH-09',
                'name' => 'Kaliakoir High-Tech IT Park Data Center Zone',
                'description' => 'Tier-IV certified data center facility, dual redundant power substations, and security boundary.',
                'start_date' => '2025-08-15',
                'expected_end_date' => '2027-01-31',
                'estimated_budget' => '220000000.00',
                'status' => ProjectStatus::Active->value,
                'manager_key' => 'project_manager_2',
            ],
            [
                'code' => 'PRJ-AIR-10',
                'name' => 'Cox\'s Bazar International Airport Apron Expansion',
                'description' => 'PQC rigid concrete apron parking stands for widebody aircraft, taxiway connector, and airfield lighting.',
                'start_date' => '2024-01-10',
                'expected_end_date' => '2025-05-30',
                'actual_end_date' => '2025-05-24',
                'estimated_budget' => '145000000.00',
                'status' => ProjectStatus::Completed->value,
                'manager_key' => 'project_manager_1',
            ],
            [
                'code' => 'PRJ-RES-11',
                'name' => 'Purbachal Eco-Living Green Villas',
                'description' => 'Gated residential duplex community suspended and cancelled following environmental zoning review.',
                'start_date' => '2025-03-01',
                'expected_end_date' => '2026-08-31',
                'estimated_budget' => '75000000.00',
                'status' => ProjectStatus::Cancelled->value,
                'manager_key' => 'project_manager_2',
            ],
            [
                'code' => 'PRJ-PWR-12',
                'name' => 'Matarbari 400kV Grid Substation Infrastructure',
                'description' => 'Substation control building, equipment foundations, oil containment sumps, and fire separation barriers.',
                'start_date' => '2025-07-20',
                'expected_end_date' => '2027-09-15',
                'estimated_budget' => '380000000.00',
                'status' => ProjectStatus::Active->value,
                'manager_key' => 'project_manager_1',
            ],
        ])->mapWithKeys(function (array $projectData) use ($users, $actorId) {
            $project = Project::query()->updateOrCreate(
                ['project_code' => $projectData['code']],
                [
                    'project_name' => $projectData['name'],
                    'project_description' => $projectData['description'],
                    'start_date' => $projectData['start_date'],
                    'expected_end_date' => $projectData['expected_end_date'] ?? null,
                    'actual_end_date' => $projectData['actual_end_date'] ?? null,
                    'estimated_budget' => $projectData['estimated_budget'],
                    'status' => $projectData['status'],
                    'project_manager_user_id' => $users[$projectData['manager_key']]->id,
                    'created_by' => $actorId,
                    'updated_by' => $actorId,
                    'archived_at' => ($projectData['status'] === ProjectStatus::Completed->value) ? Carbon::parse('2025-02-20') : null,
                ]
            );

            return [$projectData['code'] => $project];
        });
    }

    private function seedSites(Collection $projects, Collection $users): Collection
    {
        $actorId = $users['super_admin']->id;
        $siteRoleIds = $users->mapWithKeys(fn (User $user) => [$user->id => $user->roles()->value('roles.id')]);

        $sites = include __DIR__.'/data/sites.php';

        return collect($sites)->mapWithKeys(function (array $siteData) use ($projects, $users, $actorId, $siteRoleIds) {
            $site = Site::query()->updateOrCreate(
                ['site_code' => $siteData['code']],
                [
                    'project_id' => $projects[$siteData['project_code']]->id,
                    'site_name' => $siteData['name'],
                    'site_description' => $siteData['description'],
                    'site_address' => $siteData['address'],
                    'latitude' => $siteData['latitude'],
                    'longitude' => $siteData['longitude'],
                    'start_date' => $siteData['start_date'],
                    'expected_end_date' => $siteData['expected_end_date'] ?? null,
                    'actual_end_date' => $siteData['actual_end_date'] ?? null,
                    'estimated_budget' => $siteData['estimated_budget'],
                    'status' => $siteData['status'],
                    'assigned_site_manager_user_id' => $users[$siteData['manager_key']]->id,
                    'is_active' => $siteData['is_active'],
                    'created_by' => $actorId,
                    'updated_by' => $actorId,
                    'archived_at' => isset($siteData['archived_at']) ? Carbon::parse($siteData['archived_at']) : null,
                ]
            );

            foreach ($siteData['stores'] as $storeData) {
                SiteStore::withTrashed()->updateOrCreate(
                    ['site_id' => $site->id, 'store_code' => $storeData['code']],
                    [
                        'store_name' => $storeData['name'],
                        'location_description' => $storeData['location'],
                        'manager_user_id' => $users[$storeData['manager_key']]->id,
                        'status' => $storeData['status'],
                        'deleted_at' => ($storeData['status'] === RecordStatus::Archived->value) ? now() : null,
                    ]
                );
            }

            foreach ($siteData['access_keys'] as $accessKey) {
                UserSiteAccess::query()->updateOrCreate(
                    [
                        'user_id' => $users[$accessKey]->id,
                        'site_id' => $site->id,
                        'role_id' => $siteRoleIds[$users[$accessKey]->id],
                    ],
                    [
                        'can_view_all_site_data' => true,
                        'starts_at' => $siteData['start_date'],
                        'assigned_by' => $actorId,
                    ]
                );
            }

            foreach ($siteData['manager_history'] as $history) {
                SiteManagerAssignment::query()->firstOrCreate(
                    [
                        'site_id' => $site->id,
                        'manager_user_id' => $users[$history['manager_key']]->id,
                        'assigned_from' => $history['from'],
                    ],
                    [
                        'assigned_to' => $history['to'],
                        'assigned_by' => $actorId,
                        'remarks' => $history['remarks'],
                    ]
                );
            }

            foreach ($siteData['status_history'] as [$fromStatus, $toStatus, $remarks, $dateTime, $changedByKey]) {
                SiteStatusHistory::query()->firstOrCreate(
                    [
                        'site_id' => $site->id,
                        'from_status' => $fromStatus,
                        'to_status' => $toStatus,
                        'created_at' => Carbon::parse($dateTime),
                    ],
                    [
                        'remarks' => $remarks,
                        'changed_by' => $users[$changedByKey]->id,
                        'updated_at' => Carbon::parse($dateTime),
                    ]
                );
            }

            return [$siteData['code'] => $site->fresh(['project', 'assignedSiteManager', 'stores', 'siteAccesses', 'managerAssignments', 'statusHistories'])];
        });
    }

    private function seedEmployees(Collection $departments, Collection $sites, Collection $users): void
    {
        $designations = Designation::query()
            ->whereIn('department_id', $departments->pluck('id'))
            ->get()
            ->keyBy('code');

        $actorId = $users['hr_officer']->id;
        $employeeBlueprints = include __DIR__.'/data/employees.php';

        foreach ($employeeBlueprints as $employeeData) {
            $department = $departments[$employeeData['department_code']] ?? $departments->first();
            $designation = $designations[$employeeData['designation_code']] ?? $designations->first();

            $employee = Employee::query()->updateOrCreate(
                ['employee_number' => $employeeData['employee_number']],
                [
                    'user_id' => $employeeData['user_key'] ? $users[$employeeData['user_key']]->id : null,
                    'name' => $employeeData['name'],
                    'email' => $employeeData['email'],
                    'phone' => $employeeData['phone'],
                    'designation_id' => $designation->id,
                    'department_id' => $department->id,
                    'address' => $employeeData['address'],
                    'emergency_contact_name' => $employeeData['emergency_contact_name'],
                    'emergency_contact_phone' => $employeeData['emergency_contact_phone'],
                    'join_date' => $employeeData['join_date'],
                    'status' => $employeeData['status'],
                    'created_by' => $actorId,
                    'updated_by' => $actorId,
                ]
            );

            $currentPrimarySiteId = null;

            foreach ($employeeData['assignments'] as $assignmentData) {
                $site = $sites[$assignmentData['site_code']];
                $assignmentDesignation = $designations[$assignmentData['designation_code']] ?? $designation;

                $assignment = EmployeeSiteAssignment::query()->updateOrCreate(
                    [
                        'employee_id' => $employee->id,
                        'site_id' => $site->id,
                        'assigned_from' => $assignmentData['from'],
                    ],
                    [
                        'designation_id' => $assignmentDesignation->id,
                        'assigned_to' => $assignmentData['to'],
                        'is_primary' => $assignmentData['primary'],
                        'assigned_by' => $actorId,
                        'remarks' => $assignmentData['remarks'],
                    ]
                );

                if ($assignment->is_primary && (is_null($assignment->assigned_to) || Carbon::parse($assignment->assigned_to)->gte(today()))) {
                    $currentPrimarySiteId = $assignment->site_id;
                }
            }

            $employee->update([
                'assigned_site_id' => $currentPrimarySiteId,
                'updated_by' => $actorId,
            ]);
        }
    }

    private function seedApprovals(Collection $users, Collection $sites): void
    {
        $workflowCodes = [
            'MAT-ISSUE-REQ-APR',
            'PUR-REORDER-APR',
        ];

        $workflows = ApprovalWorkflow::query()
            ->whereIn('code', $workflowCodes)
            ->get()
            ->keyBy('code');

        $missingWorkflows = collect($workflowCodes)->diff($workflows->keys());

        if ($missingWorkflows->isNotEmpty()) {
            $this->command?->warn('Skipping demo approval requests. Missing workflows: '.$missingWorkflows->implode(', '));

            return;
        }

        $approvalRequestService = app(ApprovalRequestService::class);
        $primarySite = $sites['SITE-MT-A'];

        if (! ApprovalRequest::query()->where('title', 'Temporary lighting cable requisition')->exists()) {
            $approvalRequestService->create([
                'workflow_id' => $workflows['MAT-ISSUE-REQ-APR']->id,
                'site_id' => $primarySite->id,
                'title' => 'Temporary lighting cable requisition',
                'summary' => 'Requesting 120 meters of temporary lighting cable for basement access and night shift safety lighting.',
                'payload' => [
                    'priority' => 'normal',
                    'requested_by' => $users['supervisor_1']->name,
                ],
            ], $users['supervisor_1']->id);
        }

        if (! ApprovalRequest::query()->where('title', 'Additional shuttering materials for podium slab')->exists()) {
            $request = $approvalRequestService->create([
                'workflow_id' => $workflows['MAT-ISSUE-REQ-APR']->id,
                'site_id' => $primarySite->id,
                'title' => 'Additional shuttering materials for podium slab',
                'summary' => 'Urgent top-up request for ply, props, and beam clamps to keep the podium slab pour on schedule.',
                'payload' => [
                    'priority' => 'high',
                    'requested_by' => $users['supervisor_1']->name,
                ],
            ], $users['supervisor_1']->id);

            $request = $approvalRequestService->submit($request, $users['supervisor_1']);
            $request = $approvalRequestService->approve($request, $users['site_manager_1'], 'Site manager verified the requirement and schedule impact.');
            $approvalRequestService->approve($request, $users['site_office_admin'], 'Site office admin completed final approval.');
        }

        if (! ApprovalRequest::query()->where('title', 'Rahman Steel Traders onboarding')->exists()) {
            $request = $approvalRequestService->create([
                'workflow_id' => $workflows['PUR-REORDER-APR']->id,
                'site_id' => $primarySite->id,
                'title' => 'Rahman Steel Traders onboarding',
                'summary' => 'Initial supplier onboarding request pending final executive sign-off after compliance review.',
                'payload' => [
                    'trade_type' => 'steel_supply',
                    'requested_by' => $users['supervisor_1']->name,
                ],
            ], $users['supervisor_1']->id);

            $request = $approvalRequestService->submit($request, $users['supervisor_1']);
            $request = $approvalRequestService->approve($request, $users['site_manager_1'], 'Site manager reviewed the supplier onboarding package.');
            $approvalRequestService->reject($request, $users['site_office_admin'], 'Please attach the updated trade license and bank solvency letter before resubmission.');
        }
    }
}
