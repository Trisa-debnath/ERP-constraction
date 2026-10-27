<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgressReportWorkItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'progress_report_id',
        'activity_name',
        'location_or_area',
        'planned_quantity',
        'completed_quantity',
        'unit',
        'completion_percentage',
        'remarks',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'planned_quantity' => 'decimal:3',
            'completed_quantity' => 'decimal:3',
            'completion_percentage' => 'decimal:2',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function progressReport(): BelongsTo
    {
        return $this->belongsTo(ProgressReport::class);
    }
}
