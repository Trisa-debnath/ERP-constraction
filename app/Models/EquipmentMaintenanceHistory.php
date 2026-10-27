<?php

namespace App\Models;

use App\Enums\EquipmentMaintenanceStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipmentMaintenanceHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'maintenance_record_id',
        'equipment_id',
        'action_type',
        'from_status',
        'to_status',
        'notes',
        'metadata',
        'actor_id',
        'happened_at',
    ];

    protected function casts(): array
    {
        return [
            'from_status' => EquipmentMaintenanceStatus::class,
            'to_status' => EquipmentMaintenanceStatus::class,
            'metadata' => 'array',
            'happened_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function record(): BelongsTo
    {
        return $this->belongsTo(EquipmentMaintenanceRecord::class, 'maintenance_record_id');
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
