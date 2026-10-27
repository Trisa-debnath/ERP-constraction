<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Role;

class PermissionCache
{
    // Centralize cache durations here
    const TTL_ROLE = 60 * 24 * 60; // 60 days
    const TTL_PERMS = 60 * 24 * 30; // 30 days

    /**
     * Get the current global permission cache version.
     */
    protected static function getVersion()
    {
        // If version doesn't exist, create '1'.
        // This is the "Master Key" for all your permission caches.
        // Store for 1 year (longer than the 60-day role cache)
        return Cache::store(config('cache.default'))->remember('perm_version', 60 * 24 * 365, function () {
            return 1;
        });
    }

    /**
     * Call this when you create/update/delete any Role or Permission.
     * It increments the version, instantly invalidating ALL old caches.
     */
    public static function refresh()
    {
        Cache::store(config('cache.default'))->increment('perm_version');
    }

    /**
     * Get a Role object from cache with versioning and guard-specific key.
     */
    public static function getRole($roleName)
    {
        $v = self::getVersion();
        $guard = 'web'; // Get current guard context

        // The key becomes something like "v1_role_manager_central" or "v1_role_manager_tenant"
        // This ensures roles are cached separately per guard
        return Cache::store(config('cache.default'))->remember("v{$v}_role_{$roleName}_{$guard}", self::TTL_ROLE, function () use ($roleName, $guard) {
            return Role::where('name', $roleName)
                ->where('guard_name', $guard) // Filter by current guard
                ->first();
        });
    }

    /**
     * Get Role Permissions from cache with guard-specific key.
     */
    public static function getRolePermissions($role)
    {
        if (!$role) {
            return [];
        }

        $v = self::getVersion();
        $guard = 'web'; // Get current guard context

        return Cache::store(config('cache.default'))->remember("v{$v}_role_permissions_{$role->id}_{$guard}", self::TTL_PERMS, function () use ($role) {
            return $role->getPermissionNames()->toArray();
        });
    }

    /**
     * Get User Direct Permissions from cache with guard-specific key.
     */
    public static function getUserPermissions($user)
    {
        $v = self::getVersion();
        $guard = 'web'; // Get current guard context

        return Cache::store(config('cache.default'))->remember("v{$v}_user_permissions_{$user->id}_{$guard}", self::TTL_PERMS, function () use ($user) {
            return $user->getPermissionNames()->toArray();
        });
    }
}
