<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceChangeLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'attendance_record_id',
        'requested_by',
        'approved_by',
        'old_values',
        'new_values',
        'reason',
        'requested_at',
        'approved_at',
        'changed_at',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'requested_at' => 'datetime',
            'approved_at' => 'datetime',
            'changed_at' => 'datetime',
        ];
    }

    public function attendanceRecord(): BelongsTo
    {
        return $this->belongsTo(AttendanceRecord::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
