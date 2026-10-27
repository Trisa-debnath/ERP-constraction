<?php

namespace App\Models;

use App\Enums\OccupancyStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OccupancyAllocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'occupant_id',
        'site_id',
        'allocation_area',
        'allocated_from',
        'expected_release_date',
        'allocated_to',
        'status',
        'allocated_by',
        'ended_by',
        'end_reason',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'allocated_from' => 'date',
            'expected_release_date' => 'date',
            'allocated_to' => 'date',
            'status' => OccupancyStatus::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function occupant(): BelongsTo
    {
        return $this->belongsTo(Occupant::class);
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function allocatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'allocated_by');
    }

    public function endedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ended_by');
    }
}
