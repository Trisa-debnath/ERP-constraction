<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\Equipment;
use App\Models\EquipmentMovement;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class EquipmentRepository extends Repository
{
    public static function model()
    {
        return Equipment::class;
    }

    public static function queryWithRelations(): Builder
    {
        return self::query()
            ->with([
                'category',
                'assignedSite.project',
                'assignedStore.site.project',
                'assignments.site.project',
                'assignments.store.site.project',
                'assignments.assignedBy',
                'assignments.receivedBy',
                'meterReadings.site.project',
                'meterReadings.recordedBy',
                'statusHistories.site.project',
                'statusHistories.assignment',
                'statusHistories.meterReading',
                'statusHistories.changedBy',
                'movements.sourceSite.project',
                'movements.sourceStore.site',
                'movements.destinationSite.project',
                'movements.destinationStore.site',
                'movements.approvalRequests.currentStep',
                'attachments.uploader',
            ])
            ->withCount(['assignments', 'meterReadings', 'attachments', 'movements']);
    }

    public static function accessibleQuery(User $user): Builder
    {
        return self::applyAccessibilityScope(self::queryWithRelations()->active(), $user);
    }

    public static function applyAccessibilityScope(Builder $query, User $user): Builder
    {
        if ($user->isSuperAdministrator()) {
            return $query;
        }

        return $query->where(function (Builder $builder) use ($user) {
            $builder
                ->whereHas('assignedSite.siteAccesses', function (Builder $siteAccessQuery) use ($user) {
                    $siteAccessQuery->where('user_id', $user->id)
                        ->where(function (Builder $dateQuery) {
                            $dateQuery->whereNull('starts_at')
                                ->orWhere('starts_at', '<=', now()->toDateString());
                        })
                        ->where(function (Builder $dateQuery) {
                            $dateQuery->whereNull('ends_at')
                                ->orWhere('ends_at', '>=', now()->toDateString());
                        });
                })
                ->orWhereHas('assignments.site.siteAccesses', function (Builder $siteAccessQuery) use ($user) {
                    $siteAccessQuery->where('user_id', $user->id)
                        ->where(function (Builder $dateQuery) {
                            $dateQuery->whereNull('starts_at')
                                ->orWhere('starts_at', '<=', now()->toDateString());
                        })
                        ->where(function (Builder $dateQuery) {
                            $dateQuery->whereNull('ends_at')
                                ->orWhere('ends_at', '>=', now()->toDateString());
                        });
                })
                ->orWhereHas('movements.destinationSite.siteAccesses', function (Builder $siteAccessQuery) use ($user) {
                    $siteAccessQuery->where('user_id', $user->id)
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

    public static function accessibleMovementQuery(User $user): Builder
    {
        $query = EquipmentMovement::query()
            ->with([
                'equipment.category',
                'equipment.assignedSite.project',
                'sourceSite.project',
                'sourceStore.site',
                'destinationSite.project',
                'destinationStore.site',
                'creator',
                'dispatcher',
                'receiver',
                'approver',
                'attachments',
            ]);

        if ($user->isSuperAdministrator()) {
            return $query;
        }

        return $query->where(function (Builder $builder) use ($user) {
            $builder->whereHas('equipment', fn (Builder $equipmentQuery) => self::applyAccessibilityScope($equipmentQuery, $user));

            if (! $user->isSuperAdministrator()) {
                $builder->orWhereHas('destinationSite.siteAccesses', function (Builder $siteAccessQuery) use ($user) {
                    $siteAccessQuery->where('user_id', $user->id)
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
        });
    }

    public static function accessibleFindOrFail(User $user, int $equipmentId): Equipment
    {
        return self::accessibleQuery($user)->findOrFail($equipmentId);
    }
}
