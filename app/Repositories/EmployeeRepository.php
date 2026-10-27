<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Enums\ConstructionRole;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class EmployeeRepository extends Repository
{
    public static function model()
    {
        return Employee::class;
    }

    public static function queryWithRelations(): Builder
    {
        return self::query()
            ->with([
                'department',
                'designation.department',
                'user',
                'assignedSite.project',
                'siteAssignments.site.project',
                'siteAssignments.designation',
                'siteAssignments.assignedBy',
            ])
            ->withCount('siteAssignments');
    }

    public static function accessibleQuery(User $user): Builder
    {
        $query = self::queryWithRelations();

        if ($user->isSuperAdministrator() || $user->hasRole(ConstructionRole::HrAttendanceOfficer->value)) {
            return $query;
        }

        return $query->whereHas('siteAssignments.site.siteAccesses', function (Builder $builder) use ($user) {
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

    public static function accessibleFindOrFail(User $user, int $employeeId): Employee
    {
        return self::accessibleQuery($user)->findOrFail($employeeId);
    }
}
