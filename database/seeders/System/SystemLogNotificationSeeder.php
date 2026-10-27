<?php

namespace Database\Seeders\System;

use App\Enums\DigitalSignatureMode;
use App\Enums\NotificationChannel;
use App\Enums\NotificationDeliveryStatus;
use App\Enums\NotificationPriority;
use App\Enums\NotificationType;
use App\Models\DigitalSignature;
use App\Models\MaterialIssueReceipt;
use App\Models\NotificationDelivery;
use App\Models\NotificationPreference;
use App\Models\PrintLog;
use App\Models\PrintableDocument;
use App\Models\PurchaseReceipt;
use App\Models\SavedReport;
use App\Models\Site;
use App\Models\SubcontractorPaymentCertificate;
use App\Models\SystemLog;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SystemLogNotificationSeeder extends Seeder
{
    public function run(): void
    {
        $site = Site::query()->where('site_code', 'SITE-MT-A')->first() ?? Site::query()->first();
        $admin = User::query()->where('email', 'admin@capitalicon.test')->first() ?? User::query()->first();
        $siteManager = User::query()->where('email', 'mahmudul.islam@capitalicon.test')->first() ?? $admin;
        $inventoryManager = User::query()->where('email', 'inventory@capitalicon.test')->first() ?? $admin;
        $siteOfficeAdmin = User::query()->where('email', 'siteoffice@capitalicon.test')->first() ?? $admin;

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
        // 2. User Notifications & Deliveries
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
                'user_id' => $siteManager->id,
                'site_id' => $site->id,
                'type' => NotificationType::ApprovalPending,
                'title' => 'Pending Approval: Material Issue Requisition',
                'message' => 'Requisition MIS-2026-0002 for 80m electrical conduits submitted by Supervisor Salma Begum requires your authorization.',
                'priority' => NotificationPriority::Normal,
                'dedupe_key' => 'approval_pending_mis2_'.now()->toDateString(),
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
                'user_id' => $admin->id,
                'site_id' => $site->id,
                'type' => NotificationType::ProgressReview,
                'title' => 'Daily Site Diary Approved: Metro Tower',
                'message' => 'Site Diary for yesterday approved by Site Manager Mahmudul Islam. 42 cu.m column concrete poured.',
                'priority' => NotificationPriority::Low,
                'dedupe_key' => 'diary_appr_'.now()->subDay()->toDateString(),
                'read_at' => now()->subHours(4),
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
        // 3. System Logs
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
        ];

        foreach ($actions as $index => $act) {
            SystemLog::query()->create([
                'user_id' => $act['user']->id,
                'action' => $act['action'],
                'method' => $act['method'],
                'url' => $act['url'],
                'route_name' => $act['route_name'],
                'user_type' => 'App\Models\User',
                'ip' => '192.168.10.'.(20 + $index),
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
                'session_id' => Str::random(40),
                'request_payload' => ['sample' => true, 'action' => $act['action']],
                'response_status' => $act['status'],
                'referer' => 'https://construction.capitalicon.test/admin/dashboard',
                'created_at' => now()->subHours(10 - $index),
                'updated_at' => now()->subHours(10 - $index),
            ]);
        }

        // -------------------------------------------------------------
        // 4. Printable Documents & Logs & Digital Signatures
        // -------------------------------------------------------------
        $receipt = PurchaseReceipt::query()->first();
        if ($receipt && ! PrintableDocument::query()->where('printable_id', $receipt->id)->exists()) {
            $printDoc = PrintableDocument::query()->create([
                'site_id' => $site->id,
                'printable_type' => PurchaseReceipt::class,
                'printable_id' => $receipt->id,
                'document_number' => $receipt->receipt_number,
                'title' => 'Goods Received Note (GRN) - '.$receipt->receipt_number,
                'template_code' => 'purchase_receipt_grn',
                'template_version' => 'v1',
                'generated_file_disk' => 'public',
                'generated_file_path' => 'printables/grn_'.$receipt->receipt_number.'.pdf',
                'generated_file_hash' => hash('sha256', 'grn_'.$receipt->receipt_number),
                'source_snapshot' => ['receipt_number' => $receipt->receipt_number, 'supplier' => $receipt->supplier?->supplier_name],
                'source_snapshot_hash' => hash('sha256', json_encode(['receipt_number' => $receipt->receipt_number])),
                'generated_by' => $inventoryManager->id,
                'generated_at' => now()->subDays(2),
                'print_count' => 2,
                'last_printed_at' => now()->subDay(),
                'archive_status' => 'filed',
                'finalized_at' => now()->subDay(),
            ]);

            PrintLog::query()->create([
                'printable_document_id' => $printDoc->id,
                'action_type' => 'print',
                'logged_by' => $inventoryManager->id,
                'logged_at' => now()->subDay(),
                'copies' => 2,
                'ip_address' => '192.168.10.31',
                'remarks' => 'Printed physical copy for site accounts binder.',
            ]);

            DigitalSignature::query()->create([
                'signable_type' => PurchaseReceipt::class,
                'signable_id' => $receipt->id,
                'signature_role' => 'Store Keeper / Receiving Officer',
                'signature_mode' => DigitalSignatureMode::TypedAcknowledgement->value,
                'signed_by' => $inventoryManager->id,
                'signer_name' => $inventoryManager->name,
                'typed_acknowledgement' => 'I hereby certify that the listed materials were physically inspected, weighed, and received in sound order.',
                'signature_hash' => hash('sha256', 'sig_receipt_'.$receipt->id),
                'metadata' => ['verified' => true],
                'signed_at' => now()->subDays(2),
                'ip_address' => '192.168.10.31',
                'remarks' => 'Digitally verified against mill test certificate.',
            ]);
        }

        $issueReceipt = MaterialIssueReceipt::query()->first();
        if ($issueReceipt && ! PrintableDocument::query()->where('printable_id', $issueReceipt->id)->exists()) {
            $printDoc2 = PrintableDocument::query()->create([
                'site_id' => $site->id,
                'printable_type' => MaterialIssueReceipt::class,
                'printable_id' => $issueReceipt->id,
                'document_number' => $issueReceipt->receipt_number,
                'title' => 'Material Issue Voucher (MIV) - '.$issueReceipt->receipt_number,
                'template_code' => 'material_issue_voucher',
                'template_version' => 'v1',
                'generated_file_disk' => 'public',
                'generated_file_path' => 'printables/miv_'.$issueReceipt->receipt_number.'.pdf',
                'generated_file_hash' => hash('sha256', 'miv_'.$issueReceipt->receipt_number),
                'source_snapshot' => ['receipt_number' => $issueReceipt->receipt_number, 'receiver' => $issueReceipt->receiver_name],
                'source_snapshot_hash' => hash('sha256', json_encode(['receipt_number' => $issueReceipt->receipt_number])),
                'generated_by' => $inventoryManager->id,
                'generated_at' => now()->subDays(3),
                'print_count' => 1,
                'last_printed_at' => now()->subDays(3),
                'archive_status' => 'filed',
                'finalized_at' => now()->subDays(3),
            ]);

            DigitalSignature::query()->create([
                'signable_type' => MaterialIssueReceipt::class,
                'signable_id' => $issueReceipt->id,
                'signature_role' => 'Authorised Site Engineer Receiver',
                'signature_mode' => DigitalSignatureMode::TypedAcknowledgement->value,
                'signed_by' => $siteManager->id,
                'signer_name' => $siteManager->name,
                'typed_acknowledgement' => 'Received materials in full on site for Basement B1 column casting.',
                'signature_hash' => hash('sha256', 'sig_issue_'.$issueReceipt->id),
                'metadata' => ['verified' => true],
                'signed_at' => now()->subDays(3),
                'ip_address' => '192.168.12.21',
                'remarks' => 'Gate pass physical copy countersigned.',
            ]);
        }

        // -------------------------------------------------------------
        // 5. Saved Reports
        // -------------------------------------------------------------
        if (! SavedReport::query()->exists()) {
            SavedReport::query()->create([
                'name' => 'Monthly Metro Tower Material Consumption Summary',
                'report_type' => 'material_consumption',
                'description' => 'Aggregated cement, steel, sand, and aggregate consumption breakdown for Metro Tower.',
                'filters' => ['site_id' => $site->id, 'period' => 'this_month'],
                'columns' => ['material_code', 'material_name', 'quantity_issued', 'total_cost'],
                'is_shared' => true,
                'created_by' => $admin->id,
            ]);

            SavedReport::query()->create([
                'name' => 'Heavy Equipment Fleet Utilization & Maintenance Cost',
                'report_type' => 'equipment_utilization',
                'description' => 'Hour-meter run rates, downtime analysis, and routine servicing costs.',
                'filters' => ['category' => 'EQ-HEAVY'],
                'columns' => ['equipment_code', 'equipment_name', 'current_hour_meter', 'maintenance_cost'],
                'is_shared' => true,
                'created_by' => $admin->id,
            ]);

            SavedReport::query()->create([
                'name' => 'Subcontractor Retention & Payment Certificate Register',
                'report_type' => 'subcontractor_ledger',
                'description' => 'Active contracts, work certified, 10% retention withheld, and net disbursed amounts.',
                'filters' => ['site_id' => $site->id],
                'columns' => ['subcontractor_code', 'name', 'contract_value', 'retention_held', 'net_paid'],
                'is_shared' => true,
                'created_by' => $siteOfficeAdmin->id,
            ]);
        }

        $this->command?->info('✅ System logs, notifications, printables, and saved reports seeded.');
    }
}
