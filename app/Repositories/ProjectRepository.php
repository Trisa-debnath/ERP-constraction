<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class ProjectRepository extends Repository
{
    public static function model()
    {
        return Project::class;
    }

    public static function queryWithRelations(): Builder
    {
        return self::query()
            ->with(['projectManager', 'sites'])
            ->withCount('sites');
    }

    public static function accessibleQuery(User $user): Builder
    {
        $query = self::queryWithRelations();

        if ($user->isSuperAdministrator()) {
            return $query;
        }

        return $query->whereHas('sites.siteAccesses', function (Builder $builder) use ($user) {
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
}
