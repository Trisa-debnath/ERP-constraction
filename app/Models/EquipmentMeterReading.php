<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipmentMeterReading extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipment_id',
        'site_id',
        'recorded_by',
        'reading_at',
        'mileage_reading',
        'hour_meter_reading',
        'location_snapshot',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'reading_at' => 'datetime',
            'mileage_reading' => 'decimal:2',
            'hour_meter_reading' => 'decimal:2',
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

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
