<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\SiteManagerAssignmentDataTable;
use App\DataTables\SiteOverviewDataTable;
use App\DataTables\SiteDataTable;
use App\Enums\ProjectStatus;
use App\Enums\RecordStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Site\StoreSiteRequest;
use App\Http\Requests\Backend\Site\UpdateSiteRequest;
use App\Models\Equipment;
use App\Models\Labourer;
use App\Models\MaterialIssueRequest;
use App\Models\PurchaseReorderRequest;
use App\Models\Site;
use App\Models\SiteManagerAssignment;
use App\Models\SiteMaterialStock;
use App\Models\StockAlert;
use App\Models\SubcontractorContract;
use App\Modules\Sites\Services\SiteService;
use App\Repositories\ProjectRepository;
use App\Repositories\SiteRepository;
use App\Repositories\UserRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index(SiteDataTable $dataTable)
    {
        return $dataTable->render('admin.site.index', [
            'statuses' => ProjectStatus::options(),
            'projects' => ProjectRepository::accessibleQuery(auth()->user())->orderBy('project_name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.site.create', [
            'site' => new Site(['is_active' => true]),
            'statuses' => ProjectStatus::options(),
            'storeStatuses' => RecordStatus::options(),
            'projects' => ProjectRepository::query()->orderBy('project_name')->get(),
            'users' => UserRepository::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreSiteRequest $request)
    {
        $site = app(SiteService::class)->create($request->validated(), (int) $request->user()->id);

        activity()
            ->causedBy($request->user())
            ->performedOn($site)
            ->event('created')
            ->log('Created site');

        return to_route('admin.sites.index')->withSuccess(__('Site created successfully.'));
    }

    public function assignments(Request $request, SiteManagerAssignmentDataTable $dataTable)
    {
        $filters = $this->assignmentFilterState($request);

        return $dataTable->render('admin.site.assignments', [
            'projects' => ProjectRepository::accessibleQuery($request->user())->orderBy('project_name')->get(),
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->get(),
            'managers' => UserRepository::query()
                ->where(function (Builder $builder) use ($request) {
                    $builder->whereHas('siteAccesses', function (Builder $q) use ($request) {
                        $q->whereIn('site_id', SiteRepository::accessibleQuery($request->user())->select('sites.id'));
                    })->orWhereHas('employee.siteAssignments');
                })
                ->orderBy('name')
                ->get(),
            'filters' => $filters,
        ]);
    }

    public function storeAssignment(Request $request)
    {
        $validated = $request->validate([
            'site_id' => ['required', 'exists:sites,id'],
            'manager_user_id' => ['required', 'exists:users,id'],
            'assigned_from' => ['required', 'date'],
            'assigned_to' => ['nullable', 'date', 'after_or_equal:assigned_from'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $site = SiteRepository::accessibleEditFindOrFail($request->user(), (int) $validated['site_id']);

        $assignment = SiteManagerAssignment::create([
            'site_id' => $site->id,
            'manager_user_id' => $validated['manager_user_id'],
            'assigned_from' => $validated['assigned_from'],
            'assigned_to' => $validated['assigned_to'] ?? null,
            'remarks' => $validated['remarks'] ?? null,
            'assigned_by' => (int) $request->user()->id,
        ]);

        activity()
            ->causedBy($request->user())
            ->performedOn($site)
            ->event('manager-assigned')
            ->withProperties(['manager_user_id' => $validated['manager_user_id']])
            ->log('Assigned site manager');

        return to_route('admin.sites.assignments')->withSuccess(__('Manager assigned successfully.'));
    }

    public function updateAssignment(Request $request, SiteManagerAssignment $siteManagerAssignment)
    {
        $site = SiteRepository::accessibleEditFindOrFail($request->user(), $siteManagerAssignment->site_id);

        $validated = $request->validate([
            'assigned_to' => ['nullable', 'date'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $siteManagerAssignment->update([
            'assigned_to' => $validated['assigned_to'] ?? now()->toDateString(),
            'remarks' => $validated['remarks'] ?? $siteManagerAssignment->remarks,
        ]);

        activity()
            ->causedBy($request->user())
            ->performedOn($site)
            ->event('manager-assignment-ended')
            ->withProperties(['assignment_id' => $siteManagerAssignment->id])
            ->log('Ended site manager assignment');

        return to_route('admin.sites.assignments')->withSuccess(__('Assignment updated successfully.'));
    }

    public function overview(Request $request, SiteOverviewDataTable $dataTable)
    {
        $filters = $this->siteFilterState($request);
        $overviewQuery = $this->siteOverviewQuery($request);
        $liveSummaryQuery = $this->siteOverviewQuery($request, false);
        $filteredSites = (clone $overviewQuery)->get();

        $summary = [
            'visible_sites' => (clone $overviewQuery)->count(),
            'active_sites' => (clone $liveSummaryQuery)->where('is_active', true)->count(),
            'inactive_sites' => (clone $liveSummaryQuery)->where('is_active', false)->count(),
            'archived_sites' => (clone $this->siteOverviewQuery($request, true))->whereNotNull('archived_at')->count(),
            'stores' => $filteredSites->sum('stores_count'),
            'access_users' => $filteredSites->sum('site_accesses_count'),
        ];

        return $dataTable->render('admin.site.overview', [
            'projects' => ProjectRepository::accessibleQuery($request->user())->orderBy('project_name')->get(),
            'filters' => $filters,
            'summary' => $summary,
        ]);
    }

    public function show(Site $site)
    {
        $site = SiteRepository::accessibleEditFindOrFail(auth()->user(), $site->id);
        $site->load([
            'project',
            'assignedSiteManager',
            'stores.manager',
            'siteAccesses.user.roles',
            'managerAssignments.manager',
            'statusHistories.changedBy',
            'attachments.uploader',
        ]);

        return view('admin.site.show', compact('site'));
    }

    public function consolidated(Site $site)
    {
        $site = SiteRepository::accessibleEditFindOrFail(auth()->user(), $site->id);
        $site->load(['project', 'assignedSiteManager']);

        $materials = SiteMaterialStock::query()->where('site_id', $site->id)->with('material')->latest('id')->limit(25)->get();
        $equipment = Equipment::query()->where('assigned_site_id', $site->id)->latest('id')->limit(25)->get();
        $lowStockAlerts = StockAlert::query()->where('site_id', $site->id)
            ->whereIn('status', ['open', 'acknowledged'])->with('material')->latest('id')->get();
        $materialRequests = MaterialIssueRequest::query()->where('site_id', $site->id)
            ->whereNotIn('status', ['closed'])->latest('id')->limit(10)->get();
        $purchaseRequests = PurchaseReorderRequest::query()->where('site_id', $site->id)
            ->whereNotIn('status', ['closed', 'rejected'])->latest('id')->limit(10)->get();
        $contracts = SubcontractorContract::query()->where('site_id', $site->id)->with('subcontractor')->latest('id')->get();
        $labourers = Labourer::query()->where('assigned_site_id', $site->id)->latest('id')->get();

        return view('admin.site.consolidated', compact(
            'site', 'materials', 'equipment', 'lowStockAlerts',
            'materialRequests', 'purchaseRequests', 'contracts', 'labourers'
        ));
    }

    public function edit(Site $site)
    {
        $site = SiteRepository::accessibleEditFindOrFail(auth()->user(), $site->id);
        $site->load(['stores', 'siteAccesses']);

        return view('admin.site.edit', [
            'site' => $site,
            'statuses' => ProjectStatus::options(),
            'storeStatuses' => RecordStatus::options(),
            'projects' => ProjectRepository::query()->orderBy('project_name')->get(),
            'users' => UserRepository::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateSiteRequest $request, Site $site)
    {
        $site = SiteRepository::accessibleEditFindOrFail($request->user(), $site->id);
        $site = app(SiteService::class)->update($site, $request->validated(), (int) $request->user()->id);

        activity()
            ->causedBy($request->user())
            ->performedOn($site)
            ->event('updated')
            ->log('Updated site');

        return to_route('admin.sites.index')->withSuccess(__('Site updated successfully.'));
    }

    public function activeToggle(Site $site)
    {
        $site = SiteRepository::accessibleEditFindOrFail(auth()->user(), $site->id);

        if ($site->archived_at) {
            return back()->withError(__('Restore this site before changing its active state.'));
        }

        $site = app(SiteService::class)->toggleActive($site, (int) auth()->id());

        activity()
            ->causedBy(auth()->user())
            ->performedOn($site)
            ->event('toggled-active')
            ->withProperties(['is_active' => $site->is_active])
            ->log($site->is_active ? 'Activated site' : 'Deactivated site');

        return back()->withSuccess(__('Site active status updated.'));
    }

    public function archiveToggle(Site $site)
    {
        $site = SiteRepository::accessibleEditFindOrFail(auth()->user(), $site->id);
        $site = app(SiteService::class)->toggleArchive($site, (int) auth()->id());

        activity()
            ->causedBy(auth()->user())
            ->performedOn($site)
            ->event('archived')
            ->withProperties(['archived_at' => $site->archived_at])
            ->log($site->archived_at ? 'Archived site' : 'Restored site');

        return back()->withSuccess(__('Site archive status updated.'));
    }

    public function destroy(Site $site)
    {
        $site = SiteRepository::accessibleEditFindOrFail(auth()->user(), $site->id);

        activity()
            ->causedBy(auth()->user())
            ->performedOn($site)
            ->event('deleted')
            ->log('Deleted site');

        app(SiteService::class)->delete($site);

        return back()->withSuccess(__('Site deleted successfully.'));
    }

    private function assignmentFilterState(Request $request): array
    {
        return [
            'search' => $this->scalarInput($request, 'search'),
            'project' => $this->scalarInput($request, 'project'),
            'manager' => $this->scalarInput($request, 'manager'),
            'status' => $this->scalarInput($request, 'status'),
        ];
    }

    private function siteOverviewQuery(Request $request, bool $respectArchivedFilter = true): Builder
    {
        $filters = $this->siteFilterState($request);

        return SiteRepository::accessibleQuery($request->user())
            ->with([
                'project',
                'assignedSiteManager',
                'statusHistories' => fn ($query) => $query->latest()->limit(3),
            ])
            ->when($filters['search'], function (Builder $builder, string $search) {
                $builder->where(function (Builder $query) use ($search) {
                    $query->where('site_name', 'like', "%{$search}%")
                        ->orWhere('site_code', 'like', "%{$search}%")
                        ->orWhere('site_address', 'like', "%{$search}%");
                });
            })
            ->when($filters['project'], fn (Builder $builder, string $projectId) => $builder->where('project_id', $projectId))
            ->when($filters['status'], fn (Builder $builder, string $status) => $builder->where('status', $status))
            ->when($filters['active'] !== '', fn (Builder $builder) => $builder->where('is_active', $filters['active'] === '1'))
            ->when(
                $respectArchivedFilter && $filters['archived'] === 'yes',
                fn (Builder $builder) => $builder->whereNotNull('archived_at')
            )
            ->when(
                $respectArchivedFilter && $filters['archived'] !== 'yes',
                fn (Builder $builder) => $builder->whereNull('archived_at')
            )
            ->latest();
    }

    private function siteFilterState(Request $request): array
    {
        return [
            'search' => $this->scalarInput($request, 'search'),
            'project' => $this->scalarInput($request, 'project'),
            'status' => $this->scalarInput($request, 'status'),
            'active' => $this->scalarInput($request, 'active'),
            'user' => $this->scalarInput($request, 'user'),
            'archived' => $this->scalarInput($request, 'archived', 'no'),
        ];
    }

    private function scalarInput(Request $request, string $key, string $default = ''): string
    {
        $value = $request->input($key, $default);

        return is_scalar($value) ? trim((string) $value) : $default;
    }
}
