<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class SiteRepository extends Repository
{
    public static function model()
    {
        return Site::class;
    }

    public static function queryWithRelations(): Builder
    {
        return self::query()
            ->with(['project', 'assignedSiteManager', 'stores', 'siteAccesses.user'])
            ->withCount(['stores', 'siteAccesses']);
    }

    public static function accessibleQuery(User $user): Builder
    {
        $query = self::queryWithRelations()->active();

        if ($user->isSuperAdministrator()) {
            return $query;
        }

        return $query->whereHas('siteAccesses', function (Builder $builder) use ($user) {
            $builder->where('user_id', $user->id)
                ->where(function (Builder $dateQuery) {
                    $dateQuery->whereNull('starts_at')
                        ->orWhere('starts_at', '<=', now()->toDateString());
                })
                ->where(function (Builder $dateQuery) {
                    $dateQuery->whereNull('ends_at')
                        ->orWhere('ends_at', '>=', now()->toDateString());
                });
        });
    }
    public static function accessibleIndexQuery(User $user): Builder
    {
        $query = self::queryWithRelations();

        if ($user->isSuperAdministrator()) {
            return $query;
        }

        return $query->whereHas('siteAccesses', function (Builder $builder) use ($user) {
            $builder->where('user_id', $user->id)
                ->where(function (Builder $dateQuery) {
                    $dateQuery->whereNull('starts_at')
                        ->orWhere('starts_at', '<=', now()->toDateString());
                })
                ->where(function (Builder $dateQuery) {
                    $dateQuery->whereNull('ends_at')
                        ->orWhere('ends_at', '>=', now()->toDateString());
                });
        });
    }

    public static function accessibleFindOrFail(User $user, int $siteId): Site
    {
        return self::accessibleQuery($user)->findOrFail($siteId);
    }

    public static function accessibleEditFindOrFail(User $user, int $siteId): Site
    {
        return self::accessibleIndexQuery($user)->findOrFail($siteId);
    }
}
