<?php

namespace App\Modules\Progress\Services;

use App\Enums\ProgressReportPeriodType;
use App\Enums\ProgressReportStatus;
use App\Models\Attachment;
use App\Models\EmployeeSiteAssignment;
use App\Models\ProgressReport;
use App\Models\ProgressReportStatusHistory;
use App\Models\Site;
use App\Models\SiteManagerAssignment;
use App\Models\SiteStatusHistory;
use App\Models\UserSiteAccess;
use App\Modules\Common\Documents\DocumentNumberService;
use App\Modules\Common\Exceptions\InvalidWorkflowTransitionException;
use App\Modules\Notifications\Services\ConstructionNotificationService;
use App\Repositories\ProgressReportRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProgressReportService
{
    public function __construct(
        private readonly DocumentNumberService $documentNumberService,
        private readonly \App\Modules\Common\Attachments\AttachmentService $attachmentService,
    ) {}

    public function createDraft(array $data, int $actorId): ProgressReport
    {
        return DB::transaction(function () use ($data, $actorId) {
            $periodType = ProgressReportPeriodType::from($data['period_type']);
            [$periodStart, $periodEnd] = $this->resolvePeriodDatesFromPayload($periodType, $data);
            $payload = array_merge($data, [
                'period_start' => $periodStart->toDateString(),
                'period_end' => $periodEnd->toDateString(),
            ]);

            $report = ProgressReportRepository::create(array_merge(
                $this->reportPayload($payload),
                [
                    'report_number' => $this->reserveUniqueReportNumber($periodType, (int) $data['site_id'], $data['report_date']),
                    'report_family_uuid' => (string) Str::uuid(),
                    'revision_number' => 1,
                    'status' => ProgressReportStatus::Draft->value,
                    'created_by' => $actorId,
                    'updated_by' => $actorId,
                ]
            ));

            $this->syncChildren($report, $payload);
            $this->syncAttachments($report, $payload, $actorId);
            $this->recordHistory($report, null, ProgressReportStatus::Draft, 'created', __('Draft created.'), $actorId);

            return $this->loadFullReport($report);
        });
    }

    public function generate(array $data, int $actorId): ProgressReport
    {
        return $this->createDraft($data, $actorId);
    }

    public function update(ProgressReport $report, array $data, int $actorId): ProgressReport
    {
        if (! in_array($report->status, [ProgressReportStatus::Draft, ProgressReportStatus::Returned], true)) {
            throw InvalidWorkflowTransitionException::fromState(
                'progress_report_edit',
                $report->status->value,
                ProgressReportStatus::Draft->value
            );
        }

        return DB::transaction(function () use ($report, $data, $actorId) {
            $periodType = ProgressReportPeriodType::from($data['period_type']);
            [$periodStart, $periodEnd] = $this->resolvePeriodDatesFromPayload($periodType, $data);
            $payload = array_merge($data, [
                'period_start' => $periodStart->toDateString(),
                'period_end' => $periodEnd->toDateString(),
            ]);

            $report->update(array_merge(
                $this->reportPayload($payload),
                [
                    'updated_by' => $actorId,
                ]
            ));

            $this->syncChildren($report, $payload);
            $this->syncAttachments($report, $payload, $actorId);
            $this->recordHistory(
                $report,
                $report->status,
                $report->status,
                $report->status === ProgressReportStatus::Returned ? 'revised' : 'edited',
                $data['remarks'] ?? null,
                $actorId
            );

            return $this->loadFullReport($report);
        });
    }

    public function generateRevision(ProgressReport $report, array $data, int $actorId): ProgressReport
    {
        if ($report->status !== ProgressReportStatus::Approved) {
            throw InvalidWorkflowTransitionException::fromState(
                'progress_report_revision',
                $report->status->value,
                ProgressReportStatus::Approved->value
            );
        }

        return DB::transaction(function () use ($report, $data, $actorId) {
            $source = $this->loadFullReport($report);
            $payload = $this->replicateReportPayload($source);

            $revision = ProgressReportRepository::create(array_merge(
                $this->reportPayload($payload),
                [
                    'report_number' => $this->reserveUniqueReportNumber(
                        ProgressReportPeriodType::from($payload['period_type']),
                        (int) $payload['site_id'],
                        $payload['report_date']
                    ),
                    'report_family_uuid' => $source->report_family_uuid,
                    'revision_number' => ((int) ProgressReport::query()
                        ->where('report_family_uuid', $source->report_family_uuid)
                        ->max('revision_number')) + 1,
                    'revision_of_id' => $source->id,
                    'status' => ProgressReportStatus::Draft->value,
                    'created_by' => $actorId,
                    'updated_by' => $actorId,
                ]
            ));

            $this->syncChildrenFromReport($revision, $source);

            $this->recordHistory(
                $revision,
                null,
                ProgressReportStatus::Draft,
                'revision-generated',
                $data['revision_reason'] ?? __('Revision created from approved report :number.', ['number' => $source->report_number]),
                $actorId,
                ['source_report_id' => $source->id]
            );

            return $this->loadFullReport($revision);
        });
    }

    public function submit(ProgressReport $report, int $actorId): ProgressReport
    {
        return DB::transaction(function () use ($report, $actorId) {
            $this->ensureTransition($report, [ProgressReportStatus::Draft, ProgressReportStatus::Returned], ProgressReportStatus::Submitted);

            $from = $report->status;

            $report->update([
                'status' => ProgressReportStatus::Submitted->value,
                'submitted_by' => $actorId,
                'submitted_at' => now(),
                'reviewed_by' => null,
                'reviewed_at' => null,
                'approved_by' => null,
                'approved_at' => null,
                'updated_by' => $actorId,
            ]);

            $this->recordHistory(
                $report,
                $from,
                ProgressReportStatus::Submitted,
                $from === ProgressReportStatus::Returned ? 'resubmitted' : 'submitted',
                null,
                $actorId
            );

            $report = $this->loadFullReport($report);
            app(ConstructionNotificationService::class)->notifyProgressReview($report);

            return $report;
        });
    }

    public function startReview(ProgressReport $report, int $actorId): ProgressReport
    {
        return DB::transaction(function () use ($report, $actorId) {
            $this->ensureTransition($report, [ProgressReportStatus::Submitted], ProgressReportStatus::UnderReview);

            $from = $report->status;

            $report->update([
                'status' => ProgressReportStatus::UnderReview->value,
                'reviewed_by' => $actorId,
                'reviewed_at' => now(),
                'updated_by' => $actorId,
            ]);

            $this->recordHistory($report, $from, ProgressReportStatus::UnderReview, 'reviewed', null, $actorId);

            $report = $this->loadFullReport($report);
            app(ConstructionNotificationService::class)->notifyProgressReview($report);

            return $report;
        });
    }

    public function returnForRevision(ProgressReport $report, string $remarks, int $actorId): ProgressReport
    {
        return DB::transaction(function () use ($report, $remarks, $actorId) {
            $this->ensureTransition($report, [ProgressReportStatus::Submitted, ProgressReportStatus::UnderReview], ProgressReportStatus::Returned);

            $from = $report->status;

            $report->update([
                'status' => ProgressReportStatus::Returned->value,
                'returned_by' => $actorId,
                'returned_at' => now(),
                'approved_by' => null,
                'approved_at' => null,
                'updated_by' => $actorId,
            ]);

            $this->recordHistory($report, $from, ProgressReportStatus::Returned, 'returned', $remarks, $actorId);

            return $this->loadFullReport($report);
        });
    }

    public function approve(ProgressReport $report, ?string $remarks, int $actorId): ProgressReport
    {
        return DB::transaction(function () use ($report, $remarks, $actorId) {
            $this->ensureTransition($report, [ProgressReportStatus::UnderReview], ProgressReportStatus::Approved);

            $from = $report->status;
            $activeRevisionKey = $this->buildActiveRevisionKey(
                $report->site_id,
                $report->period_type,
                $report->report_date,
                $report->period_start,
                $report->period_end
            );

            ProgressReport::query()
                ->where('active_revision_key', $activeRevisionKey)
                ->whereKeyNot($report->id)
                ->update([
                    'active_revision_key' => null,
                    'updated_at' => now(),
                ]);

            $report->update([
                'status' => ProgressReportStatus::Approved->value,
                'approved_by' => $actorId,
                'approved_at' => now(),
                'active_revision_key' => $activeRevisionKey,
                'updated_by' => $actorId,
            ]);

            $this->recordHistory($report, $from, ProgressReportStatus::Approved, 'approved', $remarks, $actorId);

            return $this->loadFullReport($report);
        });
    }

    public function loadFullReport(ProgressReport $report): ProgressReport
    {
        return $report->fresh([
            'site.project',
            'supervisorUser',
            'supervisorEmployee',
            'preparedBy',
            'submittedBy',
            'reviewedBy',
            'approvedBy',
            'returnedBy',
            'workItems',
            'issueItems',
            'attachments.uploader',
            'attachments.mediaFolder',
            'attachments.mediaCategory',
            'statusHistories.actor',
            'revisions.approvedBy',
            'revisions.returnedBy',
        ]);
    }

    private function reportPayload(array $data): array
    {
        return [
            'site_id' => $data['site_id'],
            'period_type' => $data['period_type'],
            'report_date' => $data['report_date'],
            'period_start' => $data['period_start'] ?? null,
            'period_end' => $data['period_end'] ?? null,
            'supervisor_user_id' => $data['supervisor_user_id'] ?? null,
            'supervisor_employee_id' => $data['supervisor_employee_id'] ?? null,
            'work_completed' => $data['work_completed'] ?? null,
            'work_in_progress' => $data['work_in_progress'] ?? null,
            'workforce_count' => $data['workforce_count'] ?? null,
            'remarks' => $data['remarks'] ?? null,
            'issues' => $data['issues'] ?? null,
            'summary' => $data['summary'] ?? null,
            'progress_percentage' => $data['progress_percentage'] ?? null,
            'key_achievements' => $data['key_achievements'] ?? null,
            'outstanding_issues' => $data['outstanding_issues'] ?? null,
            'next_week_plan' => $data['next_week_plan'] ?? null,
            'completion_analysis' => $data['completion_analysis'] ?? null,
            'resource_utilization' => $data['resource_utilization'] ?? null,
            'milestones' => $data['milestones'] ?? null,
            'delays' => $data['delays'] ?? null,
            'risks' => $data['risks'] ?? null,
        ];
    }

    private function syncChildren(ProgressReport $report, array $data): void
    {
        $report->workItems()->delete();
        $report->issueItems()->delete();

        foreach (collect($data['work_items'] ?? [])->values() as $index => $item) {
            if (! filled($item['activity_name'] ?? null)) {
                continue;
            }

            $report->workItems()->create([
                'activity_name' => $item['activity_name'],
                'location_or_area' => $item['location_or_area'] ?? null,
                'planned_quantity' => $item['planned_quantity'] ?? null,
                'completed_quantity' => $item['completed_quantity'] ?? null,
                'unit' => $item['unit'] ?? null,
                'completion_percentage' => $item['completion_percentage'] ?? null,
                'remarks' => $item['remarks'] ?? null,
                'sort_order' => $item['sort_order'] ?? $index,
            ]);
        }

        foreach (collect($data['issue_items'] ?? [])->values() as $index => $item) {
            if (! filled($item['title'] ?? null)) {
                continue;
            }

            $report->issueItems()->create([
                'title' => $item['title'],
                'location_or_area' => $item['location_or_area'] ?? null,
                'impact_summary' => $item['impact_summary'] ?? null,
                'resolution_plan' => $item['resolution_plan'] ?? null,
                'is_resolved' => (bool) ($item['is_resolved'] ?? false),
                'sort_order' => $item['sort_order'] ?? $index,
            ]);
        }
    }

    private function syncChildrenFromReport(ProgressReport $target, ProgressReport $source): void
    {
        $this->syncChildren($target, [
            'work_items' => $source->workItems->map(fn ($item) => [
                'activity_name' => $item->activity_name,
                'location_or_area' => $item->location_or_area,
                'planned_quantity' => $item->planned_quantity,
                'completed_quantity' => $item->completed_quantity,
                'unit' => $item->unit,
                'completion_percentage' => $item->completion_percentage,
                'remarks' => $item->remarks,
                'sort_order' => $item->sort_order,
            ])->all(),
            'issue_items' => $source->issueItems->map(fn ($item) => [
                'title' => $item->title,
                'location_or_area' => $item->location_or_area,
                'impact_summary' => $item->impact_summary,
                'resolution_plan' => $item->resolution_plan,
                'is_resolved' => $item->is_resolved,
                'sort_order' => $item->sort_order,
            ])->all(),
        ]);
    }

    private function syncAttachments(ProgressReport $report, array $data, int $actorId): void
    {
        $files = collect($data['attachment_files'] ?? [])
            ->filter(fn ($file) => $file instanceof UploadedFile)
            ->values();

        if ($files->isEmpty()) {
            return;
        }

        $purpose = __('Progress report attachment');
        $notes = $data['attachment_notes'] ?? null;

        foreach ($files as $file) {
            $this->attachmentService->storeFor($report, $file, $actorId, [
                'site_id' => (int) $report->site_id,
                'media_folder_id' => (int) $data['attachment_folder_id'],
                'media_category_id' => (int) $data['attachment_category_id'],
                'purpose' => $purpose,
                'metadata' => ['notes' => $notes],
            ]);
        }
    }

    private function recordHistory(
        ProgressReport $report,
        ?ProgressReportStatus $fromStatus,
        ProgressReportStatus $toStatus,
        string $action,
        ?string $remarks,
        int $actorId,
        array $metadata = []
    ): void {
        ProgressReportStatusHistory::query()->create([
            'progress_report_id' => $report->id,
            'from_status' => $fromStatus?->value,
            'to_status' => $toStatus->value,
            'action' => $action,
            'remarks' => $remarks,
            'metadata' => $metadata ?: null,
            'acted_by' => $actorId,
            'acted_at' => now(),
        ]);
    }

    private function ensureTransition(ProgressReport $report, array $allowedFrom, ProgressReportStatus $to): void
    {
        if (! in_array($report->status, $allowedFrom, true)) {
            throw InvalidWorkflowTransitionException::fromState(
                'progress_report',
                $report->status->value,
                $to->value
            );
        }
    }

    private function nextReportNumber(ProgressReportPeriodType $periodType, int $siteId, string $reportDate): string
    {
        $prefix = match ($periodType) {
            ProgressReportPeriodType::Daily => 'DPR',
            ProgressReportPeriodType::Weekly => 'WPR',
            ProgressReportPeriodType::Monthly => 'MPR',
        };

        return $this->documentNumberService->next(
            type: 'progress_report_'.$periodType->value,
            scope: (string) $siteId,
            date: Carbon::parse($reportDate),
            prefix: $prefix
        );
    }

    private function reserveUniqueReportNumber(ProgressReportPeriodType $periodType, int $siteId, string $reportDate): string
    {
        $attempts = 0;

        do {
            $attempts++;
            $reportNumber = $this->nextReportNumber($periodType, $siteId, $reportDate);
        } while (
            ProgressReport::query()->where('report_number', $reportNumber)->exists()
            && $attempts < 20
        );

        if (ProgressReport::query()->where('report_number', $reportNumber)->exists()) {
            throw ValidationException::withMessages([
                'report_date' => __('Unable to reserve a unique progress report number. Please try again.'),
            ]);
        }

        return $reportNumber;
    }

    private function buildActiveRevisionKey(
        int $siteId,
        ProgressReportPeriodType $periodType,
        string|\DateTimeInterface $reportDate,
        string|\DateTimeInterface|null $periodStart = null,
        string|\DateTimeInterface|null $periodEnd = null
    ): string
    {
        $date = is_string($reportDate) ? Carbon::parse($reportDate)->format('Y-m-d') : $reportDate->format('Y-m-d');

        if ($periodType === ProgressReportPeriodType::Daily) {
            return sprintf('%s:%s:%s', $siteId, $periodType->value, $date);
        }

        $start = $periodStart ? (is_string($periodStart) ? Carbon::parse($periodStart)->format('Y-m-d') : $periodStart->format('Y-m-d')) : $date;
        $end = $periodEnd ? (is_string($periodEnd) ? Carbon::parse($periodEnd)->format('Y-m-d') : $periodEnd->format('Y-m-d')) : $date;

        return sprintf('%s:%s:%s:%s', $siteId, $periodType->value, $start, $end);
    }

    private function replicateReportPayload(ProgressReport $source): array
    {
        return [
            'site_id' => $source->site_id,
            'period_type' => $source->period_type->value,
            'report_date' => $source->report_date?->toDateString(),
            'period_start' => $source->period_start?->toDateString(),
            'period_end' => $source->period_end?->toDateString(),
            'supervisor_user_id' => $source->supervisor_user_id,
            'supervisor_employee_id' => $source->supervisor_employee_id,
            'work_completed' => $source->work_completed,
            'work_in_progress' => $source->work_in_progress,
            'workforce_count' => $source->workforce_count,
            'remarks' => $source->remarks,
            'issues' => $source->issues,
            'summary' => $source->summary,
            'progress_percentage' => $source->progress_percentage,
            'key_achievements' => $source->key_achievements,
            'outstanding_issues' => $source->outstanding_issues,
            'next_week_plan' => $source->next_week_plan,
            'completion_analysis' => $source->completion_analysis,
            'resource_utilization' => $source->resource_utilization,
            'milestones' => $source->milestones,
            'delays' => $source->delays,
            'risks' => $source->risks,
        ];
    }

    /**
     * Generate a report draft from the currently available site-side records.
     * Until later ERP phases exist, this snapshot is derived from site metadata,
     * assignments, access, stores, attachments, and recent site history.
     */
    private function buildGeneratedPayload(
        int $siteId,
        ProgressReportPeriodType $periodType,
        string $reportDate,
        Carbon $periodStart,
        Carbon $periodEnd,
        ?ProgressReport $sourceReport = null
    ): array {
        $site = Site::query()
            ->with([
                'project',
                'assignedSiteManager',
                'stores.manager',
                'attachments' => fn ($query) => $query->latest('uploaded_at'),
                'siteAccesses.user.roles',
                'managerAssignments.manager',
                'statusHistories.changedBy',
                'employeeAssignments.employee.designation',
            ])
            ->findOrFail($siteId);

        $activeAssignments = $site->employeeAssignments
            ->filter(fn (EmployeeSiteAssignment $assignment) => $this->isAssignmentActiveWithin($assignment, $periodStart, $periodEnd))
            ->values();

        $activeAccesses = $site->siteAccesses
            ->filter(fn (UserSiteAccess $access) => $this->isAccessActiveWithin($access, $periodStart, $periodEnd))
            ->values();

        $recentStatuses = $site->statusHistories
            ->filter(fn (SiteStatusHistory $history) => $history->created_at?->betweenIncluded($periodStart, $periodEnd->copy()->endOfDay()))
            ->values();

        $recentManagerChanges = $site->managerAssignments
            ->filter(fn (SiteManagerAssignment $assignment) => $assignment->created_at?->betweenIncluded($periodStart, $periodEnd->copy()->endOfDay()))
            ->values();

        $periodAttachments = $site->attachments
            ->filter(fn (Attachment $attachment) => $attachment->uploaded_at?->betweenIncluded($periodStart, $periodEnd->copy()->endOfDay()))
            ->values();

        $workforceCount = $activeAssignments->count();
        $progressPercentage = $this->calculateProgressPercentage($site, $periodEnd, $sourceReport);
        $statusLabel = $site->status?->value ? Str::headline($site->status->value) : __('Unknown');
        $managerName = $site->assignedSiteManager?->name ?? __('No manager assigned');
        $attachmentSummary = $periodAttachments->isNotEmpty()
            ? __(':count private attachment(s) logged in the selected period.', ['count' => $periodAttachments->count()])
            : __('No site attachments were logged in the selected period.');

        $assignmentSummary = $activeAssignments->isNotEmpty()
            ? $activeAssignments
                ->groupBy(fn (EmployeeSiteAssignment $assignment) => $assignment->designation?->name ?? __('Unassigned designation'))
                ->map(fn (Collection $group, string $designation) => $designation.': '.$group->count())
                ->values()
                ->implode(', ')
            : __('No active employee site assignments were found for this period.');

        $latestStatusLine = $recentStatuses->isNotEmpty()
            ? $recentStatuses
                ->map(fn (SiteStatusHistory $history) => __('Status moved to :status by :actor', [
                    'status' => Str::headline($history->to_status?->value ?? ''),
                    'actor' => $history->changedBy?->name ?? __('System'),
                ]))
                ->implode('; ')
            : __('No site status changes were recorded during this period.');

        $managerChangeLine = $recentManagerChanges->isNotEmpty()
            ? $recentManagerChanges
                ->map(fn (SiteManagerAssignment $assignment) => __('Manager assignment: :manager', [
                    'manager' => $assignment->manager?->name ?? __('Unknown'),
                ]))
                ->implode('; ')
            : __('No manager assignment changes were recorded during this period.');

        $openIssues = collect();

        if (! $site->assigned_site_manager_user_id) {
            $openIssues->push([
                'title' => 'Supervisor assignment missing',
                'location_or_area' => $site->site_name,
                'impact_summary' => 'The site currently has no assigned site manager to own daily reporting.',
                'resolution_plan' => 'Assign a site manager before final approval of the report.',
                'is_resolved' => false,
            ]);
        }

        if ($workforceCount === 0) {
            $openIssues->push([
                'title' => 'No active workforce assignments',
                'location_or_area' => $site->site_name,
                'impact_summary' => 'No employee assignment records overlap the selected reporting period.',
                'resolution_plan' => 'Review HR assignments or confirm if subcontractor labor is being tracked elsewhere.',
                'is_resolved' => false,
            ]);
        }

        if ($periodAttachments->isEmpty()) {
            $openIssues->push([
                'title' => 'No progress attachments recorded',
                'location_or_area' => 'Document trail',
                'impact_summary' => 'There are no site attachments within the selected reporting period.',
                'resolution_plan' => 'Upload progress photos, signed sheets, or supporting documents before approval if required.',
                'is_resolved' => false,
            ]);
        }

        $activeStores = $site->stores->filter(fn ($store) => $store->status?->value === 'active')->values();

        $workItems = collect([
            [
                'activity_name' => 'Site lifecycle progress snapshot',
                'location_or_area' => $site->site_name,
                'planned_quantity' => '100.000',
                'completed_quantity' => number_format($progressPercentage, 3, '.', ''),
                'unit' => 'percent',
                'completion_percentage' => number_format($progressPercentage, 2, '.', ''),
                'remarks' => __('Generated from site schedule dates and current site status.'),
            ],
        ]);

        foreach ($activeStores as $index => $store) {
            $workItems->push([
                'activity_name' => 'Operational store readiness',
                'location_or_area' => $store->store_name,
                'planned_quantity' => '1.000',
                'completed_quantity' => '1.000',
                'unit' => 'store',
                'completion_percentage' => '100.00',
                'remarks' => __('Store code :code with manager :manager.', [
                    'code' => $store->store_code,
                    'manager' => $store->manager?->name ?? __('Unassigned'),
                ]),
            ]);
        }

        if ($activeAssignments->isNotEmpty()) {
            $workItems->push([
                'activity_name' => 'Active workforce deployment',
                'location_or_area' => $site->site_name,
                'planned_quantity' => number_format((float) max($workforceCount, 1), 3, '.', ''),
                'completed_quantity' => number_format((float) $workforceCount, 3, '.', ''),
                'unit' => 'people',
                'completion_percentage' => '100.00',
                'remarks' => $assignmentSummary,
            ]);
        }

        $periodHeading = match ($periodType) {
            ProgressReportPeriodType::Daily => __('Daily site snapshot'),
            ProgressReportPeriodType::Weekly => __('Weekly site snapshot'),
            ProgressReportPeriodType::Monthly => __('Monthly site snapshot'),
        };

        return [
            'site_id' => $site->id,
            'period_type' => $periodType->value,
            'report_date' => $reportDate,
            'period_start' => $periodStart->toDateString(),
            'period_end' => $periodEnd->toDateString(),
            'supervisor_user_id' => $site->assigned_site_manager_user_id,
            'supervisor_employee_id' => null,
            'work_completed' => implode("\n", [
                $periodHeading.': '.$site->site_name,
                __('Current site status: :status.', ['status' => $statusLabel]),
                __('Assigned manager: :manager.', ['manager' => $managerName]),
                __('Active stores: :count.', ['count' => $activeStores->count()]),
                __('Active workforce assignments: :count.', ['count' => $workforceCount]),
            ]),
            'work_in_progress' => implode("\n", [
                __('Resource deployment summary: :summary', ['summary' => $assignmentSummary]),
                __('Accessible project users in period: :count.', ['count' => $activeAccesses->count()]),
                $managerChangeLine,
            ]),
            'workforce_count' => $workforceCount,
            'remarks' => implode("\n", [
                $attachmentSummary,
                $latestStatusLine,
            ]),
            'issues' => $openIssues->pluck('title')->implode('; ') ?: __('No structured issues were derived from the available records.'),
            'summary' => __('Generated from current site records for :site covering :from to :to.', [
                'site' => $site->site_name,
                'from' => $periodStart->format('d M Y'),
                'to' => $periodEnd->format('d M Y'),
            ]),
            'progress_percentage' => number_format($progressPercentage, 2, '.', ''),
            'key_achievements' => implode("\n", [
                __('Site remains in :status status.', ['status' => $statusLabel]),
                __('Operational stores in service: :count.', ['count' => $activeStores->count()]),
                __('Private support documents captured this period: :count.', ['count' => $periodAttachments->count()]),
            ]),
            'outstanding_issues' => $openIssues->pluck('impact_summary')->implode("\n") ?: __('No outstanding issues were derived from current records.'),
            'next_week_plan' => __('Review newly generated draft, validate field progress, and enrich with module data as later ERP phases go live.'),
            'completion_analysis' => __('Schedule-based completion estimate is :percentage% using site dates and current status.', [
                'percentage' => number_format($progressPercentage, 2),
            ]),
            'resource_utilization' => __('Workforce assignments: :workforce | Site access users: :users | Active stores: :stores', [
                'workforce' => $workforceCount,
                'users' => $activeAccesses->count(),
                'stores' => $activeStores->count(),
            ]),
            'milestones' => $latestStatusLine,
            'delays' => $periodAttachments->isEmpty()
                ? __('Documentation delay detected because no attachments were uploaded during the selected period.')
                : __('No record-derived delay flags detected from available data.'),
            'risks' => $openIssues->pluck('title')->implode("\n") ?: __('No system-detectable risks found from current site records.'),
            'work_items' => $workItems->values()->all(),
            'issue_items' => $openIssues->values()->all(),
        ];
    }

    private function calculateProgressPercentage(Site $site, Carbon $periodEnd, ?ProgressReport $sourceReport = null): float
    {
        if ($site->status?->value === 'completed' || $site->actual_end_date?->lte($periodEnd)) {
            return 100.0;
        }

        if ($site->status?->value === 'cancelled') {
            return 0.0;
        }

        if ($sourceReport?->progress_percentage !== null) {
            return (float) $sourceReport->progress_percentage;
        }

        if ($site->start_date && $site->expected_end_date && $site->expected_end_date->gt($site->start_date)) {
            $totalDays = max(1, $site->start_date->diffInDays($site->expected_end_date));
            $effectiveEnd = $periodEnd->lessThan(now()) ? $periodEnd : now();
            $elapsedDays = min($totalDays, max(0, $site->start_date->diffInDays($effectiveEnd, false)));
            $scheduleProgress = ($elapsedDays / $totalDays) * 100;

            return round(match ($site->status?->value) {
                'planning' => min(15, $scheduleProgress),
                'on_hold' => min($scheduleProgress, 60),
                default => $scheduleProgress,
            }, 2);
        }

        return match ($site->status?->value) {
            'planning' => 10.0,
            'active' => 35.0,
            'on_hold' => 25.0,
            'completed' => 100.0,
            default => 0.0,
        };
    }

    private function resolvePeriodDates(ProgressReportPeriodType $periodType, string $reportDate): array
    {
        $date = Carbon::parse($reportDate);

        return match ($periodType) {
            ProgressReportPeriodType::Daily => [$date->copy()->startOfDay(), $date->copy()->endOfDay()],
            ProgressReportPeriodType::Weekly => [$date->copy()->startOfWeek(), $date->copy()->endOfWeek()],
            ProgressReportPeriodType::Monthly => [$date->copy()->startOfMonth(), $date->copy()->endOfMonth()],
        };
    }

    private function resolvePeriodDatesFromPayload(ProgressReportPeriodType $periodType, array $data): array
    {
        if ($periodType === ProgressReportPeriodType::Daily) {
            $date = Carbon::parse($data['report_date']);

            return [$date->copy()->startOfDay(), $date->copy()->endOfDay()];
        }

        if (filled($data['period_start'] ?? null) && filled($data['period_end'] ?? null)) {
            return [
                Carbon::parse($data['period_start'])->startOfDay(),
                Carbon::parse($data['period_end'])->endOfDay(),
            ];
        }

        return $this->resolvePeriodDates($periodType, $data['report_date']);
    }

    private function isAssignmentActiveWithin(EmployeeSiteAssignment $assignment, Carbon $periodStart, Carbon $periodEnd): bool
    {
        return $assignment->assigned_from?->lte($periodEnd)
            && ($assignment->assigned_to === null || $assignment->assigned_to->gte($periodStart));
    }

    private function isAccessActiveWithin(UserSiteAccess $access, Carbon $periodStart, Carbon $periodEnd): bool
    {
        return ($access->starts_at === null || $access->starts_at->lte($periodEnd))
            && ($access->ends_at === null || $access->ends_at->gte($periodStart));
    }
}
