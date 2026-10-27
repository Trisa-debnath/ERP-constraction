<?php

namespace App\Models;

use App\Enums\AttachmentVisibility;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'site_id',
        'folder_id',
        'category_id',
        'document_number',
        'title',
        'description',
        'current_version_no',
        'visibility',
        'is_locked',
        'archived_at',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'visibility' => AttachmentVisibility::class,
            'is_locked' => 'boolean',
            'archived_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(DocumentFolder::class, 'folder_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(DocumentCategory::class, 'category_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(DocumentVersion::class)->orderByDesc('version_no');
    }

    public function currentVersion(): HasOne
    {
        return $this->hasOne(DocumentVersion::class)->ofMany('version_no', 'max');
    }

    public function resolveRouteBinding($value, $field = null): ?self
    {
        $query = $this->newQuery()->where($field ?? $this->getRouteKeyName(), $value);
        $user = auth()->user();

        if ($user && ! $user->canViewAllDocuments()) {
            $query->whereHas('site', function ($siteQuery) use ($user) {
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
