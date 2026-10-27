<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Enums\ConstructionRole;
use App\Models\OccupancyAllocation;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class OccupancyAllocationRepository extends Repository
{
    public static function model()
    {
        return OccupancyAllocation::class;
    }

    public static function queryWithRelations(): Builder
    {
        return self::query()->with([
            'occupant.linkedEmployee',
            'occupant.linkedSupplier',
            'site.project',
            'allocatedBy',
            'endedBy',
        ]);
    }

    public static function accessibleQuery(User $user): Builder
    {
        $query = self::queryWithRelations();

        if ($user->isSuperAdministrator() || $user->hasRole(ConstructionRole::HrAttendanceOfficer->value)) {
            return $query;
        }

        return $query->whereHas('site.siteAccesses', function (Builder $builder) use ($user) {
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
