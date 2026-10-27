<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentFolder extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'site_id',
        'parent_id',
        'name',
        'path',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'folder_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function resolveRouteBinding($value, $field = null): ?self
    {
        $query = $this->newQuery()->with(['site.project', 'parent', 'children', 'creator'])
            ->where($field ?? $this->getRouteKeyName(), $value);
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
