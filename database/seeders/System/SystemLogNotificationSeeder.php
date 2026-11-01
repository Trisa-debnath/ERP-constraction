<?php

namespace Database\Seeders\System;

use App\Enums\ArchiveStatus;
use App\Enums\DigitalSignatureMode;
use App\Enums\NotificationChannel;
use App\Enums\NotificationDeliveryStatus;
use App\Enums\NotificationPriority;
use App\Enums\NotificationType;
use App\Enums\ReportExportFormat;
use App\Enums\ReportExportStatus;
use App\Models\DigitalArchiveRecord;
use App\Models\DigitalSignature;
use App\Models\DocumentVersion;
use App\Models\FileDownloadLog;
use App\Models\MaterialIssueReceipt;
use App\Models\MaterialTransfer;
use App\Models\NotificationDelivery;
use App\Models\NotificationPreference;
use App\Models\PrintLog;
use App\Models\PrintableDocument;
use App\Models\PurchaseReceipt;
use App\Models\ReportExport;
use App\Models\SavedReport;
use App\Models\Site;
use App\Models\SubcontractorPaymentCertificate;
use App\Models\SystemLog;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity;

class SystemLogNotificationSeeder extends Seeder
{
    public function run(): void
    {
        $site = Site::query()->where('site_code', 'SITE-MT-A')->first() ?? Site::query()->first();
        $admin = User::query()->where('email', env('SUPER_ADMIN_EMAIL', 'admin@erp.com'))->first() ?? User::query()->first();
        $siteManager = User::query()->where('email', 'mahmudul.islam@capitalicon.test')->first() ?? $admin;
        $inventoryManager = User::query()->where('email', 'inventory@capitalicon.test')->first() ?? $admin;
        $siteOfficeAdmin = User::query()->where('email', 'siteoffice@capitalicon.test')->first() ?? $admin;
        $supervisor = User::query()->where('email', 'salma.begum@capitalicon.test')->first() ?? $admin;

        if (! $site || ! $admin) {
            $this->command?->warn('SystemLogNotificationSeeder skipped — site or admin not found.');

            return;
        }

        // -------------------------------------------------------------
        // 1. Notification Preferences
        // -------------------------------------------------------------
        if (! NotificationPreference::query()->exists()) {
            $users = User::query()->get();
            $types = [
                NotificationType::LowStockAlert->value,
                NotificationType::ApprovalPending->value,
                NotificationType::ApprovalCompleted->value,
                NotificationType::MaterialIssuanceStage->value,
                NotificationType::MaterialTransferStage->value,
                NotificationType::ProgressReview->value,
                NotificationType::MaintenanceReminder->value,
            ];

            foreach ($users as $user) {
                foreach ($types as $type) {
                    NotificationPreference::query()->firstOrCreate([
                        'user_id' => $user->id,
                        'site_id' => $site->id,
                        'notification_type' => $type,
                    ], [
                        'in_app_enabled' => true,
                        'email_enabled' => true,
                        'sms_enabled' => false,
                        'whatsapp_enabled' => false,
                        'push_enabled' => false,
                    ]);
                }
            }
        }

        // -------------------------------------------------------------
        // 2. User Notifications & Deliveries (14 Notifications)
        // -------------------------------------------------------------
        $notificationsData = [
            [
                'user_id' => $inventoryManager->id,
                'site_id' => $site->id,
                'type' => NotificationType::LowStockAlert,
                'title' => 'Low Stock Alert: Portland Cement (PCC 50kg)',
                'message' => 'Store Main Material Yard has only 33 bags remaining. Reorder threshold is 50 bags.',
                'priority' => NotificationPriority::High,
                'dedupe_key' => 'low_stock_pcc_'.now()->toDateString(),
                'read_at' => null,
            ],
            [
                'user_id' => $inventoryManager->id,
                'site_id' => $site->id,
                'type' => NotificationType::LowStockAlert,
                'title' => 'Stock Depletion: 20mm Deformed Steel Rebar',
                'message' => 'Zero balance detected in Metro Tower North Yard after retaining wall cage fabrication.',
                'priority' => NotificationPriority::High,
                'dedupe_key' => 'low_stock_rebar20_'.now()->toDateString(),
                'read_at' => null,
            ],
            [
                'user_id' => $siteManager->id,
                'site_id' => $site->id,
                'type' => NotificationType::ApprovalPending,
                'title' => 'Pending Approval: Material Issue Requisition MIS-2026-0002',
                'message' => 'Requisition for 80m electrical conduits submitted by Supervisor Salma Begum requires your authorization.',
                'priority' => NotificationPriority::Normal,
                'dedupe_key' => 'approval_pending_mis2_'.now()->toDateString(),
                'read_at' => null,
            ],
            [
                'user_id' => $siteManager->id,
                'site_id' => $site->id,
                'type' => NotificationType::ApprovalPending,
                'title' => 'Inter-Site Transfer Awaiting Departure Dispatch: MTR-2026-0004',
                'message' => 'Transfer of 120 scaffolding pipes to Metro Tower Beta requires gate dispatch sign-off.',
                'priority' => NotificationPriority::Normal,
                'dedupe_key' => 'approval_mtr4_'.now()->toDateString(),
                'read_at' => null,
            ],
            [
                'user_id' => $siteOfficeAdmin->id,
                'site_id' => $site->id,
                'type' => NotificationType::ApprovalPending,
                'title' => 'Subcontractor IPC Submitted: Apex Electrical',
                'message' => 'Interim Payment Certificate SPC-2026-0002 (BDT 480,000 gross) submitted for verification.',
                'priority' => NotificationPriority::Normal,
                'dedupe_key' => 'approval_spc2_'.now()->toDateString(),
                'read_at' => now()->subHours(2),
            ],
            [
                'user_id' => $siteOfficeAdmin->id,
                'site_id' => $site->id,
                'type' => NotificationType::ApprovalPending,
                'title' => 'Subcontractor Mobilization Advance Request: Bengal Shoring',
                'message' => 'Mobilization advance of BDT 500,000 requested under contract CNT-MTA-001.',
                'priority' => NotificationPriority::High,
                'dedupe_key' => 'advance_bengal_'.now()->toDateString(),
                'read_at' => now()->subHours(5),
            ],
            [
                'user_id' => $siteManager->id,
                'site_id' => $site->id,
                'type' => NotificationType::MaintenanceReminder,
                'title' => 'Preventive Maintenance Due: Perkins 150kVA Generator',
                'message' => '150-hour routine engine lube and filter service is due within 50 operating hours.',
                'priority' => NotificationPriority::Normal,
                'dedupe_key' => 'maint_perkins_'.now()->toDateString(),
                'read_at' => now()->subDay(),
            ],
            [
                'user_id' => $siteManager->id,
                'site_id' => $site->id,
                'type' => NotificationType::MaintenanceReminder,
                'title' => 'Preventive Maintenance Overdue: Sany 37m Concrete Boom Pump',
                'message' => 'Concrete pump pipe wall thickness ultrasonic test and hydraulic oil check overdue.',
                'priority' => NotificationPriority::High,
                'dedupe_key' => 'maint_sany_'.now()->toDateString(),
                'read_at' => null,
            ],
            [
                'user_id' => $admin->id,
                'site_id' => $site->id,
                'type' => NotificationType::ProgressReview,
                'title' => 'Daily Site Diary Approved: Metro Tower Alpha',
                'message' => 'Site Diary for yesterday approved by Site Manager Mahmudul Islam. 42 cu.m column concrete poured.',
                'priority' => NotificationPriority::Low,
                'dedupe_key' => 'diary_appr_'.now()->subDay()->toDateString(),
                'read_at' => now()->subHours(4),
            ],
            [
                'user_id' => $admin->id,
                'site_id' => $site->id,
                'type' => NotificationType::ProgressReview,
                'title' => 'Weekly Progress Report Ready for Management Review',
                'message' => 'Cumulative site progress stands at 38.2% vs planned 37.0%. Basement substructure completed.',
                'priority' => NotificationPriority::Normal,
                'dedupe_key' => 'weekly_prog_'.now()->subDays(2)->toDateString(),
                'read_at' => now()->subDay(),
            ],
            [
                'user_id' => $supervisor->id,
                'site_id' => $site->id,
                'type' => NotificationType::ApprovalCompleted,
                'title' => 'Requisition Approved: MIS-2026-0001',
                'message' => 'Requisition for 40 bags cement and 12 acrow props approved by Site Manager. Ready for store collection.',
                'priority' => NotificationPriority::Normal,
                'dedupe_key' => 'req_appr_mis1_'.now()->toDateString(),
                'read_at' => now()->subHours(6),
            ],
            [
                'user_id' => $supervisor->id,
                'site_id' => $site->id,
                'type' => NotificationType::ApprovalPending,
                'title' => 'Progress Report Returned for Revision: Sector 9 Site',
                'message' => 'Please attach slump test records and cube tags before resubmitting TP-01 report.',
                'priority' => NotificationPriority::High,
                'dedupe_key' => 'rep_returned_'.now()->toDateString(),
                'read_at' => null,
            ],
            [
                'user_id' => $inventoryManager->id,
                'site_id' => $site->id,
                'type' => NotificationType::MaterialTransferStage,
                'title' => 'Material Transfer Arrived: MTR-2026-0001',
                'message' => 'Truck DM-TA-11-2045 carrying 50 acrow props arrived at Metro Tower Beta. Receiving inspection completed.',
                'priority' => NotificationPriority::Normal,
                'dedupe_key' => 'mtr1_arrived_'.now()->toDateString(),
                'read_at' => now()->subDays(2),
            ],
            [
                'user_id' => $siteOfficeAdmin->id,
                'site_id' => $site->id,
                'type' => NotificationType::ApprovalCompleted,
                'title' => 'Interim Payment Certificate Paid: SPC-2026-0001',
                'message' => 'Disbursement of BDT 1,215,000 to Bengal Shoring & Piling successfully recorded by Head Office accounts.',
                'priority' => NotificationPriority::Normal,
                'dedupe_key' => 'spc1_paid_'.now()->toDateString(),
                'read_at' => now()->subDays(3),
            ],
        ];

        foreach ($notificationsData as $nData) {
            $notif = UserNotification::query()->firstOrCreate(
                ['dedupe_key' => $nData['dedupe_key']],
                $nData
            );

            NotificationDelivery::query()->firstOrCreate(
                ['notification_id' => $notif->id, 'channel' => NotificationChannel::InApp->value],
                [
                    'recipient' => $notif->user?->email,
                    'status' => $notif->read_at ? NotificationDeliveryStatus::Read->value : NotificationDeliveryStatus::Delivered->value,
                    'attempted_at' => now()->subHours(5),
                    'delivered_at' => now()->subHours(5),
                ]
            );
        }

        // -------------------------------------------------------------
        // 3. System Logs (30 Realistic Audit Logs)
        // -------------------------------------------------------------
        $actions = [
            ['action' => 'User logged into site dashboard', 'method' => 'POST', 'url' => '/admin/login', 'route_name' => 'admin.login', 'status' => 302, 'user' => $siteManager],
            ['action' => 'Viewed site material stocks', 'method' => 'GET', 'url' => '/admin/inventory/stocks', 'route_name' => 'admin.inventory.stocks.index', 'status' => 200, 'user' => $inventoryManager],
            ['action' => 'Created purchase reorder request PRR-2026-0001', 'method' => 'POST', 'url' => '/admin/purchasing/reorders', 'route_name' => 'admin.purchasing.reorders.store', 'status' => 302, 'user' => $inventoryManager],
            ['action' => 'Approved material issue request MIS-2026-0001', 'method' => 'POST', 'url' => '/admin/material-issuances/1/approve', 'route_name' => 'admin.material-issuances.approve', 'status' => 200, 'user' => $siteManager],
            ['action' => 'Recorded excavator hour meter reading 1448.5h', 'method' => 'POST', 'url' => '/admin/equipment/meter-readings', 'route_name' => 'admin.equipment.meter-readings.store', 'status' => 302, 'user' => $admin],
            ['action' => 'Generated weekly site muster payroll', 'method' => 'POST', 'url' => '/admin/labour/payrolls/generate', 'route_name' => 'admin.labour.payrolls.generate', 'status' => 302, 'user' => $admin],
            ['action' => 'Generated Interim Payment Certificate SPC-001', 'method' => 'POST', 'url' => '/admin/subcontractors/certificates', 'route_name' => 'admin.subcontractors.certificates.store', 'status' => 302, 'user' => $siteOfficeAdmin],
            ['action' => 'Inspected daily progress diary for Metro Tower', 'method' => 'GET', 'url' => '/admin/progress/reports/1', 'route_name' => 'admin.progress.reports.show', 'status' => 200, 'user' => $siteManager],
            ['action' => 'Submitted physical Goods Received Note GRN-2026-0001', 'method' => 'POST', 'url' => '/admin/purchasing/receipts', 'route_name' => 'admin.purchasing.receipts.store', 'status' => 302, 'user' => $inventoryManager],
            ['action' => 'Executed physical stock count adjustment ADJ-2026-0001', 'method' => 'POST', 'url' => '/admin/inventory/adjustments', 'route_name' => 'admin.inventory.adjustments.store', 'status' => 302, 'user' => $inventoryManager],
            ['action' => 'Dispatched inter-site transfer MTR-2026-0001', 'method' => 'POST', 'url' => '/admin/material-transfers/1/dispatch', 'route_name' => 'admin.material-transfers.dispatch', 'status' => 200, 'user' => $inventoryManager],
            ['action' => 'Received inter-site transfer MTR-2026-0001 at Sector 9 Depot', 'method' => 'POST', 'url' => '/admin/material-transfers/1/receive', 'route_name' => 'admin.material-transfers.receive', 'status' => 200, 'user' => $siteManager],
            ['action' => 'Created preventive maintenance work order for CAT 320D', 'method' => 'POST', 'url' => '/admin/equipment/maintenance', 'route_name' => 'admin.equipment.maintenance.store', 'status' => 302, 'user' => $admin],
            ['action' => 'Recorded completed service with filter and oil replacement', 'method' => 'POST', 'url' => '/admin/equipment/maintenance/1/complete', 'route_name' => 'admin.equipment.maintenance.complete', 'status' => 200, 'user' => $siteOfficeAdmin],
            ['action' => 'Allocated staff residential cabin to Project Consultant', 'method' => 'POST', 'url' => '/admin/occupancy/allocations', 'route_name' => 'admin.occupancy.allocations.store', 'status' => 302, 'user' => $siteOfficeAdmin],
            ['action' => 'Uploaded structural BBS drawing revision 2', 'method' => 'POST', 'url' => '/admin/documents/2/versions', 'route_name' => 'admin.documents.versions.store', 'status' => 302, 'user' => $siteManager],
            ['action' => 'Exported labour weekly payroll muster sheet to Excel', 'method' => 'GET', 'url' => '/admin/labour/payrolls/1/export?format=xlsx', 'route_name' => 'admin.labour.payrolls.export', 'status' => 200, 'user' => $siteOfficeAdmin],
            ['action' => 'Exported site material consumption report to PDF', 'method' => 'GET', 'url' => '/admin/reports/material-consumption/export', 'route_name' => 'admin.reports.export', 'status' => 200, 'user' => $admin],
            ['action' => 'Modified biometric attendance record for worker EMP-0003', 'method' => 'PUT', 'url' => '/admin/attendance/records/5', 'route_name' => 'admin.attendance.records.update', 'status' => 200, 'user' => $siteOfficeAdmin],
            ['action' => 'Acknowledged low stock notification for PCC Cement', 'method' => 'POST', 'url' => '/admin/inventory/alerts/1/acknowledge', 'route_name' => 'admin.inventory.alerts.acknowledge', 'status' => 200, 'user' => $inventoryManager],
            ['action' => 'Updated tower crane location to Metro Tower Alpha Core', 'method' => 'POST', 'url' => '/admin/equipment/movements', 'route_name' => 'admin.equipment.movements.store', 'status' => 302, 'user' => $admin],
            ['action' => 'Generated Subcontractor Retention Release Notice', 'method' => 'POST', 'url' => '/admin/subcontractors/retention/release', 'route_name' => 'admin.subcontractors.retention.release', 'status' => 200, 'user' => $siteOfficeAdmin],
            ['action' => 'Verified subcontractor advance bank guarantee BG-2026-01', 'method' => 'POST', 'url' => '/admin/subcontractors/advances/1/verify', 'route_name' => 'admin.subcontractors.advances.verify', 'status' => 200, 'user' => $admin],
            ['action' => 'Recorded transit mixer drum meter 4120.0h', 'method' => 'POST', 'url' => '/admin/equipment/meter-readings', 'route_name' => 'admin.equipment.meter-readings.store', 'status' => 302, 'user' => $siteOfficeAdmin],
            ['action' => 'Downloaded approved architectural drawing DOC-MTA-ARC-0101', 'method' => 'GET', 'url' => '/admin/documents/1/download', 'route_name' => 'admin.documents.download', 'status' => 200, 'user' => $supervisor],
            ['action' => 'Approved daily site diary for Metro Tower Alpha', 'method' => 'POST', 'url' => '/admin/progress/reports/1/approve', 'route_name' => 'admin.progress.reports.approve', 'status' => 200, 'user' => $siteManager],
            ['action' => 'Returned progress report for Sector 9 piling', 'method' => 'POST', 'url' => '/admin/progress/reports/14/return', 'route_name' => 'admin.progress.reports.return', 'status' => 200, 'user' => $siteManager],
            ['action' => 'Logged out of system', 'method' => 'POST', 'url' => '/admin/logout', 'route_name' => 'admin.logout', 'status' => 302, 'user' => $siteOfficeAdmin],
            ['action' => 'User logged into site dashboard', 'method' => 'POST', 'url' => '/admin/login', 'route_name' => 'admin.login', 'status' => 302, 'user' => $admin],
            ['action' => 'Checked system audit log register', 'method' => 'GET', 'url' => '/admin/system-log', 'route_name' => 'admin.system-log.index', 'status' => 200, 'user' => $admin],
        ];

        foreach ($actions as $index => $act) {
            SystemLog::query()->create([
                'user_id' => $act['user']->id,
                'action' => $act['action'],
                'method' => $act['method'],
                'url' => $act['url'],
                'route_name' => $act['route_name'],
                'user_type' => 'App\Models\User',
                'ip' => '192.168.10.'.(10 + ($index % 40)),
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
                'session_id' => Str::random(40),
                'request_payload' => ['sample' => true, 'action' => $act['action']],
                'response_status' => $act['status'],
                'referer' => 'https://construction.capitalicon.test/admin/dashboard',
                'created_at' => now()->subHours(35 - $index),
                'updated_at' => now()->subHours(35 - $index),
            ]);
        }

        // -------------------------------------------------------------
        // 4. Printable Documents & Logs & Digital Signatures (14 Documents)
        // -------------------------------------------------------------
        $printablesConfig = [];

        // Purchase Receipts (GRNs)
        $receipts = PurchaseReceipt::query()->with('supplier')->take(4)->get();
        foreach ($receipts as $r) {
            $printablesConfig[] = [
                'type' => PurchaseReceipt::class,
                'id' => $r->id,
                'number' => $r->receipt_number,
                'title' => 'Goods Received Note (GRN) - '.$r->receipt_number,
                'template' => 'purchase_receipt_grn',
                'snapshot' => ['receipt_number' => $r->receipt_number, 'supplier' => $r->supplier?->supplier_name],
                'user' => $inventoryManager,
                'sig_role' => 'Store Keeper / Receiving Officer',
                'sig_ack' => 'Certified that the delivered materials have been inspected, counted, weighed, and taken into store charge.',
            ];
        }

        // Material Issue Receipts (MIVs)
        $issues = MaterialIssueReceipt::query()->take(4)->get();
        foreach ($issues as $miv) {
            $printablesConfig[] = [
                'type' => MaterialIssueReceipt::class,
                'id' => $miv->id,
                'number' => $miv->receipt_number,
                'title' => 'Material Issue Voucher (MIV) - '.$miv->receipt_number,
                'template' => 'material_issue_voucher',
                'snapshot' => ['receipt_number' => $miv->receipt_number, 'receiver' => $miv->receiver_name],
                'user' => $siteManager,
                'sig_role' => 'Authorised Site Engineer Receiver',
                'sig_ack' => 'Materials physically received at work site in sound condition and assigned to structural works.',
            ];
        }

        // Subcontractor Payment Certificates (IPCs)
        $ipcs = SubcontractorPaymentCertificate::query()->with(['contract.subcontractor'])->take(4)->get();
        foreach ($ipcs as $ipc) {
            $printablesConfig[] = [
                'type' => SubcontractorPaymentCertificate::class,
                'id' => $ipc->id,
                'number' => $ipc->certificate_number,
                'title' => 'Interim Payment Certificate (IPC) - '.$ipc->certificate_number,
                'template' => 'subcontractor_payment_certificate',
                'snapshot' => ['certificate_number' => $ipc->certificate_number, 'subcontractor' => $ipc->contract?->subcontractor?->company_name],
                'user' => $admin,
                'sig_role' => 'Project Director / Commercial Manager',
                'sig_ack' => 'Work progress certified and measured on site. Gross amount, retention and recoveries verified.',
            ];
        }

        // Material Transfers
        $transfers = MaterialTransfer::query()->take(2)->get();
        foreach ($transfers as $tr) {
            $printablesConfig[] = [
                'type' => MaterialTransfer::class,
                'id' => $tr->id,
                'number' => $tr->transfer_number,
                'title' => 'Inter-Site Transfer Gate Pass - '.$tr->transfer_number,
                'template' => 'material_transfer_gatepass',
                'snapshot' => ['transfer_number' => $tr->transfer_number, 'vehicle_number' => $tr->vehicle_number],
                'user' => $inventoryManager,
                'sig_role' => 'Site Logistics & Security Officer',
                'sig_ack' => 'Loaded materials checked against transfer schedule and cleared through main site gate.',
            ];
        }

        foreach ($printablesConfig as $idx => $p) {
            if (PrintableDocument::query()->where('printable_type', $p['type'])->where('printable_id', $p['id'])->exists()) {
                continue;
            }

            $printDoc = PrintableDocument::query()->create([
                'site_id' => $site->id,
                'printable_type' => $p['type'],
                'printable_id' => $p['id'],
                'document_number' => $p['number'],
                'title' => $p['title'],
                'template_code' => $p['template'],
                'template_version' => 'v1',
                'generated_file_disk' => 'public',
                'generated_file_path' => 'printables/'.Str::slug($p['number']).'.pdf',
                'generated_file_hash' => hash('sha256', $p['number']),
                'source_snapshot' => $p['snapshot'],
                'source_snapshot_hash' => hash('sha256', json_encode($p['snapshot'])),
                'generated_by' => $p['user']->id,
                'generated_at' => now()->subDays(5 - ($idx % 5)),
                'print_count' => ($idx % 3) + 1,
                'last_printed_at' => now()->subDays(3),
                'archive_status' => ArchiveStatus::Filed,
                'finalized_at' => now()->subDays(3),
            ]);

            // Print Log
            PrintLog::query()->create([
                'printable_document_id' => $printDoc->id,
                'action_type' => ($idx % 2 === 0) ? 'print' : 'download',
                'logged_by' => $p['user']->id,
                'logged_at' => now()->subDays(3),
                'copies' => ($idx % 2 === 0) ? 2 : 1,
                'ip_address' => '192.168.10.'.(25 + $idx),
                'remarks' => 'Official physical documentation printed for archive files.',
            ]);

            // Digital Signature
            DigitalSignature::query()->create([
                'signable_type' => $p['type'],
                'signable_id' => $p['id'],
                'signature_role' => $p['sig_role'],
                'signature_mode' => DigitalSignatureMode::TypedAcknowledgement->value,
                'signed_by' => $p['user']->id,
                'signer_name' => $p['user']->name,
                'typed_acknowledgement' => $p['sig_ack'],
                'signature_hash' => hash('sha256', 'sig_'.$p['number']),
                'metadata' => ['verified' => true, 'timestamp' => now()->toIso8601String()],
                'signed_at' => now()->subDays(4),
                'ip_address' => '192.168.10.'.(25 + $idx),
                'remarks' => 'Digitally certified and cryptographic hash registered.',
            ]);

            // Digital Archive Record
            DigitalArchiveRecord::query()->create([
                'site_id' => $site->id,
                'printable_document_id' => $printDoc->id,
                'source_type' => $p['type'],
                'source_id' => $p['id'],
                'request_number' => $p['number'],
                'record_date' => now()->subDays(5 - ($idx % 5))->toDateString(),
                'record_status' => 'approved',
                'archive_status' => ArchiveStatus::Filed,
                'archive_checksum' => hash('sha256', 'archive_'.$p['number']),
                'template_version' => 'v1',
                'search_metadata' => $p['snapshot'],
                'archived_by' => $admin->id,
                'archived_at' => now()->subDays(3),
                'retention_until' => now()->addYears(7)->toDateString(),
                'storage_reference' => 'ARCH-2026-'.str_pad((string) ($idx + 1), 4, '0', STR_PAD_LEFT),
                'remarks' => 'Permanent construction compliance record stored.',
            ]);
        }

        // -------------------------------------------------------------
        // 5. Saved Reports (10 Comprehensive ERP Reports)
        // -------------------------------------------------------------
        $reports = [
            [
                'name' => 'Monthly Metro Tower Material Consumption Summary',
                'report_type' => 'material_consumption',
                'description' => 'Aggregated cement, steel, sand, and aggregate consumption breakdown for Metro Tower.',
                'filters' => ['site_id' => $site->id, 'period' => 'this_month'],
                'columns' => ['material_code', 'material_name', 'quantity_issued', 'total_cost'],
            ],
            [
                'name' => 'Heavy Equipment Fleet Utilization & Maintenance Cost',
                'report_type' => 'equipment_utilization',
                'description' => 'Hour-meter run rates, downtime analysis, and routine servicing costs.',
                'filters' => ['category' => 'EQ-HEAVY'],
                'columns' => ['equipment_code', 'equipment_name', 'current_hour_meter', 'maintenance_cost'],
            ],
            [
                'name' => 'Subcontractor Retention & Payment Certificate Register',
                'report_type' => 'subcontractor_ledger',
                'description' => 'Active contracts, work certified, 10% retention withheld, and net disbursed amounts.',
                'filters' => ['site_id' => $site->id],
                'columns' => ['subcontractor_code', 'name', 'contract_value', 'retention_held', 'net_paid'],
            ],
            [
                'name' => 'Weekly Site Labour Muster & Overtime Payroll Analysis',
                'report_type' => 'labour_payroll',
                'description' => 'Weekly attendance, daily wage distribution, and overtime hours by trade profession.',
                'filters' => ['site_id' => $site->id],
                'columns' => ['labour_code', 'name', 'profession', 'days_worked', 'total_wages'],
            ],
            [
                'name' => 'Stock Depletion & Reorder Forecast Register',
                'report_type' => 'inventory_forecast',
                'description' => 'Materials with stock levels below safe buffer thresholds requiring urgent purchasing.',
                'filters' => ['status' => 'critical'],
                'columns' => ['store_code', 'material_code', 'current_qty', 'reorder_level', 'status'],
            ],
            [
                'name' => 'Project Direct Cost vs Baseline Budget Variance',
                'report_type' => 'cost_variance',
                'description' => 'Actual material, plant, labour, and subcontractor commitments against BOQ provisions.',
                'filters' => ['project_id' => 1],
                'columns' => ['cost_head', 'budget_amount', 'actual_committed', 'variance_pct'],
            ],
            [
                'name' => 'Equipment Preventive Maintenance Schedule & Overdue Tracker',
                'report_type' => 'equipment_maintenance',
                'description' => 'Upcoming 150h and 250h service intervals across all operating site plant machinery.',
                'filters' => ['status' => 'upcoming_overdue'],
                'columns' => ['equipment_code', 'plan_name', 'due_hour_meter', 'status'],
            ],
            [
                'name' => 'Inter-Site Material Transfers Reconciliation Audit',
                'report_type' => 'material_transfers',
                'description' => 'Log of all dispatched transfers vs receiving site acknowledgements and discrepancies.',
                'filters' => ['status' => 'completed'],
                'columns' => ['transfer_number', 'from_site', 'to_site', 'material', 'dispatched_qty', 'received_qty'],
            ],
            [
                'name' => 'Subcontractor Mobilization Advance Recovery Ledger',
                'report_type' => 'subcontractor_advances',
                'description' => 'Advance balances disbursed, recoveries deducted across IPCs, and unrecovered balances.',
                'filters' => ['site_id' => $site->id],
                'columns' => ['subcontractor', 'total_advance', 'recovered_amount', 'balance_outstanding'],
            ],
            [
                'name' => 'Concrete Quality Control & Compressive Strength Register',
                'report_type' => 'qc_testing',
                'description' => '7-day and 28-day cylinder crushing strength test compliance logs for structural elements.',
                'filters' => ['grade' => 'C35'],
                'columns' => ['pour_date', 'structural_member', 'slump_mm', '7d_strength_mpa', '28d_strength_mpa'],
            ],
        ];

        foreach ($reports as $idx => $rep) {
            $saved = SavedReport::query()->firstOrCreate(
                ['name' => $rep['name']],
                [
                    'report_type' => $rep['report_type'],
                    'description' => $rep['description'],
                    'filters' => $rep['filters'],
                    'columns' => $rep['columns'],
                    'is_shared' => true,
                    'created_by' => $admin->id,
                ]
            );

            // Seed Report Export
            ReportExport::query()->firstOrCreate(
                ['saved_report_id' => $saved->id],
                [
                    'report_type' => $rep['report_type'],
                    'filters' => $rep['filters'],
                    'format' => ($idx % 2 === 0) ? ReportExportFormat::Pdf : ReportExportFormat::Excel,
                    'status' => ReportExportStatus::Completed,
                    'requested_by' => $admin->id,
                    'requested_at' => now()->subDays(2),
                    'started_at' => now()->subDays(2),
                    'completed_at' => now()->subDays(2)->addMinutes(1),
                    'file_path' => 'exports/report_export_'.Str::slug($rep['name']).'.'.(($idx % 2 === 0) ? 'pdf' : 'xlsx'),
                    'file_size' => 1024 * (150 + ($idx * 35)),
                    'expires_at' => now()->addDays(30),
                ]
            );
        }

        // -------------------------------------------------------------
        // 6. Attachments (14 Controlled Media Records)
        // -------------------------------------------------------------
        $folders = \App\Models\MediaFolder::query()->get()->keyBy('slug');
        $mCategories = \App\Models\MediaCategory::query()->get()->keyBy('code');
        $equipments = \App\Models\Equipment::query()->take(4)->get();
        $pReports = \App\Models\ProgressReport::query()->take(4)->get();

        $attachmentSamples = [
            ['name' => 'CAT_320D_PreMobilization_Inspection.jpg', 'folder' => 'equipment', 'category' => 'photo', 'mime' => 'image/jpeg', 'ext' => 'jpg', 'size' => 1845000, 'type' => \App\Models\Equipment::class, 'id' => $equipments[0]->id ?? 1, 'purpose' => 'fleet_inspection'],
            ['name' => 'Perkins_Generator_LoadBank_Test_Certificate.pdf', 'folder' => 'equipment', 'category' => 'certificate', 'mime' => 'application/pdf', 'ext' => 'pdf', 'size' => 245000, 'type' => \App\Models\Equipment::class, 'id' => $equipments[1]->id ?? 2, 'purpose' => 'calibration_cert'],
            ['name' => 'Sany_Boom_Pump_Ultrasonic_Pipe_Thickness_Report.pdf', 'folder' => 'equipment', 'category' => 'report', 'mime' => 'application/pdf', 'ext' => 'pdf', 'size' => 520000, 'type' => \App\Models\Equipment::class, 'id' => $equipments[2]->id ?? 3, 'purpose' => 'safety_inspection'],
            ['name' => 'Komatsu_Dozer_Site_Mobilization_Gate_Pass.pdf', 'folder' => 'equipment', 'category' => 'receipt', 'mime' => 'application/pdf', 'ext' => 'pdf', 'size' => 190000, 'type' => \App\Models\Equipment::class, 'id' => $equipments[3]->id ?? 4, 'purpose' => 'gate_pass'],
            ['name' => 'Raft_Foundation_Continuous_Pour_Photo_01.jpg', 'folder' => 'progress-report', 'category' => 'photo', 'mime' => 'image/jpeg', 'ext' => 'jpg', 'size' => 2450000, 'type' => \App\Models\ProgressReport::class, 'id' => $pReports[0]->id ?? 1, 'purpose' => 'site_progress'],
            ['name' => 'Column_Reinforcement_Inspection_Photo_02.jpg', 'folder' => 'progress-report', 'category' => 'photo', 'mime' => 'image/jpeg', 'ext' => 'jpg', 'size' => 2120000, 'type' => \App\Models\ProgressReport::class, 'id' => $pReports[1]->id ?? 2, 'purpose' => 'qa_rebar_inspection'],
            ['name' => 'Podium_Slab_Shuttering_Level_Check_Photo.jpg', 'folder' => 'progress-report', 'category' => 'photo', 'mime' => 'image/jpeg', 'ext' => 'jpg', 'size' => 1980000, 'type' => \App\Models\ProgressReport::class, 'id' => $pReports[2]->id ?? 3, 'purpose' => 'formwork_level_check'],
            ['name' => 'Deep_Bored_Pile_Slurry_Density_Log.pdf', 'folder' => 'progress-report', 'category' => 'report', 'mime' => 'application/pdf', 'ext' => 'pdf', 'size' => 430000, 'type' => \App\Models\ProgressReport::class, 'id' => $pReports[3]->id ?? 4, 'purpose' => 'qc_testing_report'],
            ['name' => 'BSRM_Rebar_Mill_Delivery_Challan_Lot101.pdf', 'folder' => 'purchase', 'category' => 'receipt', 'mime' => 'application/pdf', 'ext' => 'pdf', 'size' => 610000, 'type' => PurchaseReceipt::class, 'id' => 1, 'purpose' => 'delivery_challan'],
            ['name' => 'Seven_Rings_Cement_Weighbridge_Slip_082.pdf', 'folder' => 'purchase', 'category' => 'receipt', 'mime' => 'application/pdf', 'ext' => 'pdf', 'size' => 180000, 'type' => PurchaseReceipt::class, 'id' => 2, 'purpose' => 'weighbridge_slip'],
            ['name' => 'Berger_Paints_Tax_Invoice_INV-8891.pdf', 'folder' => 'purchase', 'category' => 'invoice', 'mime' => 'application/pdf', 'ext' => 'pdf', 'size' => 310000, 'type' => PurchaseReceipt::class, 'id' => 3, 'purpose' => 'vendor_invoice'],
            ['name' => 'Mirpur_Ceramics_Material_Delivery_Ticket.pdf', 'folder' => 'purchase', 'category' => 'receipt', 'mime' => 'application/pdf', 'ext' => 'pdf', 'size' => 290000, 'type' => PurchaseReceipt::class, 'id' => 4, 'purpose' => 'delivery_slip'],
            ['name' => 'Site_Perimeter_Excavation_Safety_Checklist.pdf', 'folder' => 'site', 'category' => 'report', 'mime' => 'application/pdf', 'ext' => 'pdf', 'size' => 420000, 'type' => Site::class, 'id' => $site->id, 'purpose' => 'safety_checklist'],
            ['name' => 'Residential_Labor_Camp_Hygiene_Inspection_Record.pdf', 'folder' => 'site', 'category' => 'report', 'mime' => 'application/pdf', 'ext' => 'pdf', 'size' => 380000, 'type' => Site::class, 'id' => $site->id, 'purpose' => 'hse_audit'],
        ];

        $attachments = [];
        foreach ($attachmentSamples as $att) {
            $f = $folders[$att['folder']] ?? $folders['general'] ?? null;
            $c = $mCategories[$att['category']] ?? $mCategories['other'] ?? null;

            $attachments[] = \App\Models\Attachment::query()->create([
                'site_id' => $site->id,
                'media_folder_id' => $f?->id,
                'media_category_id' => $c?->id,
                'attachable_type' => $att['type'],
                'attachable_id' => $att['id'],
                'purpose' => $att['purpose'],
                'original_name' => $att['name'],
                'stored_name' => 'attachments/'.Str::uuid().'.'.$att['ext'],
                'storage_disk' => 'public',
                'storage_path' => 'attachments/'.$att['name'],
                'mime_type' => $att['mime'],
                'file_extension' => $att['ext'],
                'file_size' => $att['size'],
                'checksum_sha256' => hash('sha256', $att['name']),
                'metadata' => ['uploaded_from' => 'web_portal', 'verified' => true],
                'uploaded_by' => $siteManager->id,
                'uploaded_at' => now()->subDays(5),
            ]);
        }

        // -------------------------------------------------------------
        // 7. File Download Logs (16 Download Records)
        // -------------------------------------------------------------
        $docVersions = DocumentVersion::query()->take(10)->get();
        foreach ($docVersions as $idx => $version) {
            FileDownloadLog::query()->create([
                'user_id' => ($idx % 2 === 0) ? $siteManager->id : $supervisor->id,
                'document_version_id' => $version->id,
                'attachment_id' => null,
                'downloaded_at' => now()->subHours(40 - ($idx * 3)),
                'ip_address' => '192.168.10.'.(30 + $idx),
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
            ]);
        }

        foreach (array_slice($attachments, 0, 6) as $idx => $att) {
            FileDownloadLog::query()->create([
                'user_id' => ($idx % 2 === 0) ? $admin->id : $siteOfficeAdmin->id,
                'document_version_id' => null,
                'attachment_id' => $att->id,
                'downloaded_at' => now()->subHours(20 - ($idx * 2)),
                'ip_address' => '192.168.10.'.(50 + $idx),
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
            ]);
        }

        // -------------------------------------------------------------
        // 8. Spatie Activity Logs (20 Activity Records)
        // -------------------------------------------------------------
        $activityEvents = [
            ['log_name' => 'inventory', 'description' => 'Approved stock adjustment ADJ-2026-0001 for cement variance', 'event' => 'approved', 'user' => $siteManager],
            ['log_name' => 'inventory', 'description' => 'Received supplier shipment GRN-2026-0001 from BSRM Steels', 'event' => 'received', 'user' => $inventoryManager],
            ['log_name' => 'inventory', 'description' => 'Dispatched material transfer MTR-2026-0001 to Sector 9 Depot', 'event' => 'dispatched', 'user' => $inventoryManager],
            ['log_name' => 'material_issuance', 'description' => 'Approved material issue requisition MIS-2026-0001', 'event' => 'approved', 'user' => $siteManager],
            ['log_name' => 'material_issuance', 'description' => 'Issued 40 bags cement under voucher MIV-2026-0001', 'event' => 'issued', 'user' => $inventoryManager],
            ['log_name' => 'equipment', 'description' => 'Logged hour meter reading 1450.0h for CAT 320D Excavator', 'event' => 'meter_logged', 'user' => $siteOfficeAdmin],
            ['log_name' => 'equipment', 'description' => 'Completed scheduled 250h engine service for CAT 320D', 'event' => 'maintenance_completed', 'user' => $admin],
            ['log_name' => 'equipment', 'description' => 'Dispatched mobile crane movement to Metro Tower Beta', 'event' => 'movement_dispatched', 'user' => $siteManager],
            ['log_name' => 'subcontractors', 'description' => 'Verified interim payment certificate SPC-2026-0001 for Bengal Shoring', 'event' => 'approved', 'user' => $siteOfficeAdmin],
            ['log_name' => 'subcontractors', 'description' => 'Released retention amount BDT 135,000 to Apex Electrical', 'event' => 'retention_released', 'user' => $admin],
            ['log_name' => 'subcontractors', 'description' => 'Disbursed mobilization advance BDT 500,000 for piling works', 'event' => 'advance_disbursed', 'user' => $admin],
            ['log_name' => 'labour', 'description' => 'Finalized weekly labour muster payroll for week #42', 'event' => 'finalized', 'user' => $admin],
            ['log_name' => 'labour', 'description' => 'Enrolled 5 new skilled trade workers in labour roster', 'event' => 'created', 'user' => $siteOfficeAdmin],
            ['log_name' => 'occupancy', 'description' => 'Checked in Senior Resident Engineer to Cabin A-101', 'event' => 'check_in', 'user' => $siteOfficeAdmin],
            ['log_name' => 'progress', 'description' => 'Approved daily site diary for Basement B1 column casting', 'event' => 'approved', 'user' => $siteManager],
            ['log_name' => 'progress', 'description' => 'Published weekly site progress report for client review', 'event' => 'published', 'user' => $admin],
            ['log_name' => 'documents', 'description' => 'Uploaded structural column BBS revision 2 drawing', 'event' => 'uploaded', 'user' => $siteManager],
            ['log_name' => 'documents', 'description' => 'Archived executed contract agreement for Metro Tower', 'event' => 'archived', 'user' => $admin],
            ['log_name' => 'reports', 'description' => 'Generated monthly project cost forecast and variance report', 'event' => 'generated', 'user' => $admin],
            ['log_name' => 'security', 'description' => 'Updated user role permissions for site storekeeper', 'event' => 'updated', 'user' => $admin],
        ];

        foreach ($activityEvents as $idx => $act) {
            DB::table('activity_log')->insert([
                'log_name' => $act['log_name'],
                'description' => $act['description'],
                'subject_type' => null,
                'subject_id' => null,
                'event' => $act['event'],
                'causer_type' => 'App\Models\User',
                'causer_id' => $act['user']->id,
                'properties' => json_encode(['source' => 'system_audit', 'action_index' => $idx + 1]),
                'created_at' => now()->subHours(48 - ($idx * 2)),
                'updated_at' => now()->subHours(48 - ($idx * 2)),
            ]);
        }

        $this->command?->info('✅ System logs (30), notifications (14), printables (14), print logs (14), signatures (14), archives (14), saved reports (10), report exports (10), attachments (14), download logs (16), activity logs (20) seeded.');
    }
}
