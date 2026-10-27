<?php

namespace Database\Seeders;

use App\Enums\ConstructionRole;
use App\Models\User;
use Database\Seeders\Access\RolesAndPermissionsSeeder;
use Database\Seeders\Attendance\AttendanceSeeder;
use Database\Seeders\Company\CompanyProfileSeeder as CompanyModuleSeeder;
use Database\Seeders\Company\GeneralSettingSeeder as GeneralSettingModuleSeeder;
use Database\Seeders\Demo\ConstructionDemoSeeder as DemoModuleSeeder;
use Database\Seeders\Documents\DocumentCategorySeeder as DocumentModuleSeeder;
use Database\Seeders\Equipment\EquipmentSeeder as EquipmentModuleSeeder;
use Database\Seeders\Foundation\LanguageSeeder;
use Database\Seeders\HR\HrMasterDataSeeder as HrModuleSeeder;
use Database\Seeders\Inventory\InventorySeeder;
use Database\Seeders\MaterialIssuance\MaterialIssuanceSeeder;
use Database\Seeders\MaterialTransfers\MaterialTransferSeeder;
use Database\Seeders\Media\AttachmentMediaSeeder as MediaModuleSeeder;
use Database\Seeders\Occupancy\OccupancySeeder;
use Database\Seeders\Progress\ProgressReportSeeder;
use Database\Seeders\Purchasing\PurchasingSeeder;
use Database\Seeders\System\SystemLogNotificationSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LanguageSeeder::class,
            RolesAndPermissionsSeeder::class,
            ApprovalWorkflowSeeder::class,
        ]);

        $adminEmail = env('SUPER_ADMIN_EMAIL', 'admin@capitalicon.test');
        $adminPhone = env('SUPER_ADMIN_PHONE', '01700000000');

        $admin = User::withTrashed()
            ->where('email', $adminEmail)
            ->orWhere('phone', $adminPhone)
            ->first() ?? new User;

        $admin->fill([
            'email' => $adminEmail,
            'name' => 'Md. Construction Khan',
            'phone' => $adminPhone,
            'is_active' => true,
            'password' => Hash::make(env('SUPER_ADMIN_PASSWORD', 'secret')),
        ]);

        if ($admin->trashed()) {
            $admin->restore();
        }

        $admin->save();
        $admin->syncRoles([ConstructionRole::SuperAdministrator->value]);

        $this->call([
            GeneralSettingModuleSeeder::class,
            CompanyModuleSeeder::class,
            HrModuleSeeder::class,
            MediaModuleSeeder::class,
            DemoModuleSeeder::class,
            AttendanceSeeder::class,
            InventorySeeder::class,
            PurchasingSeeder::class,
            MaterialIssuanceSeeder::class,
            MaterialTransferSeeder::class,
            EquipmentModuleSeeder::class,
            SubcontractorLabourDemoSeeder::class,
            OccupancySeeder::class,
            ProgressReportSeeder::class,
            DocumentModuleSeeder::class,
            SystemLogNotificationSeeder::class,
        ]);

        $seededAdmin = User::query()
            ->where('phone', $adminPhone)
            ->first() ?? $admin;

        $this->command->info('');
        $this->command->info('🎉 CapitalIcon Construction ERP Seeding Complete!');
        $this->command->info('   Admin  → '.$seededAdmin->email);
        $this->command->info('   Phone  → '.$seededAdmin->phone);
        $this->command->info('   Pass   → '.env('SUPER_ADMIN_PASSWORD', 'secret'));
    }
}
