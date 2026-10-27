<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Enums\ConstructionRole;
use App\Helpers\PermissionCache;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;

class RoleRepository extends Repository
{
    /**
     * Role Section
     */
    public static function model()
    {
        return Role::class;
    }

    /**
     * Get all roles with their permissions count (filtered by current guard)
     */
    public static function getAllWithPermissions()
    {
        return self::query()
            ->where('guard_name', 'web') // Filter by current context (central or tenant)
            ->withCount('permissions')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get role with permissions (filtered by current guard)
     */
    public static function findWithPermissions($id)
    {
        return self::query()
            ->where('guard_name', 'web') // Filter by current context
            ->with('permissions')
            ->findOrFail($id);
    }

    /**
     * Create role with permissions
     */
    public static function createWithPermissions(array $data, array $permissionIds = [])
    {
        $role = self::create([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);

        if (! empty($permissionIds)) {
            // Get permission instances by IDs
            $permissions = PermissionRepository::query()->whereIn('id', $permissionIds)
                ->where('guard_name', 'web')
                ->get();
            $role->syncPermissions($permissions);
        }

        PermissionCache::refresh();

        return $role;
    }

    /**
     * Update role with permissions
     */
    public static function updateWithPermissions($id, array $data, array $permissionIds = [])
    {
        // Find role with guard filtering
        $role = self::query()
            ->where('guard_name', 'web')
            ->findOrFail($id);

        $canManageSystemRoles = Auth::check() && (
            Auth::user()->hasRole(ConstructionRole::SuperAdministrator->value) ||
            Auth::user()->can('admin.roles.update')
        );

        // Only apply these restrictions if the user is NOT an Admin
        if ($role->is_system && ! $canManageSystemRoles) {

            // Non-admins cannot rename system roles
            if ($role->name !== $data['name']) {
                throw new \Exception(__('You do not have permission to rename a system role.'));
            }

            // Non-admins cannot change system role permissions
            throw new \Exception(__('Only administrators can update permissions for system roles.'));
        }

        // Admins can rename system roles; non-system roles remain editable as before.
        if (! $role->is_system || $canManageSystemRoles) {
            $role->update([
                'name' => $data['name'],
            ]);
        }

        // Always sync permissions (empty array clears all permissions intentionally).
        $permissions = PermissionRepository::query()
            ->where('guard_name', 'web')
            ->whereIn('id', $permissionIds)
            ->get();
        $role->syncPermissions($permissions);

        PermissionCache::refresh();

        return $role;
    }

    /**
     * Get all permissions grouped by module
     */
    public static function getAllPermissionsGrouped()
    {
        $permissions = PermissionRepository::query()->where('guard_name', 'web')
            ->orderBy('group')
            ->orderBy('name')
            ->get();

        return $permissions->groupBy(function ($permission) {
            // Use the group column if available, otherwise fallback to extracting from name
            if (! empty($permission->group)) {
                return $permission->group;
            }

            // Fallback: Group by the second word (e.g., "view tasks" -> "tasks")
            $parts = explode(' ', $permission->name);
            if (count($parts) > 1) {
                return ucfirst($parts[1]);
            }

            return 'General';
        });
    }

    /**
     * Check if role name exists (within current guard context)
     */
    public static function roleNameExists($name, $excludeId = null)
    {
        $query = self::query()
            ->where('guard_name', 'web') // Check within current context only
            ->where('name', $name);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    /**
     * Delete role if not assigned to any user
     */
    public static function safeDelete($id)
    {
        // Find role with guard filtering
        $role = self::query()
            ->where('guard_name', 'web')
            ->find($id);

        if (! $role) {
            return ['success' => false, 'message' => __('Role not found')];
        }

        // Prevent deletion of system roles
        if ($role->is_system) {
            return ['success' => false, 'message' => __('Cannot delete system role')];
        }

        // Check if role has users
        if ($role->users()->count() > 0) {
            return ['success' => false, 'message' => __('Cannot delete role that is assigned to users')];
        }

        $role->delete();

        PermissionCache::refresh();

        return ['success' => true, 'message' => __('Role deleted successfully')];
    }
}
