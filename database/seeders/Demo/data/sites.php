<?php

use App\Enums\ProjectStatus;
use App\Enums\RecordStatus;

return [
    // -----------------------------------------------------------------
    // 1. SITE-MT-A (Metro Tower A - Active)
    // -----------------------------------------------------------------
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

    // -----------------------------------------------------------------
    // 2. SITE-MT-B (Metro Tower B - Planning)
    // -----------------------------------------------------------------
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

    // -----------------------------------------------------------------
    // 3. SITE-RV-A (River View Block A - On Hold)
    // -----------------------------------------------------------------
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

    // -----------------------------------------------------------------
    // 4. SITE-RV-B (River View Block B - On Hold)
    // -----------------------------------------------------------------
    [
        'code' => 'SITE-RV-B',
        'project_code' => 'PRJ-RVR-02',
        'name' => 'River View Block B & Community Center',
        'description' => 'Residential block B foundation, deep piling and boundary retaining embankment.',
        'address' => 'South Keraniganj, Dhaka',
        'latitude' => '23.6468500',
        'longitude' => '90.3629500',
        'start_date' => '2025-10-01',
        'expected_end_date' => '2026-11-30',
        'estimated_budget' => '48000000.00',
        'status' => ProjectStatus::OnHold->value,
        'is_active' => false,
        'manager_key' => 'site_manager_3',
        'stores' => [
            ['code' => 'STR-RVB-CIV', 'name' => 'River View Civil Yard', 'location' => 'Block B perimeter fence', 'manager_key' => 'site_office_admin', 'status' => RecordStatus::Inactive->value],
        ],
        'access_keys' => ['site_manager_3', 'site_office_admin', 'reporting_user'],
        'status_history' => [
            [null, ProjectStatus::Planning->value, 'Piling rig mobilized', '2025-09-20 10:00:00', 'project_manager_2'],
            [ProjectStatus::Planning->value, ProjectStatus::OnHold->value, 'On hold due to master layout revision', '2025-11-25 14:00:00', 'project_manager_2'],
        ],
        'manager_history' => [
            ['manager_key' => 'site_manager_3', 'from' => '2025-10-01', 'to' => null, 'remarks' => 'Block B management assignment'],
        ],
    ],

    // -----------------------------------------------------------------
    // 5. SITE-DP-A (Depot Core - Completed)
    // -----------------------------------------------------------------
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

    // -----------------------------------------------------------------
    // 6. SITE-GLS-T1 (Gulshan Lakefront Tower 1 - Active)
    // -----------------------------------------------------------------
    [
        'code' => 'SITE-GLS-T1',
        'project_code' => 'PRJ-GLS-04',
        'name' => 'Gulshan Lakefront Tower 1 Substructure',
        'description' => 'Secant pile wall shoring, triple basement bulk excavation, and raft casting for Tower 1.',
        'address' => 'Road 71, Gulshan-2, Dhaka',
        'latitude' => '23.7942000',
        'longitude' => '90.4158000',
        'start_date' => '2025-10-15',
        'expected_end_date' => '2027-04-30',
        'estimated_budget' => '195000000.00',
        'status' => ProjectStatus::Active->value,
        'is_active' => true,
        'manager_key' => 'site_manager_4',
        'stores' => [
            ['code' => 'STR-GLS-YARD', 'name' => 'Gulshan Main Site Yard', 'location' => 'Lakefront access gate bay', 'manager_key' => 'inventory_manager', 'status' => RecordStatus::Active->value],
        ],
        'access_keys' => ['site_manager_4', 'inventory_manager', 'site_office_admin', 'supervisor_3', 'reporting_user'],
        'status_history' => [
            [null, ProjectStatus::Planning->value, 'Environmental clearance and site handover', '2025-09-15 11:00:00', 'super_admin'],
            [ProjectStatus::Planning->value, ProjectStatus::Active->value, 'Secant piling commenced', '2025-10-15 08:30:00', 'project_manager_1'],
        ],
        'manager_history' => [
            ['manager_key' => 'site_manager_4', 'from' => '2025-10-15', 'to' => null, 'remarks' => 'Assigned as Lead Substructure Manager'],
        ],
    ],

    // -----------------------------------------------------------------
    // 7. SITE-GLS-T2 (Gulshan Lakefront Tower 2 - Planning)
    // -----------------------------------------------------------------
    [
        'code' => 'SITE-GLS-T2',
        'project_code' => 'PRJ-GLS-04',
        'name' => 'Gulshan Lakefront Tower 2 Superstructure',
        'description' => 'Luxury residential apartments, post-tensioned slabs, and double glazed unitized curtain wall.',
        'address' => 'Road 71, Gulshan-2, Dhaka',
        'latitude' => '23.7946000',
        'longitude' => '90.4162000',
        'start_date' => '2026-06-01',
        'expected_end_date' => '2028-06-30',
        'estimated_budget' => '225000000.00',
        'status' => ProjectStatus::Planning->value,
        'is_active' => true,
        'manager_key' => 'site_manager_4',
        'stores' => [
            ['code' => 'STR-GLS-FIN', 'name' => 'Gulshan Finishing Store', 'location' => 'Tower 2 staging area', 'manager_key' => 'inventory_manager', 'status' => RecordStatus::Active->value],
        ],
        'access_keys' => ['site_manager_4', 'inventory_manager', 'reporting_user'],
        'status_history' => [
            [null, ProjectStatus::Planning->value, 'Architectural AFC drawings approved by consultant', '2026-02-10 15:00:00', 'project_manager_1'],
        ],
        'manager_history' => [
            ['manager_key' => 'site_manager_4', 'from' => '2026-02-10', 'to' => null, 'remarks' => 'Superstructure coordination lead'],
        ],
    ],

    // -----------------------------------------------------------------
    // 8. SITE-EPZ-W1 (Savar EPZ Warehouse Bay A - Active)
    // -----------------------------------------------------------------
    [
        'code' => 'SITE-EPZ-W1',
        'project_code' => 'PRJ-EPZ-05',
        'name' => 'Savar EPZ Heavy Warehouse Bay A',
        'description' => 'Industrial warehouse PEB steel structure, laser screed floor slab, and dock levelers.',
        'address' => 'Dhaka EPZ Outer Road, Savar, Dhaka',
        'latitude' => '23.9312000',
        'longitude' => '90.2745000',
        'start_date' => '2025-11-20',
        'expected_end_date' => '2026-12-31',
        'estimated_budget' => '52000000.00',
        'status' => ProjectStatus::Active->value,
        'is_active' => true,
        'manager_key' => 'site_manager_5',
        'stores' => [
            ['code' => 'STR-EPZ-STL', 'name' => 'EPZ Steel Structure Depot', 'location' => 'Bay A erection yard', 'manager_key' => 'inventory_manager', 'status' => RecordStatus::Active->value],
        ],
        'access_keys' => ['site_manager_5', 'inventory_manager', 'site_office_admin', 'supervisor_2', 'reporting_user'],
        'status_history' => [
            [null, ProjectStatus::Planning->value, 'BEPZA construction permit approved', '2025-10-25 10:00:00', 'super_admin'],
            [ProjectStatus::Planning->value, ProjectStatus::Active->value, 'PEB anchor bolt casting started', '2025-11-20 09:00:00', 'project_manager_2'],
        ],
        'manager_history' => [
            ['manager_key' => 'site_manager_5', 'from' => '2025-11-20', 'to' => null, 'remarks' => 'Lead industrial PEB site manager'],
        ],
    ],

    // -----------------------------------------------------------------
    // 9. SITE-EPZ-W2 (Savar EPZ Distribution Terminal - Active)
    // -----------------------------------------------------------------
    [
        'code' => 'SITE-EPZ-W2',
        'project_code' => 'PRJ-EPZ-05',
        'name' => 'Savar EPZ Distribution Terminal & External Works',
        'description' => 'Heavy vehicle parking apron, stormwater detention pond, and security gatehouse complex.',
        'address' => 'Dhaka EPZ Outer Road, Savar, Dhaka',
        'latitude' => '23.9318000',
        'longitude' => '90.2752000',
        'start_date' => '2026-01-10',
        'expected_end_date' => '2027-04-30',
        'estimated_budget' => '43000000.00',
        'status' => ProjectStatus::Active->value,
        'is_active' => true,
        'manager_key' => 'site_manager_5',
        'stores' => [
            ['code' => 'STR-EPZ-GEN', 'name' => 'EPZ General Stores', 'location' => 'Gatehouse storage container', 'manager_key' => 'site_office_admin', 'status' => RecordStatus::Active->value],
        ],
        'access_keys' => ['site_manager_5', 'site_office_admin', 'reporting_user'],
        'status_history' => [
            [null, ProjectStatus::Planning->value, 'Drainage layout finalized', '2025-12-15 14:00:00', 'project_manager_2'],
            [ProjectStatus::Planning->value, ProjectStatus::Active->value, 'Apron subgrade stabilization commenced', '2026-01-10 09:30:00', 'site_manager_5'],
        ],
        'manager_history' => [
            ['manager_key' => 'site_manager_5', 'from' => '2026-01-10', 'to' => null, 'remarks' => 'Distribution terminal oversight'],
        ],
    ],

    // -----------------------------------------------------------------
    // 10. SITE-CTG-Y1 (Chattogram Port Yard - Planning)
    // -----------------------------------------------------------------
    [
        'code' => 'SITE-CTG-Y1',
        'project_code' => 'PRJ-CTG-06',
        'name' => 'Chattogram Port Hardstanding Container Yard',
        'description' => 'Heavy duty interlock paving blocks, subgrade geogrid reinforcement, and high-mast towers.',
        'address' => 'Port Connecting Road, Halishahar, Chattogram',
        'latitude' => '22.3142000',
        'longitude' => '91.7821000',
        'start_date' => '2026-03-15',
        'expected_end_date' => '2027-08-31',
        'estimated_budget' => '165000000.00',
        'status' => ProjectStatus::Planning->value,
        'is_active' => true,
        'manager_key' => 'site_manager_2',
        'stores' => [
            ['code' => 'STR-CTG-PAV', 'name' => 'Chattogram Paving Yard Depot', 'location' => 'Port gate entrance stock area', 'manager_key' => 'inventory_manager', 'status' => RecordStatus::Active->value],
        ],
        'access_keys' => ['site_manager_2', 'inventory_manager', 'reporting_user'],
        'status_history' => [
            [null, ProjectStatus::Planning->value, 'CPA land lease and soil testing mobilized', '2026-02-28 10:00:00', 'super_admin'],
        ],
        'manager_history' => [
            ['manager_key' => 'site_manager_2', 'from' => '2026-03-01', 'to' => null, 'remarks' => 'Port expansion project manager'],
        ],
    ],

    // -----------------------------------------------------------------
    // 11. SITE-BRG-P1 (Meghna Bridge Substructure - Active)
    // -----------------------------------------------------------------
    [
        'code' => 'SITE-BRG-P1',
        'project_code' => 'PRJ-BRG-07',
        'name' => 'Meghna Expressway Bridge Piers & River Abutment',
        'description' => 'Deep river bored piles (1500mm dia), cofferdams, pile caps, and pier shafts P1 to P8.',
        'address' => 'Dhaka-Chittagong Highway, Bausia, Munshiganj',
        'latitude' => '23.5784000',
        'longitude' => '90.6215000',
        'start_date' => '2025-06-15',
        'expected_end_date' => '2027-03-31',
        'estimated_budget' => '340000000.00',
        'status' => ProjectStatus::Active->value,
        'is_active' => true,
        'manager_key' => 'site_manager_4',
        'stores' => [
            ['code' => 'STR-BRG-HEV', 'name' => 'Bridge Heavy Marine Depot', 'location' => 'Riverbank barge jetty depot', 'manager_key' => 'inventory_manager', 'status' => RecordStatus::Active->value],
        ],
        'access_keys' => ['site_manager_4', 'inventory_manager', 'site_office_admin', 'supervisor_3', 'reporting_user'],
        'status_history' => [
            [null, ProjectStatus::Planning->value, 'RHD contract execution and river survey', '2025-05-10 11:00:00', 'super_admin'],
            [ProjectStatus::Planning->value, ProjectStatus::Active->value, 'Marine piling barge positioned at Pier 3', '2025-06-15 08:00:00', 'project_manager_2'],
        ],
        'manager_history' => [
            ['manager_key' => 'site_manager_4', 'from' => '2025-06-15', 'to' => null, 'remarks' => 'Marine substructure package lead'],
        ],
    ],

    // -----------------------------------------------------------------
    // 12. SITE-BRG-D1 (Meghna Expressway Superstructure Deck - Active)
    // -----------------------------------------------------------------
    [
        'code' => 'SITE-BRG-D1',
        'project_code' => 'PRJ-BRG-07',
        'name' => 'Meghna Expressway Approach Deck & Precast Girders',
        'description' => 'Precast segmental box girder casting yard, launching gantry erection, and prestressing post-tensioning.',
        'address' => 'Dhaka-Chittagong Highway, Gazaria, Munshiganj',
        'latitude' => '23.5812000',
        'longitude' => '90.6280000',
        'start_date' => '2025-08-01',
        'expected_end_date' => '2027-11-30',
        'estimated_budget' => '240000000.00',
        'status' => ProjectStatus::Active->value,
        'is_active' => true,
        'manager_key' => 'site_manager_1',
        'stores' => [
            ['code' => 'STR-BRG-DEC', 'name' => 'Flyover Casting Yard Depot', 'location' => 'North approach precast bed', 'manager_key' => 'inventory_manager', 'status' => RecordStatus::Active->value],
        ],
        'access_keys' => ['site_manager_1', 'inventory_manager', 'site_office_admin', 'supervisor_1', 'reporting_user'],
        'status_history' => [
            [null, ProjectStatus::Planning->value, 'Casting yard land acquisition and bed construction', '2025-07-01 09:30:00', 'project_manager_2'],
            [ProjectStatus::Planning->value, ProjectStatus::Active->value, 'First batch of 40m precast girders cast', '2025-08-01 10:15:00', 'site_manager_1'],
        ],
        'manager_history' => [
            ['manager_key' => 'site_manager_1', 'from' => '2025-08-01', 'to' => null, 'remarks' => 'Deck casting and erection lead'],
        ],
    ],

    // -----------------------------------------------------------------
    // 13. SITE-MED-C1 (Central Hospital Oncology Wing - Planning)
    // -----------------------------------------------------------------
    [
        'code' => 'SITE-MED-C1',
        'project_code' => 'PRJ-MED-08',
        'name' => 'Central Hospital Oncology Wing Frame',
        'description' => 'Heavy radiation-shielded linear accelerator bunkers, barium plaster, and ICU frame.',
        'address' => 'Sher-e-Bangla Nagar, Agargaon, Dhaka',
        'latitude' => '23.7712000',
        'longitude' => '90.3789000',
        'start_date' => '2026-03-01',
        'expected_end_date' => '2028-03-31',
        'estimated_budget' => '310000000.00',
        'status' => ProjectStatus::Planning->value,
        'is_active' => true,
        'manager_key' => 'site_manager_3',
        'stores' => [
            ['code' => 'STR-MED-CIV', 'name' => 'Hospital Project Site Depot', 'location' => 'Rear emergency bay area', 'manager_key' => 'site_office_admin', 'status' => RecordStatus::Active->value],
        ],
        'access_keys' => ['site_manager_3', 'site_office_admin', 'reporting_user'],
        'status_history' => [
            [null, ProjectStatus::Planning->value, 'Atomic Energy Commission clearance received', '2026-02-15 14:00:00', 'super_admin'],
        ],
        'manager_history' => [
            ['manager_key' => 'site_manager_3', 'from' => '2026-03-01', 'to' => null, 'remarks' => 'Hospital project coordination manager'],
        ],
    ],

    // -----------------------------------------------------------------
    // 14. SITE-TECH-S1 (High-Tech Park Data Center - Active)
    // -----------------------------------------------------------------
    [
        'code' => 'SITE-TECH-S1',
        'project_code' => 'PRJ-TECH-09',
        'name' => 'High-Tech Park Data Center Substructure & Shell',
        'description' => 'Reinforced blast-resistant server rooms, dual 33kV substation civil civil base, and chilled water risers.',
        'address' => 'Bangabandhu Hi-Tech City, Kaliakoir, Gazipur',
        'latitude' => '24.0678000',
        'longitude' => '90.2314000',
        'start_date' => '2025-09-01',
        'expected_end_date' => '2027-01-31',
        'estimated_budget' => '220000000.00',
        'status' => ProjectStatus::Active->value,
        'is_active' => true,
        'manager_key' => 'site_manager_5',
        'stores' => [
            ['code' => 'STR-TCH-DAT', 'name' => 'Data Center Equipment Yard', 'location' => 'North perimeter secure compound', 'manager_key' => 'inventory_manager', 'status' => RecordStatus::Active->value],
        ],
        'access_keys' => ['site_manager_5', 'inventory_manager', 'site_office_admin', 'supervisor_2', 'reporting_user'],
        'status_history' => [
            [null, ProjectStatus::Planning->value, 'BHTPA land lease signed and foundation designed', '2025-08-01 11:30:00', 'super_admin'],
            [ProjectStatus::Planning->value, ProjectStatus::Active->value, 'Server block raft foundation pouring underway', '2025-09-01 09:00:00', 'project_manager_2'],
        ],
        'manager_history' => [
            ['manager_key' => 'site_manager_5', 'from' => '2025-09-01', 'to' => null, 'remarks' => 'Data center specialized civil manager'],
        ],
    ],

    // -----------------------------------------------------------------
    // 15. SITE-AIR-A1 (Cox's Bazar Airport Apron - Completed)
    // -----------------------------------------------------------------
    [
        'code' => 'SITE-AIR-A1',
        'project_code' => 'PRJ-AIR-10',
        'name' => 'Cox\'s Bazar Runway Apron Pavement',
        'description' => 'Rigid concrete 450mm pavement quality concrete (PQC), jet fuel hydrant pits, and high-intensity airfield lighting.',
        'address' => 'Cox\'s Bazar Airport Road, Cox\'s Bazar',
        'latitude' => '21.4519000',
        'longitude' => '91.9639000',
        'start_date' => '2024-01-15',
        'expected_end_date' => '2025-05-30',
        'actual_end_date' => '2025-05-24',
        'estimated_budget' => '145000000.00',
        'status' => ProjectStatus::Completed->value,
        'is_active' => false,
        'manager_key' => 'site_manager_1',
        'archived_at' => '2025-06-10 10:00:00',
        'stores' => [
            ['code' => 'STR-AIR-RUN', 'name' => 'Airfield Closed Compound Store', 'location' => 'CAAB apron perimeter terminal', 'manager_key' => 'inventory_manager', 'status' => RecordStatus::Archived->value],
        ],
        'access_keys' => ['site_manager_1', 'inventory_manager', 'reporting_user'],
        'status_history' => [
            [null, ProjectStatus::Planning->value, 'CAAB contract award and mobilization', '2024-01-05 09:00:00', 'super_admin'],
            [ProjectStatus::Planning->value, ProjectStatus::Active->value, 'Slipform paving train started PQC casting', '2024-01-15 08:30:00', 'project_manager_1'],
            [ProjectStatus::Active->value, ProjectStatus::Completed->value, 'Runway flight calibration passed and handed over to CAAB', '2025-05-24 16:00:00', 'project_manager_1'],
        ],
        'manager_history' => [
            ['manager_key' => 'site_manager_1', 'from' => '2024-01-15', 'to' => '2025-05-30', 'remarks' => 'Airport package lead manager'],
        ],
    ],
];
