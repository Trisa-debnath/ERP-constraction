<?php

namespace App\Modules\Projects\Services;

use App\Models\Project;
use App\Repositories\ProjectRepository;
use Illuminate\Support\Facades\DB;

class ProjectService
{
    public function create(array $data, int $actorId): Project
    {
        return DB::transaction(function () use ($data, $actorId) {
            $project = ProjectRepository::create(array_merge($data, [
                'created_by' => $actorId,
            ]));

            return $project->fresh(['projectManager', 'sites']);
        });
    }

    public function update(Project $project, array $data, int $actorId): Project
    {
        return DB::transaction(function () use ($project, $data, $actorId) {
            $project->update(array_merge($data, [
                'updated_by' => $actorId,
            ]));

            return $project->fresh(['projectManager', 'sites']);
        });
    }

    public function toggleArchive(Project $project, int $actorId): Project
    {
        $project->update([
            'archived_at' => $project->archived_at ? null : now(),
            'updated_by' => $actorId,
        ]);

        return $project->fresh();
    }

    public function delete(Project $project): void
    {
        $project->delete();
    }
}
