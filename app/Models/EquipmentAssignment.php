<?php

namespace App\Models;

use App\Enums\EquipmentCondition;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipmentAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipment_id',
        'site_id',
        'store_id',
        'assigned_from',
        'assigned_to',
        'assigned_by',
        'received_by',
        'start_mileage',
        'end_mileage',
        'start_hour_meter',
        'end_hour_meter',
        'condition_on_assignment',
        'condition_on_return',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'assigned_from' => 'datetime',
            'assigned_to' => 'datetime',
            'start_mileage' => 'decimal:2',
            'end_mileage' => 'decimal:2',
            'start_hour_meter' => 'decimal:2',
            'end_hour_meter' => 'decimal:2',
            'condition_on_assignment' => EquipmentCondition::class,
            'condition_on_return' => EquipmentCondition::class,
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

    public function store(): BelongsTo
    {
        return $this->belongsTo(SiteStore::class, 'store_id');
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
