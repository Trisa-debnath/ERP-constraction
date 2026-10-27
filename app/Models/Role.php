<?php

namespace App\Models;

use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    // Don't hardcode guard_name - let it be set dynamically
    // The guard_name will be determined by get_route_prefix() in the repository

   protected $guarded = ['id'];

    protected $casts = [
        'is_system' => 'boolean',
    ];

    /**
     * Get permissions grouped by module/category
     */
    public function getGroupedPermissions()
    {
        return $this->permissions->groupBy(function ($permission) {
            // Use the group column if available, otherwise fallback to extracting from name
            if (!empty($permission->group)) {
                return $permission->group;
            }

            // Fallback: Group permissions by the second word (e.g., "view tasks" -> "tasks")
            $parts = explode(' ', $permission->name);
            return count($parts) > 1 ? ucfirst($parts[1]) : 'General';
        });
    }

    protected static function boot()
    {
        parent::boot();
        // When a Role is Created or Updated (e.g. name change)
        static::saved(function ($role) {
            Cache::store(config('cache.default'))->increment('perm_version');
        });

        // When a Role is Deleted
        static::deleted(function ($role) {
            Cache::store(config('cache.default'))->increment('perm_version');
        });
    }
}
