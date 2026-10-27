<?php

namespace App\Models;

use App\Enums\EquipmentMeterType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipmentServiceReminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipment_id',
        'maintenance_plan_id',
        'maintenance_record_id',
        'reminder_key',
        'reminder_type',
        'due_date',
        'due_mileage',
        'due_hour_meter',
        'is_triggered',
        'triggered_at',
        'is_resolved',
        'resolved_at',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'reminder_type' => EquipmentMeterType::class,
            'due_date' => 'date',
            'due_mileage' => 'decimal:2',
            'due_hour_meter' => 'decimal:2',
            'is_triggered' => 'boolean',
            'triggered_at' => 'datetime',
            'is_resolved' => 'boolean',
            'resolved_at' => 'datetime',
            'metadata' => 'array',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(EquipmentMaintenancePlan::class, 'maintenance_plan_id');
    }

    public function record(): BelongsTo
    {
        return $this->belongsTo(EquipmentMaintenanceRecord::class, 'maintenance_record_id');
    }
}
