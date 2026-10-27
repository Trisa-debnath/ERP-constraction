<?php

namespace App\Modules\Sites\Services;

use App\Models\Site;
use App\Models\SiteManagerAssignment;
use App\Models\SiteStatusHistory;
use App\Repositories\SiteRepository;
use App\Repositories\SiteStoreRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SiteService
{
    public function create(array $data, int $actorId): Site
    {
        return DB::transaction(function () use ($data, $actorId) {
            $site = SiteRepository::create(array_merge($this->sitePayload($data), [
                'created_by' => $actorId,
            ]));

            $this->syncStores($site, collect($data['stores'] ?? []));
            $this->syncAccess($site, collect($data['access_user_ids'] ?? []), $actorId);
            $this->recordManagerAssignment($site, null, $site->assigned_site_manager_user_id, $actorId);
            $this->recordStatusHistory($site, null, $site->status?->value ?? (string) $site->status, $actorId, $data['status_remarks'] ?? null);

            return $site->fresh(['project', 'assignedSiteManager', 'stores', 'siteAccesses.user', 'managerAssignments', 'statusHistories']);
        });
    }

    public function update(Site $site, array $data, int $actorId): Site
    {
        return DB::transaction(function () use ($site, $data, $actorId) {
            $originalManagerId = $site->assigned_site_manager_user_id;
            $originalStatus = $site->status?->value ?? (string) $site->status;

            $site->update(array_merge($this->sitePayload($data), [
                'updated_by' => $actorId,
            ]));

            $this->syncStores($site, collect($data['stores'] ?? []));
            $this->syncAccess($site, collect($data['access_user_ids'] ?? []), $actorId);
            $this->recordManagerAssignment($site, $originalManagerId, $site->assigned_site_manager_user_id, $actorId);
            $this->recordStatusHistory($site, $originalStatus, $site->status?->value ?? (string) $site->status, $actorId, $data['status_remarks'] ?? null);

            return $site->fresh(['project', 'assignedSiteManager', 'stores', 'siteAccesses.user', 'managerAssignments', 'statusHistories']);
        });
    }

    public function toggleActive(Site $site, int $actorId): Site
    {
        $site->update([
            'is_active' => ! $site->is_active,
            'updated_by' => $actorId,
        ]);

        return $site->fresh();
    }

    public function toggleArchive(Site $site, int $actorId): Site
    {
        $isArchiving = ! $site->archived_at;

        $site->update([
            'archived_at' => $isArchiving ? now() : null,
            'is_active' => $isArchiving ? false : $site->is_active,
            'updated_by' => $actorId,
        ]);

        return $site->fresh();
    }

    public function delete(Site $site): void
    {
        $site->delete();
    }

    private function sitePayload(array $data): array
    {
        return [
            'project_id' => $data['project_id'],
            'site_code' => $data['site_code'],
            'site_name' => $data['site_name'],
            'site_description' => $data['site_description'] ?? null,
            'site_address' => $data['site_address'],
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'start_date' => $data['start_date'] ?? null,
            'expected_end_date' => $data['expected_end_date'] ?? null,
            'actual_end_date' => $data['actual_end_date'] ?? null,
            'estimated_budget' => $data['estimated_budget'] ?? null,
            'status' => $data['status'],
            'assigned_site_manager_user_id' => $data['assigned_site_manager_user_id'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? true),
        ];
    }

    private function syncStores(Site $site, Collection $stores): void
    {
        $keepIds = [];

        foreach ($stores as $storeData) {
            if (! filled($storeData['store_code'] ?? null) || ! filled($storeData['store_name'] ?? null)) {
                continue;
            }

            $store = SiteStoreRepository::query()->updateOrCreate(
                [
                    'id' => $storeData['id'] ?? null,
                    'site_id' => $site->id,
                ],
                [
                    'store_code' => $storeData['store_code'],
                    'store_name' => $storeData['store_name'],
                    'location_description' => $storeData['location_description'] ?? null,
                    'manager_user_id' => $storeData['manager_user_id'] ?? null,
                    'status' => $storeData['status'] ?? 'active',
                ]
            );

            $keepIds[] = $store->id;
        }

        $site->stores()->whereNotIn('id', $keepIds)->delete();
    }

    private function syncAccess(Site $site, Collection $userIds, int $actorId): void
    {
        $normalizedUserIds = $userIds
            ->filter(fn (mixed $userId) => filled($userId))
            ->map(fn (mixed $userId) => (int) $userId)
            ->unique()
            ->values();

        $site->siteAccesses()->whereNotIn('user_id', $normalizedUserIds)->delete();

        foreach ($normalizedUserIds as $userId) {
            $user = UserRepository::findOrFail($userId);
            $roleId = $user->roles()->value('roles.id');

            $site->siteAccesses()->updateOrCreate(
                [
                    'user_id' => $userId,
                    'site_id' => $site->id,
                    'role_id' => $roleId,
                ],
                [
                    'can_view_all_site_data' => true,
                    'assigned_by' => $actorId,
                ]
            );
        }

        if ($site->assigned_site_manager_user_id) {
            $manager = UserRepository::findOrFail($site->assigned_site_manager_user_id);
            $managerRoleId = $manager->roles()->value('roles.id');

            $site->siteAccesses()->updateOrCreate(
                [
                    'user_id' => $manager->id,
                    'site_id' => $site->id,
                    'role_id' => $managerRoleId,
                ],
                [
                    'can_view_all_site_data' => true,
                    'assigned_by' => $actorId,
                ]
            );
        }
    }

    private function recordManagerAssignment(Site $site, ?int $oldManagerId, ?int $newManagerId, int $actorId): void
    {
        if ($oldManagerId === $newManagerId) {
            return;
        }

        if ($oldManagerId) {
            SiteManagerAssignment::query()
                ->where('site_id', $site->id)
                ->where('manager_user_id', $oldManagerId)
                ->whereNull('assigned_to')
                ->latest('assigned_from')
                ->first()
                ?->update(['assigned_to' => now()->toDateString()]);
        }

        if ($newManagerId) {
            SiteManagerAssignment::create([
                'site_id' => $site->id,
                'manager_user_id' => $newManagerId,
                'assigned_from' => now()->toDateString(),
                'assigned_by' => $actorId,
            ]);
        }
    }

    private function recordStatusHistory(Site $site, ?string $oldStatus, ?string $newStatus, int $actorId, ?string $remarks): void
    {
        if ($oldStatus === $newStatus && $oldStatus !== null) {
            return;
        }

        SiteStatusHistory::create([
            'site_id' => $site->id,
            'from_status' => $oldStatus,
            'to_status' => $newStatus,
            'remarks' => $remarks,
            'changed_by' => $actorId,
        ]);
    }
}
