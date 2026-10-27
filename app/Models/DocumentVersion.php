<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentVersion extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_id',
        'version_no',
        'original_name',
        'stored_name',
        'storage_disk',
        'storage_path',
        'mime_type',
        'file_extension',
        'file_size',
        'checksum_sha256',
        'change_notes',
        'uploaded_by',
        'uploaded_at',
    ];

    protected function casts(): array
    {
        return [
            'uploaded_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function downloadLogs(): HasMany
    {
        return $this->hasMany(FileDownloadLog::class);
    }

    public function resolveRouteBinding($value, $field = null): ?self
    {
        $query = $this->newQuery()->with(['document.site'])
            ->where($field ?? $this->getRouteKeyName(), $value);
        $user = auth()->user();

        if ($user && ! $user->canViewAllDocuments()) {
            $query->whereHas('document.site', function ($siteQuery) use ($user) {
                $siteQuery->whereHas('siteAccesses', function ($accessQuery) use ($user) {
                    $accessQuery->where('user_id', $user->id)
                        ->where(function ($dateQuery) {
                            $dateQuery->whereNull('starts_at')
                                ->orWhere('starts_at', '<=', now()->toDateString());
                        })
                        ->where(function ($dateQuery) {
                            $dateQuery->whereNull('ends_at')
                                ->orWhere('ends_at', '>=', now()->toDateString());
                        });
                });
            });
        }

        return $query->firstOrFail();
    }
}
