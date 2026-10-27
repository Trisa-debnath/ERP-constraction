<?php

namespace App\Models;

use App\Enums\ArchiveStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DigitalArchiveRecord extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'site_id',
        'printable_document_id',
        'source_type',
        'source_id',
        'request_number',
        'equipment_id',
        'material_id',
        'record_date',
        'record_status',
        'archive_status',
        'archive_checksum',
        'template_version',
        'search_metadata',
        'archived_by',
        'archived_at',
        'retention_until',
        'storage_reference',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'record_date' => 'date',
            'archive_status' => ArchiveStatus::class,
            'search_metadata' => 'array',
            'archived_at' => 'datetime',
            'retention_until' => 'date',
        ];
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function printableDocument(): BelongsTo
    {
        return $this->belongsTo(PrintableDocument::class);
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function archiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'archived_by');
    }
}
