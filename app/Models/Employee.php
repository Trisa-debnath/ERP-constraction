<?php

namespace App\Models;

use App\Enums\RecordStatus;
use App\Modules\Common\Attachments\Concerns\HasAttachments;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasAttachments, HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'employee_number',
        'name',
        'email',
        'phone',
        'designation_id',
        'department_id',
        'hourly_rate',
        'daily_rate',
        'monthly_salary',
        'assigned_site_id',
        'address',
        'emergency_contact_name',
        'emergency_contact_phone',
        'join_date',
        'leaving_date',
        'status',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'join_date' => 'date',
            'leaving_date' => 'date',
            'hourly_rate' => 'decimal:2',
            'daily_rate' => 'decimal:2',
            'monthly_salary' => 'decimal:2',
            'status' => RecordStatus::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function designation(): BelongsTo
    {
        return $this->belongsTo(Designation::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignedSite(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'assigned_site_id');
    }

    public function siteAssignments(): HasMany
    {
        return $this->hasMany(EmployeeSiteAssignment::class)->orderByDesc('assigned_from');
    }

    public function currentPrimaryAssignment(): HasMany
    {
        return $this->siteAssignments()
            ->where('is_primary', true)
            ->where('assigned_from', '<=', now()->toDateString())
            ->where(function ($query) {
                $query->whereNull('assigned_to')
                    ->orWhere('assigned_to', '>=', now()->toDateString());
            });
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }
}
