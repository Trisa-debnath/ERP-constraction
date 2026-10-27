<?php

namespace App\Models;

use App\Enums\EquipmentCondition;
use App\Enums\EquipmentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipmentStatusHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipment_id',
        'site_id',
        'store_id',
        'equipment_assignment_id',
        'equipment_meter_reading_id',
        'action_type',
        'from_status',
        'to_status',
        'from_condition',
        'to_condition',
        'location_snapshot',
        'mileage_snapshot',
        'hour_meter_snapshot',
        'remarks',
        'metadata',
        'changed_by',
        'changed_at',
    ];

    protected function casts(): array
    {
        return [
            'from_status' => EquipmentStatus::class,
            'to_status' => EquipmentStatus::class,
            'from_condition' => EquipmentCondition::class,
            'to_condition' => EquipmentCondition::class,
            'mileage_snapshot' => 'decimal:2',
            'hour_meter_snapshot' => 'decimal:2',
            'metadata' => 'array',
            'changed_at' => 'datetime',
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

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(EquipmentAssignment::class, 'equipment_assignment_id');
    }

    public function meterReading(): BelongsTo
    {
        return $this->belongsTo(EquipmentMeterReading::class, 'equipment_meter_reading_id');
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
