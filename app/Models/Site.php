<?php

namespace App\Models;

use App\Enums\ProjectStatus;
use App\Modules\Common\Attachments\Concerns\HasAttachments;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Site extends Model
{
    use HasAttachments, HasFactory, SoftDeletes;

    protected $fillable = [
        'project_id',
        'site_code',
        'site_name',
        'site_description',
        'site_address',
        'latitude',
        'longitude',
        'start_date',
        'expected_end_date',
        'actual_end_date',
        'estimated_budget',
        'status',
        'assigned_site_manager_user_id',
        'is_active',
        'created_by',
        'updated_by',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'start_date' => 'date',
            'expected_end_date' => 'date',
            'actual_end_date' => 'date',
            'estimated_budget' => 'decimal:2',
            'status' => ProjectStatus::class,
            'is_active' => 'boolean',
            'archived_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function assignedSiteManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_site_manager_user_id');
    }

    public function siteAccesses(): HasMany
    {
        return $this->hasMany(UserSiteAccess::class);
    }

    public function managerAssignments(): HasMany
    {
        return $this->hasMany(SiteManagerAssignment::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(SiteStatusHistory::class);
    }

    public function stores(): HasMany
    {
        return $this->hasMany(SiteStore::class);
    }

    public function employeeAssignments(): HasMany
    {
        return $this->hasMany(EmployeeSiteAssignment::class);
    }

    public function documentFolders(): HasMany
    {
        return $this->hasMany(DocumentFolder::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function progressReports(): HasMany
    {
        return $this->hasMany(ProgressReport::class);
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    public function occupancyAllocations(): HasMany
    {
        return $this->hasMany(OccupancyAllocation::class);
    }

    public function equipmentMaintenancePlans(): HasMany
    {
        return $this->hasMany(EquipmentMaintenancePlan::class);
    }

    public function equipmentMaintenanceRecords(): HasMany
    {
        return $this->hasMany(EquipmentMaintenanceRecord::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(UserNotification::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', ProjectStatus::Active);
    }
}
