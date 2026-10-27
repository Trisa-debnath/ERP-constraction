<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\ProjectDataTable;
use App\Enums\ProjectStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Project\StoreProjectRequest;
use App\Http\Requests\Backend\Project\UpdateProjectRequest;
use App\Models\Project;
use App\Modules\Projects\Services\ProjectService;
use App\Repositories\ProjectRepository;
use App\Repositories\UserRepository;

class ProjectController extends Controller
{
    public function index(ProjectDataTable $dataTable)
    {
        return $dataTable->render('admin.project.index', [
            'statuses' => ProjectStatus::options(),
        ]);
    }

    public function create()
    {
        return view('admin.project.create', [
            'statuses' => ProjectStatus::options(),
            'managers' => UserRepository::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreProjectRequest $request)
    {
        $project = app(ProjectService::class)->create($request->validated(), (int) $request->user()->id);

        activity()
            ->causedBy($request->user())
            ->performedOn($project)
            ->event('created')
            ->log('Created project');

        return to_route('admin.projects.index')->withSuccess(__('Project created successfully.'));
    }

    public function show(Project $project)
    {
        $project = ProjectRepository::accessibleQuery(auth()->user())->findOrFail($project->id);
        $project->load(['projectManager', 'sites.assignedSiteManager', 'attachments.uploader']);

        return view('admin.project.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $project->load('projectManager');

        return view('admin.project.edit', [
            'project' => $project,
            'statuses' => ProjectStatus::options(),
            'managers' => UserRepository::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        $project = app(ProjectService::class)->update($project, $request->validated(), (int) $request->user()->id);

        activity()
            ->causedBy($request->user())
            ->performedOn($project)
            ->event('updated')
            ->log('Updated project');

        return to_route('admin.projects.index')->withSuccess(__('Project updated successfully.'));
    }

    public function archiveToggle(Project $project)
    {
        $project = app(ProjectService::class)->toggleArchive($project, (int) auth()->id());

        activity()
            ->causedBy(auth()->user())
            ->performedOn($project)
            ->event('archived')
            ->withProperties(['archived_at' => $project->archived_at])
            ->log($project->archived_at ? 'Archived project' : 'Restored project');

        return back()->withSuccess(__('Project archive status updated.'));
    }

    public function destroy(Project $project)
    {
        activity()
            ->causedBy(auth()->user())
            ->performedOn($project)
            ->event('deleted')
            ->log('Deleted project');

        app(ProjectService::class)->delete($project);

        return back()->withSuccess(__('Project deleted successfully.'));
    }
}
