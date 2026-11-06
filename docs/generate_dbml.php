<?php

declare(strict_types=1);

$pdo = new PDO("mysql:host=127.0.0.1;dbname=capitalicon_construction", "liza", "1234", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

// 1. Enums definition
$enums = [
    "active_status" => ["active", "inactive"],
    "record_status" => ["active", "inactive", "archived"],
    "project_status" => ["planning", "active", "on_hold", "completed", "cancelled"],
    "gender_type" => ["male", "female", "other"],
    "approval_decision" => ["pending", "approved", "rejected", "returned", "cancelled"],
    "approval_action_decision" => ["submitted", "approved", "rejected", "returned", "cancelled", "resubmitted"],
    "approval_request_status" => ["draft", "submitted", "in_progress", "approved", "rejected", "returned", "cancelled"],
    "approval_request_step_status" => ["pending", "current", "approved", "rejected", "returned", "cancelled"],
    "approval_step_approver_type" => ["role", "user"],
    "archive_status" => ["pending", "filed", "superseded", "voided"],
    "attachment_category" => ["drawing", "invoice", "photo", "report", "certificate", "contract", "receipt", "other"],
    "attachment_visibility" => ["private", "site_users", "organization_users", "public_link"],
    "attendance_source" => ["manual", "web", "mobile_gps", "biometric", "imported"],
    "attendance_status" => ["present", "absent", "late", "half_day", "leave", "holiday", "weekend", "on_duty"],
    "digital_signature_mode" => ["typed_acknowledgement", "uploaded_signature", "drawn_signature", "physical_placeholder"],
    "equipment_condition" => ["new_condition", "good", "fair", "poor", "damaged", "unusable"],
    "equipment_maintenance_status" => ["scheduled", "pending", "in_progress", "completed", "cancelled"],
    "equipment_maintenance_trigger_type" => ["date", "mileage", "hour_meter", "date_and_mileage", "date_and_hour_meter", "mileage_and_hour_meter", "combined"],
    "equipment_meter_type" => ["none", "mileage", "hour_meter", "both"],
    "equipment_movement_status" => ["draft", "pending_approval", "approved", "rejected", "dispatched", "in_transit", "received", "completed", "cancelled", "returned"],
    "equipment_movement_type" => ["initial_arrival", "dispatch", "transfer", "return", "maintenance_move"],
    "equipment_ownership_type" => ["owned", "rented", "leased", "borrowed", "contractor_provided"],
    "equipment_status" => ["available", "assigned_to_site", "in_use", "in_transit", "under_maintenance", "out_of_service", "returned", "dispatched"],
    "inventory_transaction_type" => ["opening_balance", "purchase_receipt", "material_issue", "material_return", "transfer_dispatch", "transfer_receipt", "damaged", "lost", "positive_adjustment", "negative_adjustment", "correction", "purchase_return"],
    "labour_skill_type" => ["skilled", "unskilled"],
    "material_issue_status" => ["draft", "pending_site_manager_approval", "site_manager_approved", "site_manager_rejected", "pending_office_admin_confirmation", "confirmed", "issued", "closed"],
    "material_transfer_status" => ["draft", "pending", "approved", "rejected", "in_transit", "partially_received", "received", "completed", "cancelled"],
    "notification_channel" => ["in_app", "email", "sms", "whatsapp", "push"],
    "notification_delivery_status" => ["queued", "sent", "delivered", "failed", "read"],
    "notification_priority" => ["low", "normal", "high", "critical"],
    "notification_type" => ["low_stock_alert", "approval_pending", "approval_completed", "material_issuance_stage", "material_transfer_stage", "material_transfer_discrepancy", "progress_review", "maintenance_reminder"],
    "occupancy_status" => ["active", "ended", "cancelled"],
    "occupant_type" => ["staff", "contractor", "consultant", "visitor", "vendor"],
    "payment_certificate_status" => ["draft", "submitted", "approved", "rejected", "paid", "cancelled"],
    "payroll_status" => ["draft", "generated", "finalized"],
    "printable_document_log_action" => ["print", "download"],
    "progress_report_period_type" => ["daily", "weekly", "monthly"],
    "progress_report_status" => ["draft", "submitted", "under_review", "returned", "approved"],
    "purchase_request_status" => ["draft", "pending_authorization", "approved", "rejected", "purchased", "closed"],
    "purchase_return_status" => ["draft", "pending_approval", "completed", "cancelled"],
    "report_export_format" => ["pdf", "excel", "csv"],
    "report_export_status" => ["queued", "processing", "completed", "failed"],
    "stock_alert_status" => ["open", "acknowledged", "resolved", "ignored"],
    "stock_alert_type" => ["low_stock", "out_of_stock", "excess_stock"],
    "subcontractor_contract_status" => ["draft", "active", "completed", "closed", "cancelled"],
    "subcontractor_type" => ["individual", "company"],
    "subcontractor_retention_status" => ["held", "released"],
];

// Column -> Enum Map
$colEnumMap = [
    "approval_actions.decision" => "approval_action_decision",
    "approval_instances.status" => "approval_request_status",
    "request_steps.approver_type" => "approval_step_approver_type",
    "request_steps.status" => "approval_request_step_status",
    "approval_workflow_steps.approver_type" => "approval_step_approver_type",
    "attendance_records.status" => "attendance_status",
    "attendance_records.source" => "attendance_source",
    "attendance_shifts.status" => "record_status",
    "departments.status" => "record_status",
    "designations.status" => "record_status",
    "digital_archive_records.archive_status" => "archive_status",
    "digital_signatures.signature_mode" => "digital_signature_mode",
    "documents.visibility" => "attachment_visibility",
    "document_categories.status" => "record_status",
    "employees.status" => "record_status",
    "equipment.ownership_type" => "equipment_ownership_type",
    "equipment.working_status" => "equipment_status",
    "equipment.condition_status" => "equipment_condition",
    "equipment.meter_type" => "equipment_meter_type",
    "equipment.status" => "record_status",
    "equipment_assignments.condition_on_assignment" => "equipment_condition",
    "equipment_assignments.condition_on_return" => "equipment_condition",
    "equipment_categories.status" => "record_status",
    "equipment_maintenance_histories.from_status" => "equipment_maintenance_status",
    "equipment_maintenance_histories.to_status" => "equipment_maintenance_status",
    "equipment_maintenance_plans.trigger_type" => "equipment_maintenance_trigger_type",
    "equipment_maintenance_records.status" => "equipment_maintenance_status",
    "equipment_movements.movement_type" => "equipment_movement_type",
    "equipment_movements.machine_condition" => "equipment_condition",
    "equipment_movements.working_status" => "equipment_status",
    "equipment_movements.status" => "equipment_movement_status",
    "equipment_movements.receipt_condition" => "equipment_condition",
    "equipment_movements.receipt_working_status" => "equipment_status",
    "equipment_service_reminders.reminder_type" => "equipment_meter_type",
    "equipment_status_histories.from_status" => "equipment_status",
    "equipment_status_histories.to_status" => "equipment_status",
    "equipment_status_histories.from_condition" => "equipment_condition",
    "equipment_status_histories.to_condition" => "equipment_condition",
    "inventory_transactions.transaction_type" => "inventory_transaction_type",
    "labour_weekly_payrolls.status" => "payroll_status",
    "labourers.skill_type" => "labour_skill_type",
    "labourers.status" => "record_status",
    "materials.status" => "record_status",
    "material_categories.status" => "record_status",
    "material_issue_requests.site_manager_approval_status" => "approval_decision",
    "material_issue_requests.office_admin_confirmation_status" => "approval_decision",
    "material_issue_requests.status" => "material_issue_status",
    "material_transfers.status" => "material_transfer_status",
    "material_transfer_events.from_status" => "material_transfer_status",
    "material_transfer_events.to_status" => "material_transfer_status",
    "notification_deliveries.channel" => "notification_channel",
    "notification_deliveries.status" => "notification_delivery_status",
    "notification_preferences.notification_type" => "notification_type",
    "notifications.priority" => "notification_priority",
    "occupancy_allocations.status" => "occupancy_status",
    "occupants.type" => "occupant_type",
    "occupants.status" => "record_status",
    "print_logs.action_type" => "printable_document_log_action",
    "printable_documents.archive_status" => "archive_status",
    "progress_reports.period_type" => "progress_report_period_type",
    "progress_reports.status" => "progress_report_status",
    "progress_report_status_histories.from_status" => "progress_report_status",
    "progress_report_status_histories.to_status" => "progress_report_status",
    "projects.status" => "project_status",
    "purchase_reorder_requests.status" => "purchase_request_status",
    "purchase_returns.status" => "purchase_return_status",
    "report_exports.format" => "report_export_format",
    "report_exports.status" => "report_export_status",
    "sites.status" => "project_status",
    "site_status_histories.from_status" => "project_status",
    "site_status_histories.to_status" => "project_status",
    "site_stores.status" => "record_status",
    "stock_adjustments.status" => "approval_decision",
    "stock_adjustment_items.adjustment_type" => "inventory_transaction_type",
    "stock_alerts.alert_type" => "stock_alert_type",
    "stock_alerts.status" => "stock_alert_status",
    "subcontractors.type" => "subcontractor_type",
    "subcontractors.status" => "record_status",
    "subcontractor_contracts.status" => "subcontractor_contract_status",
    "subcontractor_payment_certificates.status" => "payment_certificate_status",
    "subcontractor_retention_ledger.type" => "subcontractor_retention_status",
    "subcontractor_retention_ledger.status" => "subcontractor_retention_status",
    "suppliers.status" => "record_status",
    "units_of_measure.status" => "record_status",
    "users.gender" => "gender_type",
    "attachments.category" => "attachment_category",
];

// TableGroups configuration (using valid alphanumeric DBML identifiers without leading numbers)
$groups = [
    "Auth_and_Security" => [
        "users", "roles", "permissions", "model_has_roles", "model_has_permissions",
        "role_has_permissions", "user_site_access", "personal_access_tokens",
        "password_reset_tokens", "sessions"
    ],
    "Projects_and_Sites" => [
        "projects", "sites", "site_stores", "site_status_histories", "site_manager_assignments"
    ],
    "HR_and_Staff" => [
        "departments", "designations", "employees", "employee_site_assignments",
        "attendance_shifts", "attendance_records", "attendance_change_logs",
        "occupants", "occupancy_allocations"
    ],
    "Labour_and_Payroll" => [
        "labourers", "labour_attendances", "labour_weekly_payrolls", "labour_weekly_payroll_lines"
    ],
    "Subcontractors_and_Contracts" => [
        "subcontractors", "subcontractor_contracts", "subcontractor_payment_certificates",
        "subcontractor_advances", "subcontractor_retention_ledger"
    ],
    "Inventory_and_Materials" => [
        "units_of_measure", "material_categories", "materials", "suppliers",
        "site_material_stocks", "inventory_transactions", "stock_adjustments",
        "stock_adjustment_items", "stock_alerts"
    ],
    "Procurement_and_Purchasing" => [
        "purchase_reorder_requests", "purchase_reorder_items", "purchase_receipts",
        "purchase_receipt_items", "purchase_returns", "purchase_return_items"
    ],
    "Material_Issuance_and_Transfers" => [
        "material_issue_requests", "material_issue_items", "material_issue_receipts",
        "material_issue_returns", "material_issue_return_items", "material_transfers",
        "material_transfer_items", "material_transfer_events"
    ],
    "Equipment_Management" => [
        "equipment_categories", "equipment", "equipment_assignments", "equipment_movements",
        "equipment_meter_readings", "equipment_status_histories", "equipment_maintenance_plans",
        "equipment_maintenance_records", "equipment_maintenance_cost_items",
        "equipment_maintenance_histories", "equipment_service_reminders"
    ],
    "Progress_Reporting" => [
        "progress_reports", "progress_report_work_items", "progress_report_issue_items",
        "progress_report_status_histories"
    ],
    "Approval_Engine" => [
        "approval_workflows", "approval_workflow_steps", "approval_instances",
        "approval_actions", "request_steps"
    ],
    "Documents_and_Media" => [
        "media_categories", "media_folders", "media", "attachments",
        "document_categories", "document_folders", "documents",
        "document_versions", "file_download_logs"
    ],
    "Print_Signatures_and_Archives" => [
        "printable_documents", "print_logs", "digital_signatures", "digital_archive_records"
    ],
    "Notifications_and_Alerts" => [
        "notifications", "notification_deliveries", "notification_preferences", "push_subscriptions"
    ],
    "System_and_Reports" => [
        "company_profiles", "languages", "general_settings", "document_sequences",
        "saved_reports", "report_exports", "system_logs", "activity_log",
        "jobs", "job_batches", "failed_jobs", "cache", "cache_locks", "migrations"
    ]
];

// Descriptive Notes for all 107 Tables
$tableNotes = [
    "users" => "System users including administrators, site managers, supervisors, and employees",
    "roles" => "Spatie authorization roles defining organizational access tiers",
    "permissions" => "Fine-grained system permissions assigned to roles or users",
    "model_has_roles" => "Polymorphic pivot linking users/models to their assigned roles",
    "model_has_permissions" => "Polymorphic pivot linking users/models directly to specific permissions",
    "role_has_permissions" => "Pivot mapping permissions assigned to each role",
    "user_site_access" => "Scoped site access control allowing users to manage designated sites",
    "personal_access_tokens" => "Sanctum API tokens for mobile app and API authentication",
    "password_reset_tokens" => "Security tokens for account password recovery",
    "sessions" => "Active user web sessions and state store",

    "projects" => "Master construction projects containing multiple construction sites",
    "sites" => "Specific construction site locations under a project",
    "site_stores" => "Material warehouses and storage facilities situated at construction sites",
    "site_status_histories" => "Audit trail of site lifecycle status changes",
    "site_manager_assignments" => "Historical record of assigned site project managers",

    "departments" => "Corporate and operational divisions/departments",
    "designations" => "Job titles and hierarchical positions within departments",
    "employees" => "Staff members, site engineers, supervisors, and administrative personnel",
    "employee_site_assignments" => "Deployment assignments of employees to specific construction sites",
    "attendance_shifts" => "Work shift schedules (morning, evening, night) with grace periods",
    "attendance_records" => "Daily employee attendance logs, check-in/out, GPS and biometric flags",
    "attendance_change_logs" => "Manager correction and override history for employee attendance",
    "occupants" => "Personnel and guests occupying site accommodations or facilities",
    "occupancy_allocations" => "Room/facility bed allocations and duration for site occupants",

    "labourers" => "Daily wage labourers and tradesmen working on site",
    "labour_attendances" => "Daily muster roll attendance and work units for site labourers",
    "labour_weekly_payrolls" => "Weekly payroll summaries and calculations for site labourers",
    "labour_weekly_payroll_lines" => "Individual line items for labourer weekly pay, OT, and deductions",

    "subcontractors" => "External trade contractors, specialty firms, and labor suppliers",
    "subcontractor_contracts" => "Legally binding subcontracts awarded for site scopes of work",
    "subcontractor_payment_certificates" => "Interim Payment Certificates (IPC) and bill verifications",
    "subcontractor_advances" => "Mobilization and cash advances issued against subcontracts",
    "subcontractor_retention_ledger" => "Ledger tracking retention money held and released on contracts",

    "units_of_measure" => "Standard metric/imperial units (bags, kg, tons, meters, cft, etc.)",
    "material_categories" => "Hierarchical categorization for building materials and supplies",
    "materials" => "Master catalog of construction materials, SKU, minimum threshold levels",
    "suppliers" => "Approved vendors and suppliers providing materials and equipment",
    "site_material_stocks" => "Live inventory stock levels per material per site warehouse",
    "inventory_transactions" => "Immutable audit ledger of every stock movement, receipt, or issuance",
    "stock_adjustments" => "Stock adjustment vouchers for stocktaking variances and corrections",
    "stock_adjustment_items" => "Line items for stock adjustment vouchers",
    "stock_alerts" => "Automated alerts triggered when stock falls below reorder thresholds",

    "purchase_reorder_requests" => "Material purchase requisitions initiated by site or procurement",
    "purchase_reorder_items" => "Material items, requested quantities, and estimates on requisitions",
    "purchase_receipts" => "Goods Received Notes (GRN) recording delivered items into store",
    "purchase_receipt_items" => "Item lines on Goods Received Notes with received/accepted quantities",
    "purchase_returns" => "Return to vendor (RTV) documents for rejected or excess materials",
    "purchase_return_items" => "Line items of materials returned to suppliers",

    "material_issue_requests" => "Store requisition requests to consume materials on site work packages",
    "material_issue_items" => "Specific materials and quantities requested for issuance",
    "material_issue_receipts" => "Issued gate pass / store delivery receipts confirming handover",
    "material_issue_returns" => "Material returns back to store from site work surpluses",
    "material_issue_return_items" => "Surplus material items returned into warehouse",
    "material_transfers" => "Inter-site material transfers dispatching stock from one site to another",
    "material_transfer_items" => "Inventory items in transit between construction sites",
    "material_transfer_events" => "Lifecycle milestone events for inter-site material transfers",

    "equipment_categories" => "Equipment classifications (earthmoving, concrete, lifting, power, etc.)",
    "equipment" => "Heavy machinery, vehicles, and capital tool assets inventory",
    "equipment_assignments" => "Assignment records of equipment to sites and site operators",
    "equipment_movements" => "Waybills and gate passes for equipment transit between sites/depots",
    "equipment_meter_readings" => "Odometer and engine hour log readings for preventive maintenance",
    "equipment_status_histories" => "Historical log of equipment operational condition and status",
    "equipment_maintenance_plans" => "Preventive maintenance schedules based on hours/km or calendar",
    "equipment_maintenance_records" => "Maintenance work orders, servicing logs, and repairs performed",
    "equipment_maintenance_cost_items" => "Spare parts, lubricants, and technician cost breakdowns",
    "equipment_maintenance_histories" => "Workflow progression status transitions for maintenance tasks",
    "equipment_service_reminders" => "Automated service reminder alerts due to meter thresholds",

    "progress_reports" => "Daily and weekly site construction progress report submissions",
    "progress_report_work_items" => "Completed work packages, quantities achieved, and milestone progress",
    "progress_report_issue_items" => "Site bottlenecks, obstacles, safety hazards, and delay factors",
    "progress_report_status_histories" => "Review and sign-off progression of progress reports",

    "approval_workflows" => "Configured multi-step approval workflow blueprints for business documents",
    "approval_workflow_steps" => "Sequential stages and authorized roles/users for approval workflows",
    "approval_instances" => "Runtime approval request instances attached to documents",
    "approval_actions" => "Individual reviewer decisions (approved, returned, rejected) with comments",
    "request_steps" => "Execution step tracking for runtime approval workflow instances",

    "media_categories" => "Taxonomy categories for stored images and media assets",
    "media_folders" => "Virtual folder tree hierarchy for media gallery organization",
    "media" => "Spatie media library file assets metadata and disk paths",
    "attachments" => "Polymorphic file attachments linked to any system entity",
    "document_categories" => "Classification tags for formal engineering and contract documents",
    "document_folders" => "Hierarchical folder tree for technical documentation and drawings",
    "documents" => "Technical drawings, contracts, specification docs, and transmittals",
    "document_versions" => "Version control revisions and file checksums for managed documents",
    "file_download_logs" => "Security access audit log of user document downloads",

    "printable_documents" => "Generated print-ready PDF certificates, vouchers, and reports",
    "print_logs" => "Audit log tracking physical print actions and PDF downloads",
    "digital_signatures" => "Cryptographic signatures and biometric/drawn sign-offs on documents",
    "digital_archive_records" => "Immutable long-term compliance archive records with checksum verification",

    "notifications" => "System notifications and event alerts dispatched to users",
    "notification_deliveries" => "Multi-channel dispatch logs (in-app, email, SMS, WhatsApp, push)",
    "notification_preferences" => "User notification subscription preferences by event type",
    "push_subscriptions" => "Web Push (W3C standard) subscription endpoints and keys",

    "company_profiles" => "Corporate profile, tax registrations, branding, and contact details",
    "languages" => "Supported UI localization languages",
    "general_settings" => "System-wide configuration settings and key-value parameters",
    "document_sequences" => "Document auto-numbering prefixes and sequential counters (PO, GRN, IPC, etc.)",
    "saved_reports" => "Custom configured reporting templates and parameter presets",
    "report_exports" => "Background async report generation queue and downloaded artifact paths",
    "system_logs" => "API request/response audit trails, error diagnostics, and exception logs",
    "activity_log" => "Spatie user activity audit trail tracking model creations/updates/deletions",
    "jobs" => "Laravel background queue job worker tasks",
    "job_batches" => "Batch processing records for aggregated queue jobs",
    "failed_jobs" => "Dead letter queue recording failed background tasks",
    "cache" => "Framework key-value application cache storage",
    "cache_locks" => "Distributed atomic cache locks for concurrency control",
    "migrations" => "Laravel database schema versioning migration records"
];

// Helper to normalize MySQL types to DBML types
function normalizeType(string $rawType, string $dataType): string {
    $raw = strtolower(trim($rawType));
    if ($raw === 'tinyint(1)') {
        return 'boolean';
    }
    if (str_starts_with($raw, 'tinyint')) {
        return 'tinyint';
    }
    if (str_starts_with($raw, 'smallint')) {
        return 'smallint';
    }
    if (str_starts_with($raw, 'mediumint')) {
        return 'int';
    }
    if (str_starts_with($raw, 'bigint')) {
        return 'bigint';
    }
    if (str_starts_with($raw, 'int')) {
        return 'int';
    }
    if (str_starts_with($raw, 'varchar') || str_starts_with($raw, 'char')) {
        return $raw;
    }
    if (str_contains($raw, 'decimal')) {
        return $raw;
    }
    if ($raw === 'double' || $raw === 'float') {
        return $raw;
    }
    if (str_contains($raw, 'text')) {
        return 'text';
    }
    if ($raw === 'json') {
        return 'json';
    }
    if ($raw === 'date') {
        return 'date';
    }
    if ($raw === 'time') {
        return 'time';
    }
    if ($raw === 'timestamp' || $raw === 'datetime') {
        return 'timestamp';
    }
    return $rawType;
}

// Fetch all columns
$colsStmt = $pdo->query("
    SELECT TABLE_NAME, COLUMN_NAME, DATA_TYPE, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, COLUMN_COMMENT
    FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = 'capitalicon_construction'
    ORDER BY TABLE_NAME, ORDINAL_POSITION
");
$allColumns = [];
while ($row = $colsStmt->fetch(PDO::FETCH_ASSOC)) {
    $allColumns[$row['TABLE_NAME']][] = $row;
}

// Fetch primary keys
$pksStmt = $pdo->query("
    SELECT TABLE_NAME, COLUMN_NAME, ORDINAL_POSITION
    FROM information_schema.KEY_COLUMN_USAGE
    WHERE TABLE_SCHEMA = 'capitalicon_construction' AND CONSTRAINT_NAME = 'PRIMARY'
    ORDER BY TABLE_NAME, ORDINAL_POSITION
");
$primaryKeys = [];
while ($row = $pksStmt->fetch(PDO::FETCH_ASSOC)) {
    $primaryKeys[$row['TABLE_NAME']][] = $row['COLUMN_NAME'];
}

// Fetch unique constraints
$uniqueStmt = $pdo->query("
    SELECT tc.TABLE_NAME, tc.CONSTRAINT_NAME, kcu.COLUMN_NAME, kcu.ORDINAL_POSITION
    FROM information_schema.TABLE_CONSTRAINTS tc
    JOIN information_schema.KEY_COLUMN_USAGE kcu 
      ON tc.CONSTRAINT_NAME = kcu.CONSTRAINT_NAME 
      AND tc.TABLE_SCHEMA = kcu.TABLE_SCHEMA 
      AND tc.TABLE_NAME = kcu.TABLE_NAME
    WHERE tc.TABLE_SCHEMA = 'capitalicon_construction' 
      AND tc.CONSTRAINT_TYPE = 'UNIQUE'
    ORDER BY tc.TABLE_NAME, tc.CONSTRAINT_NAME, kcu.ORDINAL_POSITION
");
$uniqueConstraints = [];
while ($row = $uniqueStmt->fetch(PDO::FETCH_ASSOC)) {
    $uniqueConstraints[$row['TABLE_NAME']][$row['CONSTRAINT_NAME']][] = $row['COLUMN_NAME'];
}

// Single-column unique constraints
$singleUniques = [];
$compositeUniques = [];
foreach ($uniqueConstraints as $table => $constraints) {
    foreach ($constraints as $cName => $cols) {
        if (count($cols) === 1) {
            $singleUniques[$table][$cols[0]] = true;
        } else {
            $compositeUniques[$table][] = [
                'name' => $cName,
                'columns' => $cols
            ];
        }
    }
}

// Fetch foreign keys
$fksStmt = $pdo->query("
    SELECT 
        k.TABLE_NAME, 
        k.COLUMN_NAME, 
        k.REFERENCED_TABLE_NAME, 
        k.REFERENCED_COLUMN_NAME,
        rc.DELETE_RULE,
        rc.UPDATE_RULE
    FROM information_schema.KEY_COLUMN_USAGE k
    JOIN information_schema.REFERENTIAL_CONSTRAINTS rc 
      ON k.CONSTRAINT_NAME = rc.CONSTRAINT_NAME 
      AND k.CONSTRAINT_SCHEMA = rc.CONSTRAINT_SCHEMA
    WHERE k.TABLE_SCHEMA = 'capitalicon_construction' 
      AND k.REFERENCED_TABLE_NAME IS NOT NULL
    ORDER BY k.TABLE_NAME, k.COLUMN_NAME
");
$foreignKeys = $fksStmt->fetchAll(PDO::FETCH_ASSOC);

function buildDbmlContent(
    array $selectedGroups,
    array $enums,
    array $colEnumMap,
    array $groups,
    array $allColumns,
    array $primaryKeys,
    array $singleUniques,
    array $compositeUniques,
    array $foreignKeys,
    array $tableNotes,
    string $title
): string {
    $allowedTables = [];
    foreach ($selectedGroups as $grp) {
        if (isset($groups[$grp])) {
            foreach ($groups[$grp] as $t) {
                $allowedTables[$t] = true;
            }
        }
    }

    $out = [];
    $out[] = "// ============================================================================";
    $out[] = "// {$title}";
    $out[] = "// Generated for: dbdiagram.io (DBML v2)";
    $out[] = "// Database: MySQL 8.0 / Laravel 12";
    $out[] = "// Total Tables: " . count($allowedTables);
    $out[] = "// Generated at: " . date("Y-m-d H:i:s T");
    $out[] = "// ============================================================================\n";

    // Enums
    $usedEnums = [];
    foreach ($allowedTables as $t => $dummy) {
        if (isset($allColumns[$t])) {
            foreach ($allColumns[$t] as $col) {
                $k = "{$t}.{$col['COLUMN_NAME']}";
                if (isset($colEnumMap[$k])) {
                    $usedEnums[$colEnumMap[$k]] = true;
                }
            }
        }
    }

    $out[] = "// ============================================================================";
    $out[] = "// 1. ENUMS DEFINITIONS";
    $out[] = "// ============================================================================\n";

    foreach ($enums as $enumName => $values) {
        if (count($selectedGroups) < count($groups) && !isset($usedEnums[$enumName])) {
            continue;
        }
        $out[] = "enum {$enumName} {";
        foreach ($values as $val) {
            if (preg_match('/[^a-zA-Z0-9_]/', $val)) {
                $out[] = "  \"{$val}\"";
            } else {
                $out[] = "  {$val}";
            }
        }
        $out[] = "}\n";
    }

    // TableGroups
    $out[] = "// ============================================================================";
    $out[] = "// 2. TABLE GROUPS";
    $out[] = "// ============================================================================\n";

    foreach ($selectedGroups as $groupName) {
        if (!isset($groups[$groupName])) continue;
        $cleanGroupName = preg_replace('/[^a-zA-Z0-9_]/', '_', $groupName);
        $out[] = "TableGroup {$cleanGroupName} {";
        foreach ($groups[$groupName] as $t) {
            $out[] = "  {$t}";
        }
        $out[] = "}\n";
    }

    // Tables
    $out[] = "// ============================================================================";
    $out[] = "// 3. TABLES DEFINITIONS";
    $out[] = "// ============================================================================\n";

    foreach ($selectedGroups as $groupName) {
        if (!isset($groups[$groupName])) continue;
        $out[] = "// ----------------------------------------------------------------------------";
        $out[] = "// Group: {$groupName}";
        $out[] = "// ----------------------------------------------------------------------------\n";

        foreach ($groups[$groupName] as $tableName) {
            if (!isset($allColumns[$tableName])) continue;

            $tableCols = $allColumns[$tableName];
            $tablePks = $primaryKeys[$tableName] ?? [];
            $isCompositePk = count($tablePks) > 1;

            $tableNote = $tableNotes[$tableName] ?? "";
            $tableNoteStr = !empty($tableNote) ? " [note: '{$tableNote}']" : "";

            $out[] = "Table {$tableName}{$tableNoteStr} {";

            foreach ($tableCols as $col) {
                $colName = $col['COLUMN_NAME'];
                $rawType = $col['COLUMN_TYPE'];
                $dataType = $col['DATA_TYPE'];
                $isNullable = ($col['IS_NULLABLE'] === 'YES');
                $default = $col['COLUMN_DEFAULT'];
                $extra = $col['EXTRA'];
                $comment = $col['COLUMN_COMMENT'];

                $key = "{$tableName}.{$colName}";
                if (isset($colEnumMap[$key])) {
                    $finalType = $colEnumMap[$key];
                } else {
                    $finalType = normalizeType($rawType, $dataType);
                }

                $attrs = [];

                $isPk = in_array($colName, $tablePks, true);
                if ($isPk && !$isCompositePk) {
                    if (str_contains(strtolower($extra), 'auto_increment')) {
                        $attrs[] = "pk";
                        $attrs[] = "increment";
                    } else {
                        $attrs[] = "pk";
                    }
                }

                if (isset($singleUniques[$tableName][$colName]) && !$isPk) {
                    $attrs[] = "unique";
                }

                if (!$isNullable && !$isPk) {
                    $attrs[] = "not null";
                }

                if ($default !== null) {
                    $trimmedDef = trim($default);
                    if (strtoupper($trimmedDef) === 'CURRENT_TIMESTAMP' || str_contains(strtoupper($trimmedDef), 'CURRENT_TIMESTAMP')) {
                        $attrs[] = "default: `now()`";
                    } elseif ($finalType === 'boolean') {
                        $boolVal = ($trimmedDef === '1' || strtolower($trimmedDef) === 'true') ? 'true' : 'false';
                        $attrs[] = "default: {$boolVal}";
                    } elseif (is_numeric($trimmedDef)) {
                        $attrs[] = "default: {$trimmedDef}";
                    } else {
                        $cleanDef = addcslashes($trimmedDef, "'");
                        $attrs[] = "default: '{$cleanDef}'";
                    }
                }

                if (!empty($comment)) {
                    $cleanComment = addcslashes($comment, "'");
                    $attrs[] = "note: '{$cleanComment}'";
                }

                $attrStr = !empty($attrs) ? " [" . implode(", ", $attrs) . "]" : "";
                $out[] = "  {$colName} {$finalType}{$attrStr}";
            }

            $hasIndexes = false;
            $indexLines = [];

            if ($isCompositePk) {
                $pkColsStr = "(" . implode(", ", $tablePks) . ")";
                $indexLines[] = "    {$pkColsStr} [pk]";
                $hasIndexes = true;
            }

            if (isset($compositeUniques[$tableName])) {
                foreach ($compositeUniques[$tableName] as $cIdx) {
                    $colsStr = "(" . implode(", ", $cIdx['columns']) . ")";
                    $indexLines[] = "    {$colsStr} [unique, name: '{$cIdx['name']}']";
                    $hasIndexes = true;
                }
            }

            if ($hasIndexes) {
                $out[] = "";
                $out[] = "  indexes {";
                foreach ($indexLines as $il) {
                    $out[] = $il;
                }
                $out[] = "  }";
            }

            $out[] = "}\n";
        }
    }

    // Relationships
    $out[] = "// ============================================================================";
    $out[] = "// 4. RELATIONSHIPS (FOREIGN KEYS)";
    $out[] = "// ============================================================================\n";

    $fksByTable = [];
    $totalFksAdded = 0;
    foreach ($foreignKeys as $fk) {
        $srcTable = $fk['TABLE_NAME'];
        $refTable = $fk['REFERENCED_TABLE_NAME'];

        // Only include if both tables are in this DBML file
        if (isset($allowedTables[$srcTable]) && isset($allowedTables[$refTable])) {
            $fksByTable[$srcTable][] = $fk;
            $totalFksAdded++;
        }
    }

    foreach ($fksByTable as $table => $fks) {
        $out[] = "// {$table} relations";
        foreach ($fks as $fk) {
            $parentTable = $fk['REFERENCED_TABLE_NAME'];
            $parentCol = $fk['REFERENCED_COLUMN_NAME'];
            $childCol = $fk['COLUMN_NAME'];
            $delRule = strtoupper($fk['DELETE_RULE']);

            $settings = [];
            if ($delRule === 'CASCADE') {
                $settings[] = "delete: cascade";
            } elseif ($delRule === 'SET NULL') {
                $settings[] = "delete: set null";
            } elseif ($delRule === 'RESTRICT') {
                $settings[] = "delete: restrict";
            }

            $settingStr = !empty($settings) ? " [" . implode(", ", $settings) . "]" : "";
            $out[] = "Ref: {$table}.{$childCol} > {$parentTable}.{$parentCol}{$settingStr}";
        }
        $out[] = "";
    }

    return implode("\n", $out);
}

// 1. Generate Master DBML with all 107 tables and 15 groups
$allGroupNames = array_keys($groups);
$masterContent = buildDbmlContent(
    $allGroupNames,
    $enums,
    $colEnumMap,
    $groups,
    $allColumns,
    $primaryKeys,
    $singleUniques,
    $compositeUniques,
    $foreignKeys,
    $tableNotes,
    "CapitalIcon Construction ERP - Complete Master Database Schema (107 Tables)"
);

file_put_contents("/home/user/project/construction_mirror/docs/database_schema.dbml", $masterContent);
echo "Generated master: docs/database_schema.dbml (" . strlen($masterContent) . " bytes)\n";

// 2. Generate Subsystem DBML modules for quick visualization
@mkdir("/home/user/project/construction_mirror/docs/dbml", 0755, true);

$subsystems = [
    "01_projects_sites_hr_labour" => [
        "title" => "Projects, Sites, HR, Staff & Labour Management Subsystem",
        "groups" => ["Auth_and_Security", "Projects_and_Sites", "HR_and_Staff", "Labour_and_Payroll"]
    ],
    "02_inventory_procurement_materials" => [
        "title" => "Materials, Inventory, Purchasing & Transfer Subsystem",
        "groups" => ["Projects_and_Sites", "Inventory_and_Materials", "Procurement_and_Purchasing", "Material_Issuance_and_Transfers"]
    ],
    "03_equipment_and_maintenance" => [
        "title" => "Heavy Equipment, Movements & Maintenance Subsystem",
        "groups" => ["Projects_and_Sites", "Equipment_Management"]
    ],
    "04_subcontractors_billing_progress_approval" => [
        "title" => "Subcontractors, Billing, Site Progress & Approval Engine Subsystem",
        "groups" => ["Projects_and_Sites", "Subcontractors_and_Contracts", "Progress_Reporting", "Approval_Engine"]
    ],
    "05_documents_signatures_notifications_system" => [
        "title" => "DMS, Media, Signatures, Archives & Notifications Subsystem",
        "groups" => ["Auth_and_Security", "Documents_and_Media", "Print_Signatures_and_Archives", "Notifications_and_Alerts", "System_and_Reports"]
    ],
];

foreach ($subsystems as $subFile => $info) {
    $subContent = buildDbmlContent(
        $info['groups'],
        $enums,
        $colEnumMap,
        $groups,
        $allColumns,
        $primaryKeys,
        $singleUniques,
        $compositeUniques,
        $foreignKeys,
        $tableNotes,
        "CapitalIcon Construction ERP - " . $info['title']
    );
    $path = "/home/user/project/construction_mirror/docs/dbml/{$subFile}.dbml";
    file_put_contents($path, $subContent);
    echo "Generated subsystem: {$path} (" . strlen($subContent) . " bytes)\n";
}

echo "All DBML files successfully generated!\n";
