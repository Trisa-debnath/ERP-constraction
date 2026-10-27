<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Enums\ConstructionRole;
use App\Models\Occupant;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class OccupantRepository extends Repository
{
    public static function model()
    {
        return Occupant::class;
    }

    public static function queryWithRelations(): Builder
    {
        return self::query()
            ->with([
                'linkedEmployee.designation',
                'linkedSupplier',
                'activeAllocation.site.project',
                'activeAllocation.allocatedBy',
                'allocations.site.project',
                'allocations.allocatedBy',
                'allocations.endedBy',
            ])
            ->withCount('allocations');
    }

    public static function accessibleQuery(User $user): Builder
    {
        $query = self::queryWithRelations();

        if ($user->isSuperAdministrator() || $user->hasRole(ConstructionRole::HrAttendanceOfficer->value)) {
            return $query;
        }

        return $query->where(function (Builder $builder) use ($user) {
            $builder->where('created_by', $user->id)
                ->orWhereHas('allocations.site.siteAccesses', function (Builder $accessQuery) use ($user) {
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

    public static function accessibleFindOrFail(User $user, int $occupantId): Occupant
    {
        return self::accessibleQuery($user)->findOrFail($occupantId);
    }
}
