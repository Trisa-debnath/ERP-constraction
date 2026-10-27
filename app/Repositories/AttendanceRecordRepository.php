<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Enums\ConstructionRole;
use App\Models\AttendanceRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class AttendanceRecordRepository extends Repository
{
    public static function model()
    {
        return AttendanceRecord::class;
    }

    public static function queryWithRelations(): Builder
    {
        return self::query()
            ->with([
                'employee.department',
                'employee.designation',
                'site.project',
                'shift',
                'recorder',
                'editor',
            ]);
    }

    public static function accessibleQuery(User $user): Builder
    {
        $query = self::queryWithRelations();

        if ($user->isSuperAdministrator() || $user->hasRole(ConstructionRole::HrAttendanceOfficer->value)) {
            return $query;
        }

        return $query->whereIn('site_id', SiteRepository::accessibleQuery($user)->select('sites.id'));
    }

    public static function accessibleFindOrFail(User $user, int $recordId): AttendanceRecord
    {
        return self::accessibleQuery($user)->findOrFail($recordId);
    }
}
