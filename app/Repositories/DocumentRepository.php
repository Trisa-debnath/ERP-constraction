<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class DocumentRepository extends Repository
{
    public static function model()
    {
        return Document::class;
    }

    public static function queryWithRelations(): Builder
    {
        return self::query()->with([
            'site.project',
            'folder.parent',
            'category',
            'creator',
            'updater',
            'currentVersion.uploader',
        ]);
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

    public static function accessibleFindOrFail(User $user, int $documentId): Document
    {
        return self::accessibleQuery($user)->findOrFail($documentId);
    }
}
