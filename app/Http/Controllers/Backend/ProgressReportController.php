<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\ProgressReportDataTable;
use App\Enums\ProgressReportPeriodType;
use App\Enums\ProgressReportStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\ProgressReport\GenerateProgressReportRevisionRequest;
use App\Http\Requests\Backend\ProgressReport\ReturnProgressReportRequest;
use App\Http\Requests\Backend\ProgressReport\StoreProgressReportRequest;
use App\Http\Requests\Backend\ProgressReport\UpdateProgressReportRequest;
use App\Models\ProgressReport;
use App\Modules\Progress\Services\ProgressReportApprovalService;
use App\Modules\Progress\Services\ProgressReportService;
use App\Models\MediaCategory;
use App\Models\MediaFolder;
use App\Repositories\EmployeeRepository;
use App\Repositories\ProgressReportRepository;
use App\Repositories\SiteRepository;
use App\Repositories\UserRepository;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ProgressReportController extends Controller
{
    public function __construct(
        private readonly ProgressReportService $progressReportService,
        private readonly ProgressReportApprovalService $progressReportApprovalService,
    ) {}

    public function index(Request $request, ProgressReportDataTable $dataTable)
    {
        $filters = $this->filterState($request);
        $query = ProgressReportRepository::accessibleQuery($request->user())
            ->withCount(['workItems', 'issueItems', 'attachments'])
            ->when($filters['site'], fn (Builder $builder, string $siteId) => $builder->where('site_id', $siteId))
            ->when($filters['period_type'], fn (Builder $builder, string $periodType) => $builder->where('period_type', $periodType))
            ->when($filters['status'], fn (Builder $builder, string $status) => $builder->where('status', $status))
            ->when($filters['month'], function (Builder $builder, string $month) {
                $builder->whereBetween('report_date', [
                    Carbon::parse($month.'-01')->startOfMonth()->toDateString(),
                    Carbon::parse($month.'-01')->endOfMonth()->toDateString(),
                ]);
            })
            ->when($filters['search'], function (Builder $builder, string $search) {
                $builder->where(function (Builder $query) use ($search) {
                    $query->where('report_number', 'like', "%{$search}%")
                        ->orWhere('summary', 'like', "%{$search}%")
                        ->orWhereHas('site', fn (Builder $siteQuery) => $siteQuery->where('site_name', 'like', "%{$search}%"));
                });
            });


        return $dataTable->render('admin.progress-report.index', [
            'filters' => $filters,
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->get(),
            'periodTypes' => ProgressReportPeriodType::options(),
            'statuses' => ProgressReportStatus::options(),
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.progress-report.create', array_merge(
            $this->formViewData($request, new ProgressReport([
                'period_type' => ProgressReportPeriodType::Daily,
                'report_date' => now()->toDateString(),
                'status' => ProgressReportStatus::Draft,
            ])),
            [
                'latestReports' => ProgressReportRepository::accessibleQuery($request->user())
                    ->latest('report_date')
                    ->limit(6)
                    ->get(),
            ]
        ));
    }

    public function store(StoreProgressReportRequest $request)
    {
        $report = $this->progressReportService->createDraft($request->validated(), (int) $request->user()->id);

        activity()
            ->causedBy($request->user())
            ->performedOn($report)
            ->event('created')
            ->log('Created progress report draft');

        return to_route('admin.progress-reports.show', $report)->withSuccess(__('Progress report draft created successfully.'));
    }

    public function show(Request $request, ProgressReport $progressReport)
    {
        $report = $this->progressReportService->loadFullReport(
            ProgressReportRepository::accessibleFindOrFail($request->user(), $progressReport->id)
        );
        $report->load([
            'approvalRequests.currentStep.role',
            'approvalRequests.currentStep.user',
        ]);

        if ($request->string('format')->toString() === 'print') {
            return view('admin.progress-report.print', [
                'report' => $report,
                'periodTypes' => ProgressReportPeriodType::options(),
                'statuses' => ProgressReportStatus::options(),
            ]);
        }

        if ($request->string('format')->toString() === 'pdf') {
            $pdf = Pdf::loadView('admin.progress-report.print', [
                'report' => $report,
                'periodTypes' => ProgressReportPeriodType::options(),
                'statuses' => ProgressReportStatus::options(),
            ]);

            return $pdf->download($report->report_number.'.pdf');
        }

        $familyReports = ProgressReportRepository::accessibleQuery($request->user())
            ->where('report_family_uuid', $report->report_family_uuid)
            ->orderByDesc('revision_number')
            ->get();

        return view('admin.progress-report.show', [
            'report' => $report,
            'familyReports' => $familyReports,
            'linkedApprovalRequest' => $report->approvalRequests->first(),
            'approvalManaged' => $this->progressReportApprovalService->usesApprovalEngine($report),
            'periodTypes' => ProgressReportPeriodType::options(),
            'statuses' => ProgressReportStatus::options(),
            'actionPermissions' => $this->actionPermissions($request, $report),
        ]);
    }

    public function edit(Request $request, ProgressReport $progressReport)
    {
        $report = ProgressReportRepository::accessibleFindOrFail($request->user(), $progressReport->id);
        $report = $this->progressReportService->loadFullReport($report);

        abort_unless($report->canBeEditedBy($request->user()), 403);

        return view('admin.progress-report.edit', $this->formViewData($request, $report));
    }

    public function update(UpdateProgressReportRequest $request, ProgressReport $progressReport)
    {
        $report = ProgressReportRepository::accessibleFindOrFail($request->user(), $progressReport->id);
        abort_unless($report->canBeEditedBy($request->user()), 403);
        $report = $this->progressReportService->update($report, $request->validated(), (int) $request->user()->id);

        activity()
            ->causedBy($request->user())
            ->performedOn($report)
            ->event('updated')
            ->log('Updated progress report');

        return to_route('admin.progress-reports.show', $report)->withSuccess(__('Progress report updated successfully.'));
    }

    public function revise(GenerateProgressReportRevisionRequest $request, ProgressReport $progressReport)
    {
        $report = ProgressReportRepository::accessibleFindOrFail($request->user(), $progressReport->id);
        abort_unless($report->canCreateRevision($request->user()), 403);
        $revision = $this->progressReportService->generateRevision($report, $request->validated(), (int) $request->user()->id);

        activity()
            ->causedBy($request->user())
            ->performedOn($revision)
            ->event('revision-created')
            ->withProperties(['source_report_id' => $report->id])
            ->log('Created progress report revision');

        return to_route('admin.progress-reports.edit', $revision)->withSuccess(__('Revision draft created successfully.'));
    }

    public function submit(Request $request, ProgressReport $progressReport)
    {
        $report = ProgressReportRepository::accessibleFindOrFail($request->user(), $progressReport->id);
        abort_unless($report->canBeSubmittedBy($request->user()), 403);
        $report = $this->progressReportService->submit($report, (int) $request->user()->id);
        $this->progressReportApprovalService->submitForApproval($report, $request->user());

        activity()
            ->causedBy($request->user())
            ->performedOn($report)
            ->event('submitted')
            ->log('Submitted progress report');

        return back()->withSuccess(__('Progress report submitted successfully.'));
    }

    public function review(Request $request, ProgressReport $progressReport)
    {
        $report = ProgressReportRepository::accessibleFindOrFail($request->user(), $progressReport->id);
        abort_unless($report->canBeReviewedBy($request->user()), 403);

        if ($this->progressReportApprovalService->usesApprovalEngine($report)) {
            return back()->withErrors([
                'approval' => __('This progress report is managed through the approval inbox. Use the linked approval request instead.'),
            ]);
        }

        $report = $this->progressReportService->startReview($report, (int) $request->user()->id);

        activity()
            ->causedBy($request->user())
            ->performedOn($report)
            ->event('review-started')
            ->log('Started progress report review');

        return back()->withSuccess(__('Progress report moved to review successfully.'));
    }

    public function returnToAuthor(ReturnProgressReportRequest $request, ProgressReport $progressReport)
    {
        $report = ProgressReportRepository::accessibleFindOrFail($request->user(), $progressReport->id);
        abort_unless($report->canBeReturnedBy($request->user()), 403);

        if ($this->progressReportApprovalService->usesApprovalEngine($report)) {
            return back()->withErrors([
                'approval' => __('This progress report is managed through the approval inbox. Use the linked approval request instead.'),
            ]);
        }

        $report = $this->progressReportService->returnForRevision($report, (string) $request->validated('remarks'), (int) $request->user()->id);

        activity()
            ->causedBy($request->user())
            ->performedOn($report)
            ->event('returned')
            ->log('Returned progress report for revision');

        return back()->withSuccess(__('Progress report returned successfully.'));
    }

    public function approve(Request $request, ProgressReport $progressReport)
    {
        $report = ProgressReportRepository::accessibleFindOrFail($request->user(), $progressReport->id);
        abort_unless($report->canBeApprovedBy($request->user()), 403);

        if ($this->progressReportApprovalService->usesApprovalEngine($report)) {
            return back()->withErrors([
                'approval' => __('This progress report is managed through the approval inbox. Use the linked approval request instead.'),
            ]);
        }

        $report = $this->progressReportService->approve($report, $request->string('remarks')->toString(), (int) $request->user()->id);

        activity()
            ->causedBy($request->user())
            ->performedOn($report)
            ->event('approved')
            ->log('Approved progress report');

        return back()->withSuccess(__('Progress report approved successfully.'));
    }

    public function destroy(Request $request, ProgressReport $progressReport)
    {
        $report = ProgressReportRepository::accessibleFindOrFail($request->user(), $progressReport->id);
        abort_unless($report->canBeDeletedBy($request->user()), 403);

        $report->delete();

        activity()
            ->causedBy($request->user())
            ->performedOn($report)
            ->event('deleted')
            ->log('Deleted progress report draft');

        return to_route('admin.progress-reports.index')->withSuccess(__('Progress report draft deleted successfully.'));
    }

    private function formViewData(Request $request, ProgressReport $report): array
    {
        $mediaFolders = MediaFolder::query()
            ->with('children')
            ->whereNull('deleted_at')
            ->whereNull('parent_id')
            ->orderBy('name')
            ->get()
            ->flatMap(function (MediaFolder $parent) {
                $rows = [[
                    'id' => $parent->id,
                    'label' => $parent->name,
                    'slug' => $parent->slug,
                ]];

                foreach ($parent->children->sortBy('name') as $child) {
                    $rows[] = [
                        'id' => $child->id,
                        'label' => '— '.$child->name,
                        'slug' => $child->slug,
                    ];
                }

                return $rows;
            })
            ->values();

        return [
            'report' => $report,
            'sites' => SiteRepository::accessibleQuery($request->user())->orderBy('site_name')->get(),
            'users' => UserRepository::query()->orderBy('name')->get(),
            'employees' => EmployeeRepository::accessibleQuery($request->user())->orderBy('name')->get(),
            'periodTypes' => ProgressReportPeriodType::options(),
            'statuses' => ProgressReportStatus::options(),
            'mediaFolders' => $mediaFolders,
            'mediaCategories' => MediaCategory::query()->whereNull('deleted_at')->orderBy('name')->get(),
            'defaultAttachmentFolderId' => $mediaFolders->firstWhere('slug', 'progress-report')['id'] ?? null,
        ];
    }

    private function filterState(Request $request): array
    {
        return [
            'search' => (string) $request->string('search'),
            'site' => (string) $request->string('site'),
            'period_type' => (string) $request->string('period_type'),
            'status' => (string) $request->string('status'),
            'month' => (string) $request->string('month'),
        ];
    }

    private function actionPermissions(Request $request, ProgressReport $report): array
    {
        $user = $request->user();

        return [
            'edit' => $report->canBeEditedBy($user),
            'submit' => $report->canBeSubmittedBy($user),
            'review' => $report->canBeReviewedBy($user) && ! $this->progressReportApprovalService->usesApprovalEngine($report),
            'approve' => $report->canBeApprovedBy($user) && ! $this->progressReportApprovalService->usesApprovalEngine($report),
            'return' => $report->canBeReturnedBy($user) && ! $this->progressReportApprovalService->usesApprovalEngine($report),
            'delete' => $report->canBeDeletedBy($user),
            'revise' => $report->canCreateRevision($user),
            'print' => $report->status === ProgressReportStatus::Approved,
            'download_pdf' => $report->status === ProgressReportStatus::Approved,
            'view_history' => true,
        ];
    }
}
