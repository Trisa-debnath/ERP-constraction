<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSiteAccess extends Model
{
    use HasFactory;

    protected $table = 'user_site_access';

    protected $fillable = [
        'user_id',
        'site_id',
        'role_id',
        'can_view_all_site_data',
        'starts_at',
        'ends_at',
        'assigned_by',
    ];

    protected function casts(): array
    {
        return [
            'can_view_all_site_data' => 'boolean',
            'starts_at' => 'date',
            'ends_at' => 'date',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }
}
