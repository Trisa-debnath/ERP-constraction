<?php

use App\Enums\ProjectStatus;
use App\Enums\RecordStatus;

return [
    [
        'code' => 'SITE-MT-A',
        'project_code' => 'PRJ-MTRO-01',
        'name' => 'Metro Tower Podium & Basement',
        'description' => 'Civil, rebar, shuttering, and MEP base works for podium and basement zones.',
        'address' => 'Sector 11, Uttara, Dhaka',
        'latitude' => '23.8754200',
        'longitude' => '90.3985200',
        'start_date' => '2026-01-18',
        'expected_end_date' => '2026-10-31',
        'estimated_budget' => '72000000.00',
        'status' => ProjectStatus::Active->value,
        'is_active' => true,
        'manager_key' => 'site_manager_1',
        'stores' => [
            ['code' => 'STR-MTA-MAIN', 'name' => 'Main Material Yard', 'location' => 'North gate covered yard', 'manager_key' => 'inventory_manager', 'status' => RecordStatus::Active->value],
            ['code' => 'STR-MTA-MEP', 'name' => 'MEP Cage', 'location' => 'Basement level B1 secure room', 'manager_key' => 'site_office_admin', 'status' => RecordStatus::Active->value],
        ],
        'access_keys' => ['site_manager_1', 'inventory_manager', 'site_office_admin', 'supervisor_1', 'reporting_user'],
        'status_history' => [
            [null, ProjectStatus::Planning->value, 'Initial mobilization approved', '2026-01-10 10:00:00', 'super_admin'],
            [ProjectStatus::Planning->value, ProjectStatus::Active->value, 'Foundation execution started', '2026-01-18 09:30:00', 'project_manager_1'],
        ],
        'manager_history' => [
            ['manager_key' => 'site_manager_1', 'from' => '2026-01-18', 'to' => null, 'remarks' => 'Lead manager for main structure'],
        ],
    ],
    [
        'code' => 'SITE-MT-B',
        'project_code' => 'PRJ-MTRO-01',
        'name' => 'Metro Tower Upper Structure',
        'description' => 'Upper floor frame, facade coordination, and vertical transport interface.',
        'address' => 'Sector 11, Uttara, Dhaka',
        'latitude' => '23.8759150',
        'longitude' => '90.3989800',
        'start_date' => '2026-04-01',
        'expected_end_date' => '2027-02-15',
        'estimated_budget' => '86000000.00',
        'status' => ProjectStatus::Planning->value,
        'is_active' => true,
        'manager_key' => 'site_manager_2',
        'stores' => [
            ['code' => 'STR-MTB-FRM', 'name' => 'Formwork Depot', 'location' => 'Temporary west storage line', 'manager_key' => 'inventory_manager', 'status' => RecordStatus::Active->value],
        ],
        'access_keys' => ['site_manager_2', 'inventory_manager', 'site_office_admin', 'supervisor_2', 'reporting_user'],
        'status_history' => [
            [null, ProjectStatus::Planning->value, 'Awaiting full structural handover from basement package', '2026-03-20 14:00:00', 'project_manager_1'],
        ],
        'manager_history' => [
            ['manager_key' => 'site_manager_2', 'from' => '2026-03-20', 'to' => null, 'remarks' => 'Assigned ahead of vertical phase start'],
        ],
    ],
    [
        'code' => 'SITE-RV-A',
        'project_code' => 'PRJ-RVR-02',
        'name' => 'River View Block A',
        'description' => 'Residential block civil works with suspended planning due to approval delay.',
        'address' => 'South Keraniganj, Dhaka',
        'latitude' => '23.6462100',
        'longitude' => '90.3621800',
        'start_date' => '2025-09-07',
        'expected_end_date' => '2026-07-15',
        'estimated_budget' => '41500000.00',
        'status' => ProjectStatus::OnHold->value,
        'is_active' => false,
        'manager_key' => 'site_manager_3',
        'stores' => [
            ['code' => 'STR-RVA-TEMP', 'name' => 'Temporary Site Store', 'location' => 'Container yard near east entry', 'manager_key' => 'site_office_admin', 'status' => RecordStatus::Inactive->value],
        ],
        'access_keys' => ['site_manager_3', 'site_office_admin', 'reporting_user'],
        'status_history' => [
            [null, ProjectStatus::Planning->value, 'Site fenced and temporary facilities installed', '2025-08-29 16:30:00', 'project_manager_2'],
            [ProjectStatus::Planning->value, ProjectStatus::Active->value, 'Earthwork and setting out completed', '2025-09-07 09:00:00', 'site_manager_3'],
            [ProjectStatus::Active->value, ProjectStatus::OnHold->value, 'Utility approval and design revision pending', '2025-11-22 11:15:00', 'project_manager_2'],
        ],
        'manager_history' => [
            ['manager_key' => 'site_manager_2', 'from' => '2025-08-25', 'to' => '2025-10-01', 'remarks' => 'Initial mobilization oversight'],
            ['manager_key' => 'site_manager_3', 'from' => '2025-10-02', 'to' => null, 'remarks' => 'Handed over for block coordination'],
        ],
    ],
    [
        'code' => 'SITE-DP-A',
        'project_code' => 'PRJ-DPT-03',
        'name' => 'Depot Workshop Core Zone',
        'description' => 'Completed workshop bay upgrade and drainage scope.',
        'address' => 'Gazipur Industrial Belt, Gazipur',
        'latitude' => '24.0028100',
        'longitude' => '90.4209100',
        'start_date' => '2024-04-15',
        'expected_end_date' => '2025-02-15',
        'actual_end_date' => '2025-02-09',
        'estimated_budget' => '48750000.00',
        'status' => ProjectStatus::Completed->value,
        'is_active' => false,
        'manager_key' => 'site_manager_1',
        'archived_at' => '2025-03-05 10:00:00',
        'stores' => [
            ['code' => 'STR-DPA-CLS', 'name' => 'Closed-out Residual Store', 'location' => 'Workshop rear stock bay', 'manager_key' => 'inventory_manager', 'status' => RecordStatus::Archived->value],
        ],
        'access_keys' => ['site_manager_1', 'inventory_manager', 'reporting_user'],
        'status_history' => [
            [null, ProjectStatus::Planning->value, 'Kickoff approved', '2024-04-01 09:00:00', 'super_admin'],
            [ProjectStatus::Planning->value, ProjectStatus::Active->value, 'Execution started on workshop floor and drains', '2024-04-15 08:45:00', 'project_manager_1'],
            [ProjectStatus::Active->value, ProjectStatus::Completed->value, 'Scope closed and punch list signed off', '2025-02-09 17:10:00', 'project_manager_1'],
        ],
        'manager_history' => [
            ['manager_key' => 'site_manager_1', 'from' => '2024-04-15', 'to' => null, 'remarks' => 'Full-cycle completion manager'],
        ],
    ],
];
