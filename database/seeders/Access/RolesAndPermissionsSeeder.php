<?php

namespace Database\Seeders\Access;

use App\Helpers\PermissionCache;
use App\Repositories\PermissionRepository;
use App\Repositories\RoleRepository;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        try {
            app()[PermissionRegistrar::class]->forgetCachedPermissions();
        } catch (\Exception) {
        }

        PermissionCache::refresh();

        $allPermissionArray = config('acl.permissions');

        foreach ($allPermissionArray as $rolePermissions) {
            foreach ($rolePermissions as $group => $actions) {
                foreach ($actions as $action) {
                    PermissionRepository::query()->firstOrCreate(
                        [
                            'name' => 'admin.'.$group.'.'.$action,
                            'guard_name' => 'web',
                        ],
                        [
                            'group' => $group,
                        ]
                    );
                }
            }
        }

        foreach ($allPermissionArray as $roleName => $permissionGroups) {
            $role = RoleRepository::query()->firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ], [
                'is_system' => true,
            ]);

            if (! $role->is_system) {
                $role->update(['is_system' => true]);
            }

            $permissions = [];

            foreach ($permissionGroups as $group => $actions) {
                foreach ($actions as $action) {
                    $permissions[] = 'admin.'.$group.'.'.$action;
                }
            }

            $role->syncPermissions($permissions);
        }

        $this->command?->info('✅ Roles and permissions seeded: '.Permission::count());
    }
}
