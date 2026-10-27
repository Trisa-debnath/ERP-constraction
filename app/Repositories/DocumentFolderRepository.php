<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\DocumentFolder;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class DocumentFolderRepository extends Repository
{
    public static function model()
    {
        return DocumentFolder::class;
    }

    public static function queryWithRelations(): Builder
    {
        return self::query()->with(['site.project', 'parent', 'children', 'creator']);
    }

    public static function accessibleQuery(User $user): Builder
    {
        $query = self::queryWithRelations();

        if ($user->canViewAllDocuments()) {
            return $query;
        }

        return $query->whereHas('site', function (Builder $siteQuery) use ($user) {
            $siteQuery->whereHas('siteAccesses', function (Builder $accessQuery) use ($user) {
                $accessQuery->where('user_id', $user->id)
                    ->where(function (Builder $dateQuery) {
                        $dateQuery->whereNull('starts_at')
                            ->orWhere('starts_at', '<=', now()->toDateString());
                    })
                    ->where(function (Builder $dateQuery) {
                        $dateQuery->whereNull('ends_at')
                            ->orWhere('ends_at', '>=', now()->toDateString());
                    });
            });
        });
    }

    public static function accessibleFindOrFail(User $user, int $folderId): DocumentFolder
    {
        return self::accessibleQuery($user)->findOrFail($folderId);
    }
}
