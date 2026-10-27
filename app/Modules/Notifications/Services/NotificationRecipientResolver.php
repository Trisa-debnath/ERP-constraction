<?php

namespace App\Modules\Notifications\Services;

use App\Enums\ApprovalStepApproverType;
use App\Models\ApprovalRequest;
use App\Models\ApprovalRequestStep;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class NotificationRecipientResolver
{
    public function siteUsersWithPermission(?int $siteId, ?string $permission = null): Collection
    {
        return $this->activeUsersQuery()
            ->when($siteId, function (Builder $query) use ($siteId) {
                $query->where(function (Builder $scoped) use ($siteId) {
                    $scoped->whereHas('roles', fn (Builder $roleQuery) => $roleQuery->where('name', 'Super Administrator'))
                        ->orWhereHas('siteAccesses', function (Builder $accessQuery) use ($siteId) {
                            $accessQuery->where('site_id', $siteId)
                                ->where(function (Builder $dateQuery) {
                                    $dateQuery->whereNull('starts_at')->orWhere('starts_at', '<=', now()->toDateString());
                                })
                                ->where(function (Builder $dateQuery) {
                                    $dateQuery->whereNull('ends_at')->orWhere('ends_at', '>=', now()->toDateString());
                                });
                        });
                });
            })
            ->get()
            ->filter(fn (User $user) => blank($permission) || $user->can($permission))
            ->unique('id')
            ->values();
    }

    public function approvalCurrentRecipients(ApprovalRequest $approvalRequest): Collection
    {
        $approvalRequest->loadMissing(['currentStep.role', 'currentStep.user']);

        $step = $approvalRequest->currentStep;

        if (! $step instanceof ApprovalRequestStep) {
            return collect();
        }

        return match ($step->approver_type) {
            ApprovalStepApproverType::User => $this->usersByIds([$step->user_id]),
            ApprovalStepApproverType::Role => $this->usersByRole($step->role?->name, $step),
        };
    }

    public function usersByIds(array $ids): Collection
    {
        return $this->activeUsersQuery()
            ->whereIn('id', array_filter($ids))
            ->get();
    }

    public function usersByRole(?string $roleName, ?ApprovalRequestStep $step = null, ?int $siteId = null): Collection
    {
        if (blank($roleName)) {
            return collect();
        }

        return $this->activeUsersQuery()
            ->whereHas('roles', fn (Builder $query) => $query->where('name', $roleName))
            ->when($siteId, function (Builder $query) use ($siteId) {
                $query->where(function (Builder $scoped) use ($siteId) {
                    $scoped->whereHas('roles', fn (Builder $roleQuery) => $roleQuery->where('name', 'Super Administrator'))
                        ->orWhereHas('siteAccesses', function (Builder $accessQuery) use ($siteId) {
                            $accessQuery->where('site_id', $siteId)
                                ->where(function (Builder $dateQuery) {
                                    $dateQuery->whereNull('starts_at')->orWhere('starts_at', '<=', now()->toDateString());
                                })
                                ->where(function (Builder $dateQuery) {
                                    $dateQuery->whereNull('ends_at')->orWhere('ends_at', '>=', now()->toDateString());
                                });
                        });
                });
            })
            ->get()
            ->filter(fn (User $user) => ! $step || $this->matchesStepPermission($user, $step))
            ->values();
    }

    private function activeUsersQuery(): Builder
    {
        return User::query()
            ->where('is_active', true)
            ->whereNull('deleted_at');
    }

    private function matchesStepPermission(User $user, ApprovalRequestStep $step): bool
    {
        if ($step->required_permission_id === null) {
            return true;
        }

        return $user->hasPermissionTo($step->requiredPermission?->name ?? '');
    }
}
