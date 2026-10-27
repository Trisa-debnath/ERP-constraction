<?php

namespace App\Models;

use App\Enums\EquipmentCondition;
use App\Enums\EquipmentMeterType;
use App\Enums\EquipmentOwnershipType;
use App\Enums\EquipmentStatus;
use App\Enums\RecordStatus;
use App\Modules\Common\Attachments\Concerns\HasAttachments;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Equipment extends Model
{
    use HasAttachments, HasFactory, SoftDeletes;

    protected $fillable = [
        'equipment_code',
        'equipment_name',
        'equipment_type',
        'category_id',
        'brand',
        'model',
        'serial_number',
        'registration_number',
        'assigned_site_id',
        'assigned_store_id',
        'current_location',
        'ownership_type',
        'owner_name',
        'working_status',
        'condition_status',
        'meter_type',
        'current_mileage',
        'current_hour_meter',
        'purchase_cost',
        'remarks',
        'status',
        'created_by',
        'updated_by',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'ownership_type' => EquipmentOwnershipType::class,
            'working_status' => EquipmentStatus::class,
            'condition_status' => EquipmentCondition::class,
            'meter_type' => EquipmentMeterType::class,
            'current_mileage' => 'decimal:2',
            'current_hour_meter' => 'decimal:2',
            'purchase_cost' => 'decimal:2',
            'status' => RecordStatus::class,
            'archived_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(EquipmentCategory::class, 'category_id');
    }

    public function assignedSite(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'assigned_site_id');
    }

    public function assignedStore(): BelongsTo
    {
        return $this->belongsTo(SiteStore::class, 'assigned_store_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(EquipmentAssignment::class)->orderByDesc('assigned_from');
    }

    public function meterReadings(): HasMany
    {
        return $this->hasMany(EquipmentMeterReading::class)->orderByDesc('reading_at');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(EquipmentStatusHistory::class)->orderByDesc('changed_at');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(EquipmentMovement::class)->latest('movement_date')->latest('movement_time');
    }

    public function maintenancePlans(): HasMany
    {
        return $this->hasMany(EquipmentMaintenancePlan::class)->latest('id');
    }

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(EquipmentMaintenanceRecord::class)->latest('service_date')->latest('id');
    }

    public function serviceReminders(): HasMany
    {
        return $this->hasMany(EquipmentServiceReminder::class)->latest('due_date');
    }

    public function scopeActive($query)
    {
        return $query->where('status', RecordStatus::Active);
    }
}
