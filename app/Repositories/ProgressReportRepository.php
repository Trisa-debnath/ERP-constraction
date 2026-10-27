<?php

namespace App\Repositories;

use App\Enums\ConstructionRole;
use Abedin\Maker\Repositories\Repository;
use App\Models\ProgressReport;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class ProgressReportRepository extends Repository
{
    public static function model()
    {
        return ProgressReport::class;
    }

    public static function queryWithRelations(): Builder
    {
        return self::query()->with([
            'site.project',
            'supervisorUser',
            'supervisorEmployee',
            'preparedBy',
            'submittedBy',
            'reviewedBy',
            'approvedBy',
            'returnedBy',
        ]);
    }

    public static function accessibleQuery(User $user): Builder
    {
        $query = self::queryWithRelations();

        if ($user->isSuperAdministrator()) {
            return $query;
        }

        $query->whereIn('site_id', SiteRepository::accessibleQuery($user)->select('sites.id'));

        // if ($user->hasRole(ConstructionRole::Supervisor->value)) {
        //     return $query->where('created_by', $user->id);
        // }

        // if ($user->hasRole(ConstructionRole::SiteManager->value)) {
        //     return $query->where('status', '!=', \App\Enums\ProgressReportStatus::Draft->value);
        // }

        return $query;
    }

    public static function accessibleFindOrFail(User $user, int $reportId): ProgressReport
    {
        return self::accessibleQuery($user)->findOrFail($reportId);
    }
}
