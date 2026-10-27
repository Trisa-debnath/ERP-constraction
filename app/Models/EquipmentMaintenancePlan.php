<?php

namespace App\Models;

use App\Enums\EquipmentMaintenanceTriggerType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EquipmentMaintenancePlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipment_id',
        'site_id',
        'plan_name',
        'maintenance_type',
        'trigger_type',
        'interval_days',
        'interval_mileage',
        'interval_hours',
        'lead_days',
        'lead_mileage',
        'lead_hours',
        'last_service_date',
        'last_service_mileage',
        'last_service_hour_meter',
        'next_due_date',
        'next_due_mileage',
        'next_due_hour_meter',
        'description',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'trigger_type' => EquipmentMaintenanceTriggerType::class,
            'interval_days' => 'integer',
            'interval_mileage' => 'decimal:2',
            'interval_hours' => 'decimal:2',
            'lead_days' => 'integer',
            'lead_mileage' => 'decimal:2',
            'lead_hours' => 'decimal:2',
            'last_service_date' => 'date',
            'last_service_mileage' => 'decimal:2',
            'last_service_hour_meter' => 'decimal:2',
            'next_due_date' => 'date',
            'next_due_mileage' => 'decimal:2',
            'next_due_hour_meter' => 'decimal:2',
            'is_active' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function records(): HasMany
    {
        return $this->hasMany(EquipmentMaintenanceRecord::class, 'maintenance_plan_id')->latest('service_date');
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(EquipmentServiceReminder::class, 'maintenance_plan_id');
    }
}
