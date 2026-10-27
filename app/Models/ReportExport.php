<?php

namespace App\Models;

use App\Enums\ReportExportFormat;
use App\Enums\ReportExportStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportExport extends Model
{
    use HasFactory;

    protected $fillable = [
        'saved_report_id',
        'report_type',
        'filters',
        'format',
        'status',
        'requested_by',
        'requested_at',
        'started_at',
        'completed_at',
        'file_path',
        'file_size',
        'failure_reason',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'filters' => 'array',
            'format' => ReportExportFormat::class,
            'status' => ReportExportStatus::class,
            'requested_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'expires_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function savedReport(): BelongsTo
    {
        return $this->belongsTo(SavedReport::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }
}
