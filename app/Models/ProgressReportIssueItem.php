<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgressReportIssueItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'progress_report_id',
        'title',
        'location_or_area',
        'impact_summary',
        'resolution_plan',
        'is_resolved',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_resolved' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function progressReport(): BelongsTo
    {
        return $this->belongsTo(ProgressReport::class);
    }
}
