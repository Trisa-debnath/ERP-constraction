<?php

namespace App\Models;

use App\Enums\ConstructionRole;
use App\Enums\GenderType;
use App\Enums\Roles;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, HasRoles, Notifiable, SoftDeletes;

    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'phone_code',
        'role',
        'password',
        'is_active',
        'two_factor_auth',
        'media_id',
        'gender',
        'phone_verified_at',
        'email_verified_at',
        'last_login_at',
        'last_login_ip',
        'referral_code',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'role' => Roles::class,
            'gender' => GenderType::class,
            'phone_code' => 'string',
            'phone' => 'string',
            'email' => 'string',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'two_factor_auth' => 'boolean',
            'created_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }

    public function profilePhoto(): Attribute
    {
        $thumbnail = asset('default/profile.jpg');
        if ($this->media && $this->media?->src && Storage::disk('public')->exists($this->media->src)) {
            $thumbnail = asset('storage/'.ltrim($this->media->src, '/'));
        }

        return Attribute::make(
            get: fn () => $thumbnail
        );
    }

    public function roleName(): string
    {
        return $this->getRoleNames()->first() ?? '';
    }

    public function isSuperAdministrator(): bool
    {
        return $this->hasRole(ConstructionRole::SuperAdministrator->value);
    }

    public function canViewAllDocuments(): bool
    {
        return $this->isSuperAdministrator()
            || $this->hasRole(ConstructionRole::SiteOfficeAdmin->value);
    }

    public function canManageDocumentCategories(): bool
    {
        return $this->isSuperAdministrator()
            || $this->hasRole(ConstructionRole::SiteOfficeAdmin->value);
    }

    public function siteAccesses(): HasMany
    {
        return $this->hasMany(UserSiteAccess::class);
    }

    public function accessibleSites(): BelongsToMany
    {
        return $this->belongsToMany(Site::class, 'user_site_access')
            ->withPivot(['role_id', 'can_view_all_site_data', 'starts_at', 'ends_at', 'assigned_by'])
            ->withTimestamps();
    }

    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }

    public function operationalNotifications(): HasMany
    {
        return $this->hasMany(UserNotification::class)->latest('created_at');
    }

    public function notificationPreferences(): HasMany
    {
        return $this->hasMany(NotificationPreference::class);
    }

    public function pushSubscriptions(): HasMany
    {
        return $this->hasMany(PushSubscription::class);
    }
}
