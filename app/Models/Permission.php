<?php

namespace App\Models;

use Spatie\Permission\Models\Permission as SpatiePermission;
use Illuminate\Support\Facades\Cache;

class Permission extends SpatiePermission
{
    protected static function booted()
    {
        parent::boot();

        // When a Permission is Created or Updated
        static::saved(function ($permission) {
            Cache::store(config('cache.default'))->increment('perm_version');
        });

        // When a Permission is Deleted
        static::deleted(function ($permission) {
            Cache::store(config('cache.default'))->increment('perm_version');
        });
    }
}
