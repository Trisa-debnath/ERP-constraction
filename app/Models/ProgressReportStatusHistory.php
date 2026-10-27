<?php

namespace App\Models;

use App\Enums\ProgressReportStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgressReportStatusHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'progress_report_id',
        'from_status',
        'to_status',
        'action',
        'remarks',
        'metadata',
        'acted_by',
        'acted_at',
    ];

    protected function casts(): array
    {
        return [
            'from_status' => ProgressReportStatus::class,
            'to_status' => ProgressReportStatus::class,
            'metadata' => 'array',
            'acted_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function progressReport(): BelongsTo
    {
        return $this->belongsTo(ProgressReport::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acted_by');
    }
}
