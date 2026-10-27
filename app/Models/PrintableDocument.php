<?php

namespace App\Models;

use App\Enums\ArchiveStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class PrintableDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_id',
        'printable_type',
        'printable_id',
        'document_number',
        'title',
        'template_code',
        'template_version',
        'generated_file_disk',
        'generated_file_path',
        'generated_file_hash',
        'source_snapshot',
        'source_snapshot_hash',
        'generated_by',
        'generated_at',
        'print_count',
        'last_printed_at',
        'archive_status',
        'finalized_at',
    ];

    protected function casts(): array
    {
        return [
            'source_snapshot' => 'array',
            'generated_at' => 'datetime',
            'last_printed_at' => 'datetime',
            'archive_status' => ArchiveStatus::class,
            'finalized_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function printable(): MorphTo
    {
        return $this->morphTo();
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function generator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(PrintLog::class)->latest('logged_at');
    }

    public function archiveRecords(): HasMany
    {
        return $this->hasMany(DigitalArchiveRecord::class)->latest('archived_at');
    }
}
