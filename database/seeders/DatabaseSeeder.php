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
use Database\Seeders\Media\AttachmentMediaSeeder as MediaModuleSeeder;
use Database\Seeders\Equipment\EquipmentSeeder as EquipmentModuleSeeder;
use Database\Seeders\Foundation\LanguageSeeder;
use Database\Seeders\HR\HrMasterDataSeeder as HrModuleSeeder;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Database\Seeders\Inventory\InventorySeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    // use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            LanguageSeeder::class,
            RolesAndPermissionsSeeder::class,
            ApprovalWorkflowSeeder::class,
        ]);

        $admin = User::withTrashed()
            ->where('email', env('SUPER_ADMIN_EMAIL', 'root@construction.com'))
            ->orWhere('phone', '01700000000')
            ->first() ?? new User;

        $admin->fill([
            'email' => env('SUPER_ADMIN_EMAIL', 'root@construction.com'),
            'name' => 'Md. Construction Khan',
            'phone' => '01700000000',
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
            DocumentModuleSeeder::class,
            MediaModuleSeeder::class,
            DemoModuleSeeder::class,
            AttendanceSeeder::class,
            InventorySeeder::class,
            EquipmentModuleSeeder::class,
            SubcontractorLabourDemoSeeder::class,
        ]);

        $seededAdmin = User::query()
            ->where('phone', '01700000000')
            ->first() ?? $admin;

        $this->command->info('');
        $this->command->info('🎉 Database seeding complete!');
        $this->command->info('   Admin  → '.$seededAdmin->email);
        $this->command->info('   Pass   → '.env('SUPER_ADMIN_PASSWORD', 'secret'));
    }
}
