@extends('admin.layouts.master')

@section('title', __('Progress Report Details'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Progress Reports'), 'url' => route('admin.progress-reports.index')]]" current="{{ __('Progress Report Details') }}" />
@endpush

@section('content')
    @php
        $progressValue = min(100, max(0, (float) ($report->progress_percentage ?? 0)));
        $workItemsCount = $report->workItems->count();
        $issueItemsCount = $report->issueItems->count();
        $resolvedIssuesCount = $report->issueItems->where('is_resolved', true)->count();
        $attachmentCount = $report->attachments->count();
        $workflowCount = $report->statusHistories->count();
        $reportSections = [
            ['label' => __('Work Completed'), 'value' => $report->work_completed],
            ['label' => __('Work In Progress'), 'value' => $report->work_in_progress],
            ['label' => __('Summary'), 'value' => $report->summary],
            ['label' => __('Remarks'), 'value' => $report->remarks],
            ['label' => __('Issue Summary'), 'value' => $report->issues],
            ['label' => __('Key Achievements'), 'value' => $report->key_achievements],
            ['label' => __('Outstanding Issues'), 'value' => $report->outstanding_issues],
            ['label' => __('Next Week Plan'), 'value' => $report->next_week_plan],
            ['label' => __('Completion Analysis'), 'value' => $report->completion_analysis],
            ['label' => __('Resource Utilization'), 'value' => $report->resource_utilization],
            ['label' => __('Milestones'), 'value' => $report->milestones],
            ['label' => __('Delays'), 'value' => $report->delays],
            ['label' => __('Risks'), 'value' => $report->risks],
        ];
    @endphp

    <div class="page__body space-y-6 bg-[#F4F7FB] p-4 md:p-6">
        <div class="overflow-hidden rounded-[28px] border border-[#D8E2EC] bg-white shadow-[0_20px_50px_rgba(15,27,45,0.08)]">
            <div class="bg-[radial-gradient(circle_at_top_left,_rgba(255,106,0,0.20),_transparent_34%),linear-gradient(135deg,#0F1B2D_0%,#18314F_45%,#21466F_100%)] px-6 py-7 md:px-8">
                <div class="flex flex-wrap items-start justify-between gap-5">
                    <div class="max-w-3xl">
                        <div class="mb-4 flex flex-wrap items-center gap-2">
                            <span class="inline-flex rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.16em] text-white/85">
                                {{ $periodTypes[$report->period_type->value] ?? $report->period_type->value }}
                            </span>
                            <span class="inline-flex rounded-full border border-[#FFD8BF] bg-[#FFF1E8] px-3 py-1 text-xs font-semibold text-[#B45309]">
                                {{ __('Revision #:number', ['number' => $report->revision_number]) }}
                            </span>
                            <span class="inline-flex rounded-full border border-white/10 bg-white/10 px-3 py-1 text-xs font-semibold text-white">
                                {{ $statuses[$report->status->value] ?? $report->status->value }}
                            </span>
                        </div>

                        <h1 class="text-[26px] font-bold tracking-[-0.03em] text-white md:text-[32px]">{{ $report->report_number }}</h1>
                        <p class="mt-3 max-w-2xl text-sm leading-6 text-[#D6E3F0] md:text-base">
                            {{ __('A structured site progress snapshot for quick review, decision-making, and workflow follow-up.') }}
                        </p>

                        <div class="mt-6 grid grid-cols-1 gap-3 text-sm text-white/90 md:grid-cols-3">
                            <div class="rounded-2xl border border-white/10 bg-white/8 px-4 py-3 backdrop-blur-sm">
                                <p class="text-[11px] uppercase tracking-[0.16em] text-white/60">{{ __('Site') }}</p>
                                <p class="mt-2 font-semibold text-white">{{ $report->site?->site_name ?? '—' }}</p>
                                <p class="mt-1 text-xs text-white/70">{{ $report->site?->project?->project_name ?? 'No project linked' }}</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/8 px-4 py-3 backdrop-blur-sm">
                                <p class="text-[11px] uppercase tracking-[0.16em] text-white/60">{{ __('Reporting Window') }}</p>
                                <p class="mt-2 font-semibold text-white">{{ $report->report_date?->format('d M Y') ?? '—' }}</p>
                                <p class="mt-1 text-xs text-white/70">
                                    {{ ($report->period_start?->format('d M Y') ?? '—') . ' - ' . ($report->period_end?->format('d M Y') ?? '—') }}
                                </p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/8 px-4 py-3 backdrop-blur-sm">
                                <p class="text-[11px] uppercase tracking-[0.16em] text-white/60">{{ __('Prepared By') }}</p>
                                <p class="mt-2 font-semibold text-white">{{ $report->preparedBy?->name ?? '—' }}</p>
                                <p class="mt-1 text-xs text-white/70">{{ $report->created_at?->format('d M Y, h:i A') ?? '—' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-full max-w-sm rounded-[24px] border border-white/10 bg-white/10 p-5 backdrop-blur-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-white/60">{{ __('Reported Progress') }}</p>
                                <p class="mt-3 text-4xl font-bold leading-none text-white">{{ number_format($progressValue, 2) }}%</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/10 px-3 py-2 text-right">
                                <p class="text-[11px] uppercase tracking-[0.16em] text-white/60">{{ __('Workforce') }}</p>
                                <p class="mt-1 text-lg font-semibold text-white">{{ $report->workforce_count ?? '—' }}</p>
                            </div>
                        </div>

                        <div class="mt-5">
                            <div class="mb-2 flex items-center justify-between text-xs font-medium text-white/70">
                                <span>{{ __('Completion Level') }}</span>
                                <span>{{ number_format($progressValue, 2) }}%</span>
                            </div>
                            <div class="h-3 overflow-hidden rounded-full bg-white/15">
                                <div class="h-full rounded-full bg-gradient-to-r from-[#FFB36C] via-[#FF8A1F] to-[#FF6A00]" style="width: {{ $progressValue }}%"></div>
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-3 text-sm">
                            <div class="rounded-2xl bg-white/8 px-4 py-3">
                                <p class="text-[11px] uppercase tracking-[0.16em] text-white/60">{{ __('Activities') }}</p>
                                <p class="mt-2 text-xl font-semibold text-white">{{ $workItemsCount }}</p>
                            </div>
                            <div class="rounded-2xl bg-white/8 px-4 py-3">
                                <p class="text-[11px] uppercase tracking-[0.16em] text-white/60">{{ __('Issues') }}</p>
                                <p class="mt-2 text-xl font-semibold text-white">{{ $issueItemsCount }}</p>
                            </div>
                            <div class="rounded-2xl bg-white/8 px-4 py-3">
                                <p class="text-[11px] uppercase tracking-[0.16em] text-white/60">{{ __('Attachments') }}</p>
                                <p class="mt-2 text-xl font-semibold text-white">{{ $attachmentCount }}</p>
                            </div>
                            <div class="rounded-2xl bg-white/8 px-4 py-3">
                                <p class="text-[11px] uppercase tracking-[0.16em] text-white/60">{{ __('Workflow Logs') }}</p>
                                <p class="mt-2 text-xl font-semibold text-white">{{ $workflowCount }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-[#E8EEF5] bg-white px-6 py-5 md:px-8">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex flex-wrap gap-3">
                        @if ($actionPermissions['edit'] && auth()->user()->can('admin.progress-reports.update'))
                            <a href="{{ route('admin.progress-reports.edit', $report) }}" class="inline-flex items-center rounded-full border border-[#D5DEE8] bg-white px-4 py-2.5 text-sm font-semibold text-[#243B53] transition hover:border-[#FF6A00] hover:text-[#FF6A00]">
                                {{ $report->status->value === 'returned' ? __('Edit Returned Report') : __('Edit Draft') }}
                            </a>
                        @endif

                        @if ($actionPermissions['delete'] && auth()->user()->can('admin.progress-reports.destroy'))
                            <form method="POST" action="{{ route('admin.progress-reports.destroy', $report) }}" onsubmit="return confirm('{{ __('Delete this draft report?') }}')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center rounded-full border border-[#F3C5C5] bg-[#FFF5F5] px-4 py-2.5 text-sm font-semibold text-[#B42318] transition hover:border-[#DC2626]">
                                    {{ __('Delete') }}
                                </button>
                            </form>
                        @endif

                        @if ($actionPermissions['revise'] && auth()->user()->can('admin.progress-reports.revise'))
                            <form method="POST" action="{{ route('admin.progress-reports.revise', $report) }}">
                                @csrf
                                <input type="hidden" name="site_id" value="{{ $report->site_id }}">
                                <input type="hidden" name="period_type" value="{{ $report->period_type->value }}">
                                <input type="hidden" name="report_date" value="{{ $report->report_date?->format('Y-m-d') }}">
                                <input type="hidden" name="period_start" value="{{ $report->period_start?->format('Y-m-d') }}">
                                <input type="hidden" name="period_end" value="{{ $report->period_end?->format('Y-m-d') }}">
                                <button type="submit" class="inline-flex items-center rounded-full border border-[#FFD8BF] bg-[#FFF4EC] px-4 py-2.5 text-sm font-semibold text-[#C05621] transition hover:border-[#FF6A00] hover:text-[#FF6A00]">
                                    {{ __('Create Revision') }}
                                </button>
                            </form>
                        @endif
                    </div>

                    <div class="flex flex-wrap gap-3">
                        @if ($actionPermissions['print'])
                            <a href="{{ route('admin.progress-reports.show', [$report, 'format' => 'print']) }}" target="_blank" class="inline-flex items-center rounded-full border border-[#D5DEE8] px-4 py-2.5 text-sm font-semibold text-[#243B53] transition hover:border-[#FF6A00] hover:text-[#FF6A00]">
                                {{ __('Print') }}
                            </a>
                        @endif

                        @if ($actionPermissions['download_pdf'])
                            <a href="{{ route('admin.progress-reports.show', [$report, 'format' => 'pdf']) }}" class="inline-flex items-center rounded-full border border-[#D5DEE8] px-4 py-2.5 text-sm font-semibold text-[#243B53] transition hover:border-[#FF6A00] hover:text-[#FF6A00]">
                                {{ __('Download PDF') }}
                            </a>
                        @endif

                        @if ($actionPermissions['view_history'])
                            <a href="#workflow-history" class="inline-flex items-center rounded-full border border-[#D5DEE8] px-4 py-2.5 text-sm font-semibold text-[#243B53] transition hover:border-[#FF6A00] hover:text-[#FF6A00]">
                                {{ __('View History') }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12 lg:col-span-8 space-y-6">
                <div class="grid grid-cols-12 gap-4">
                    <div class="col-span-12 sm:col-span-6 xl:col-span-3 rounded-[24px] border border-[#E2E8F0] bg-white p-5 shadow-sm">
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#8D9BAD]">{{ __('Prepared By') }}</p>
                        <p class="mt-3 text-base font-semibold text-[#0F1B2D]">{{ $report->preparedBy?->name ?? '—' }}</p>
                        <p class="mt-1 text-sm text-[#8D9BAD]">{{ $report->created_at?->format('d M Y, h:i A') ?? '—' }}</p>
                    </div>
                    <div class="col-span-12 sm:col-span-6 xl:col-span-3 rounded-[24px] border border-[#E2E8F0] bg-white p-5 shadow-sm">
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#8D9BAD]">{{ __('Supervisor') }}</p>
                        <p class="mt-3 text-base font-semibold text-[#0F1B2D]">{{ $report->supervisorUser?->name ?? $report->supervisorEmployee?->name ?? '—' }}</p>
                        <p class="mt-1 text-sm text-[#8D9BAD]">{{ __('Field oversight contact') }}</p>
                    </div>
                    <div class="col-span-12 sm:col-span-6 xl:col-span-3 rounded-[24px] border border-[#E2E8F0] bg-white p-5 shadow-sm">
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#8D9BAD]">{{ __('Active Revision') }}</p>
                        <p class="mt-3 text-base font-semibold text-[#0F1B2D]">{{ $report->active_revision_key ? __('Yes') : __('No') }}</p>
                        <p class="mt-1 text-sm text-[#8D9BAD]">{{ __('Latest approved version marker') }}</p>
                    </div>
                    <div class="col-span-12 sm:col-span-6 xl:col-span-3 rounded-[24px] border border-[#E2E8F0] bg-white p-5 shadow-sm">
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#8D9BAD]">{{ __('Resolved Issues') }}</p>
                        <p class="mt-3 text-base font-semibold text-[#0F1B2D]">{{ $resolvedIssuesCount }}/{{ $issueItemsCount }}</p>
                        <p class="mt-1 text-sm text-[#8D9BAD]">{{ __('Issues closed in this report') }}</p>
                    </div>
                </div>

                <div class="rounded-[28px] border border-[#E2E8F0] bg-white p-6 shadow-sm md:p-7">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <h3 class="text-xl font-bold tracking-[-0.02em] text-[#0F1B2D]">{{ __('Report Narrative') }}</h3>
                            <p class="mt-2 text-sm text-[#8D9BAD]">{{ __('All major progress notes are grouped here so the page is easier to read from top to bottom.') }}</p>
                        </div>
                        <div class="rounded-full border border-[#DCE6F1] bg-[#F8FBFF] px-4 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-[#537188]">
                            {{ __('Readable Summary Blocks') }}
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-12 gap-4">
                        @foreach ($reportSections as $section)
                            <div class="col-span-12 md:col-span-6 rounded-[22px] border border-[#E8EEF5] bg-[#FBFCFE] p-5">
                                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#8D9BAD]">{{ $section['label'] }}</p>
                                <div class="mt-3 text-sm leading-7 text-[#223548] whitespace-pre-line">
                                    {{ filled($section['value']) ? $section['value'] : '—' }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-12 gap-6">
                    <div class="col-span-12 xl:col-span-6 rounded-[28px] border border-[#E2E8F0] bg-white p-6 shadow-sm">
                        <div class="mb-5 flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-xl font-bold tracking-[-0.02em] text-[#0F1B2D]">{{ __('Detailed Activities') }}</h3>
                                <p class="mt-2 text-sm text-[#8D9BAD]">{{ __('Activity-wise reported quantities and completion levels.') }}</p>
                            </div>
                            <div class="rounded-full bg-[#FFF4EC] px-3 py-1.5 text-xs font-semibold text-[#C05621]">
                                {{ __(':count items', ['count' => $workItemsCount]) }}
                            </div>
                        </div>

                        <div class="space-y-4">
                            @forelse ($report->workItems as $item)
                                <div class="rounded-[22px] border border-[#E8EEF5] bg-[#FBFCFE] p-5">
                                    <div class="flex items-start justify-between gap-4">
                                        <div>
                                            <p class="text-base font-semibold text-[#0F1B2D]">{{ $item->activity_name ?: __('Unnamed activity') }}</p>
                                            <p class="mt-1 text-sm text-[#8D9BAD]">{{ $item->location_or_area ?: __('No area noted') }}</p>
                                        </div>
                                        <div class="rounded-2xl bg-[#FFF4EC] px-3 py-2 text-right">
                                            <p class="text-[11px] uppercase tracking-[0.14em] text-[#C05621]">{{ __('Progress') }}</p>
                                            <p class="mt-1 text-base font-bold text-[#FF6A00]">{{ number_format((float) ($item->completion_percentage ?? 0), 2) }}%</p>
                                        </div>
                                    </div>

                                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
                                        <div class="rounded-2xl bg-white px-4 py-3">
                                            <p class="text-xs uppercase tracking-[0.14em] text-[#8D9BAD]">{{ __('Planned') }}</p>
                                            <p class="mt-2 font-semibold text-[#0F1B2D]">{{ $item->planned_quantity ?? '—' }}</p>
                                        </div>
                                        <div class="rounded-2xl bg-white px-4 py-3">
                                            <p class="text-xs uppercase tracking-[0.14em] text-[#8D9BAD]">{{ __('Completed') }}</p>
                                            <p class="mt-2 font-semibold text-[#0F1B2D]">{{ $item->completed_quantity ?? '—' }}</p>
                                        </div>
                                        <div class="rounded-2xl bg-white px-4 py-3">
                                            <p class="text-xs uppercase tracking-[0.14em] text-[#8D9BAD]">{{ __('Unit') }}</p>
                                            <p class="mt-2 font-semibold text-[#0F1B2D]">{{ $item->unit ?: '—' }}</p>
                                        </div>
                                    </div>

                                    @if ($item->remarks)
                                        <div class="mt-4 rounded-2xl border border-dashed border-[#D8E2EC] bg-white px-4 py-3 text-sm leading-6 text-[#4A5D73]">
                                            {{ $item->remarks }}
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <div class="rounded-[22px] border border-dashed border-[#D8E2EC] bg-[#FBFCFE] px-6 py-10 text-center text-[#8D9BAD]">
                                    {{ __('No work items added yet.') }}
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="col-span-12 xl:col-span-6 rounded-[28px] border border-[#E2E8F0] bg-white p-6 shadow-sm">
                        <div class="mb-5 flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-xl font-bold tracking-[-0.02em] text-[#0F1B2D]">{{ __('Issue Register') }}</h3>
                                <p class="mt-2 text-sm text-[#8D9BAD]">{{ __('Open and resolved issues with impact and action notes.') }}</p>
                            </div>
                            <div class="rounded-full bg-[#F4F7FB] px-3 py-1.5 text-xs font-semibold text-[#537188]">
                                {{ __(':resolved resolved', ['resolved' => $resolvedIssuesCount]) }}
                            </div>
                        </div>

                        <div class="space-y-4">
                            @forelse ($report->issueItems as $item)
                                <div class="rounded-[22px] border border-[#E8EEF5] bg-[#FBFCFE] p-5">
                                    <div class="flex items-start justify-between gap-4">
                                        <div>
                                            <p class="text-base font-semibold text-[#0F1B2D]">{{ $item->title ?: __('Untitled issue') }}</p>
                                            <p class="mt-1 text-sm text-[#8D9BAD]">{{ $item->location_or_area ?: __('No area noted') }}</p>
                                        </div>
                                        <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-semibold {{ $item->is_resolved ? 'bg-[#ECFDF3] text-[#027A48]' : 'bg-[#FEF3F2] text-[#B42318]' }}">
                                            {{ $item->is_resolved ? __('Resolved') : __('Open') }}
                                        </span>
                                    </div>

                                    <div class="mt-4 space-y-3">
                                        <div class="rounded-2xl bg-white px-4 py-3">
                                            <p class="text-xs uppercase tracking-[0.14em] text-[#8D9BAD]">{{ __('Impact Summary') }}</p>
                                            <p class="mt-2 text-sm leading-6 text-[#223548] whitespace-pre-line">{{ $item->impact_summary ?: '—' }}</p>
                                        </div>
                                        <div class="rounded-2xl bg-white px-4 py-3">
                                            <p class="text-xs uppercase tracking-[0.14em] text-[#8D9BAD]">{{ __('Resolution Plan') }}</p>
                                            <p class="mt-2 text-sm leading-6 text-[#223548] whitespace-pre-line">{{ $item->resolution_plan ?: '—' }}</p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="rounded-[22px] border border-dashed border-[#D8E2EC] bg-[#FBFCFE] px-6 py-10 text-center text-[#8D9BAD]">
                                    {{ __('No issue items added yet.') }}
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                @include('admin.attachments.panel', [
                    'attachable' => $report,
                    'siteId' => $report->site_id,
                    'uploadRoute' => route('admin.progress-reports.attachments.store', $report),
                    'destroyRouteFactory' => $actionPermissions['edit'] ? fn ($attachment) => route('admin.progress-reports.attachments.destroy', [$report, $attachment]) : null,
                    'uploadPermission' => 'admin.progress-reports.attachments.store',
                    'destroyPermission' => 'admin.progress-reports.attachments.destroy',
                    'multiple' => true,
                    'folderRequired' => true,
                ])
            </div>

            <div class="col-span-12 lg:col-span-4 space-y-6">
                <div class="rounded-[28px] border border-[#E2E8F0] bg-white p-6 shadow-sm" id="approval-panel">
                    <h3 class="text-xl font-bold tracking-[-0.02em] text-[#0F1B2D]">{{ __('Workflow Actions') }}</h3>
                    <p class="mt-2 text-sm text-[#8D9BAD]">{{ __('Review the approval state and move the report forward from one organized panel.') }}</p>

                    <div class="mt-5 space-y-3">
                        @if (session('errors')?->has('approval'))
                            <div class="rounded-2xl border border-[#FECACA] bg-[#FEF2F2] px-4 py-3 text-sm text-[#B42318]">
                                {{ session('errors')->first('approval') }}
                            </div>
                        @endif

                        @if (($linkedApprovalRequest ?? null) !== null)
                            <div class="rounded-[22px] border border-[#E2E8F0] bg-[#F8FBFF] px-4 py-4">
                                <p class="text-sm font-semibold text-[#0F1B2D]">{{ __('Linked Approval Request') }}</p>
                                <p class="mt-2 text-sm text-[#5B7083]">
                                    {{ $linkedApprovalRequest->request_number }} · {{ str_replace('_', ' ', $linkedApprovalRequest->status->value) }}
                                </p>
                                @can('admin.approvals.requests.show')
                                    <a href="{{ route('admin.approvals.requests.show', $linkedApprovalRequest) }}" class="mt-3 inline-flex text-sm font-semibold text-[#C05621]">
                                        {{ __('Open Approval Request') }}
                                    </a>
                                @endcan
                            </div>
                        @elseif (($approvalManaged ?? false) === true)
                            <div class="rounded-[22px] border border-[#E2E8F0] bg-[#F8FBFF] px-4 py-4 text-sm leading-6 text-[#4A5D73]">
                                {{ __('Submitting this report will open a linked approval request and route approvals through the approval inbox.') }}
                            </div>
                        @endif

                        @can('admin.progress-reports.submit')
                            @if ($actionPermissions['submit'])
                                <form method="POST" action="{{ route('admin.progress-reports.submit', $report) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="w-full rounded-full bg-[#FF6A00] px-4 py-3 text-sm font-semibold text-[#0F1B2D] shadow-[0_10px_24px_rgba(255,106,0,0.22)]">
                                        {{ $report->status->value === 'returned' ? __('Resubmit Report') : __('Submit Report') }}
                                    </button>
                                </form>
                            @endif
                        @endcan

                        @can('admin.progress-reports.review')
                            @if ($actionPermissions['review'])
                                <form method="POST" action="{{ route('admin.progress-reports.review', $report) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="w-full rounded-full border border-[#FFB36C] bg-[#FFF7F0] px-4 py-3 text-sm font-semibold text-[#B45309]">
                                        {{ __('Review Report') }}
                                    </button>
                                </form>
                            @endif
                        @endcan

                        @can('admin.progress-reports.approve')
                            @if ($actionPermissions['approve'])
                                <form method="POST" action="{{ route('admin.progress-reports.approve', $report) }}" class="space-y-3 rounded-[22px] border border-[#D5F0EA] bg-[#F4FBF8] p-4">
                                    @csrf
                                    @method('PATCH')
                                    <x-form.textarea name="remarks" label="{{ __('Approval Note') }}" :value="null" rows="3" col="col-span-12" />
                                    <button type="submit" class="w-full rounded-full bg-[#0F766E] px-4 py-3 text-sm font-semibold text-white">
                                        {{ __('Approve Report') }}
                                    </button>
                                </form>
                            @endif
                        @endcan

                        @can('admin.progress-reports.return')
                            @if ($actionPermissions['return'])
                                <form method="POST" action="{{ route('admin.progress-reports.return', $report) }}" class="space-y-3 rounded-[22px] border border-[#F4CCCC] bg-[#FFF8F8] p-4">
                                    @csrf
                                    @method('PATCH')
                                    <div id="return-panel">
                                        <x-form.textarea name="remarks" label="{{ __('Return Remarks') }}" :value="null" rows="3" col="col-span-12" req="true" />
                                    </div>
                                    <button type="submit" class="w-full rounded-full bg-[#991B1B] px-4 py-3 text-sm font-semibold text-white">
                                        {{ __('Return for Revision') }}
                                    </button>
                                </form>
                            @endif
                        @endcan
                    </div>
                </div>

                <div class="rounded-[28px] border border-[#E2E8F0] bg-white p-6 shadow-sm">
                    <h3 class="text-xl font-bold tracking-[-0.02em] text-[#0F1B2D]">{{ __('Workflow Timeline') }}</h3>
                    <p class="mt-2 text-sm text-[#8D9BAD]">{{ __('A compact event trail showing how the report moved through the process.') }}</p>

                    <div class="mt-5 space-y-4" id="workflow-history">
                        @forelse ($report->statusHistories as $history)
                            <div class="relative rounded-[22px] border border-[#E8EEF5] bg-[#FBFCFE] p-4 pl-5">
                                <div class="absolute left-0 top-5 h-10 w-1 rounded-full bg-gradient-to-b from-[#FF6A00] to-[#FFD2B0]"></div>
                                <p class="text-sm font-semibold text-[#0F1B2D]">{{ str($history->action)->replace('-', ' ')->title() }}</p>
                                <p class="mt-1 text-xs text-[#8D9BAD]">{{ $history->acted_at?->format('d M Y, h:i A') }} · {{ $history->actor?->name ?? __('System') }}</p>
                                <p class="mt-2 text-sm text-[#4A5D73]">
                                    {{ __('From: :from | To: :to', [
                                        'from' => $history->from_status?->value ? ($statuses[$history->from_status->value] ?? $history->from_status->value) : __('N/A'),
                                        'to' => $statuses[$history->to_status->value] ?? $history->to_status->value,
                                    ]) }}
                                </p>
                                @if ($history->remarks)
                                    <p class="mt-3 rounded-2xl bg-white px-4 py-3 text-sm leading-6 text-[#223548] whitespace-pre-line">{{ $history->remarks }}</p>
                                @endif
                            </div>
                        @empty
                            <div class="rounded-[22px] border border-dashed border-[#D8E2EC] bg-[#FBFCFE] px-6 py-10 text-center text-[#8D9BAD]">
                                {{ __('No workflow events recorded yet.') }}
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-[28px] border border-[#E2E8F0] bg-white p-6 shadow-sm">
                    <h3 class="text-xl font-bold tracking-[-0.02em] text-[#0F1B2D]">{{ __('Approval Overview') }}</h3>
                    <p class="mt-2 text-sm text-[#8D9BAD]">{{ __('Quick accountability view for each workflow milestone.') }}</p>

                    <div class="mt-5 space-y-3">
                        <div class="rounded-[22px] border border-[#E8EEF5] bg-[#FBFCFE] p-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#8D9BAD]">{{ __('Submitted By') }}</p>
                            <p class="mt-2 font-semibold text-[#0F1B2D]">{{ $report->submittedBy?->name ?? '—' }}</p>
                            <p class="mt-1 text-sm text-[#8D9BAD]">{{ $report->submitted_at?->format('d M Y h:i A') ?? '—' }}</p>
                        </div>
                        <div class="rounded-[22px] border border-[#E8EEF5] bg-[#FBFCFE] p-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#8D9BAD]">{{ __('Reviewed By') }}</p>
                            <p class="mt-2 font-semibold text-[#0F1B2D]">{{ $report->reviewedBy?->name ?? '—' }}</p>
                            <p class="mt-1 text-sm text-[#8D9BAD]">{{ $report->reviewed_at?->format('d M Y h:i A') ?? '—' }}</p>
                        </div>
                        <div class="rounded-[22px] border border-[#E8EEF5] bg-[#FBFCFE] p-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#8D9BAD]">{{ __('Approved By') }}</p>
                            <p class="mt-2 font-semibold text-[#0F1B2D]">{{ $report->approvedBy?->name ?? '—' }}</p>
                            <p class="mt-1 text-sm text-[#8D9BAD]">{{ $report->approved_at?->format('d M Y h:i A') ?? '—' }}</p>
                        </div>
                        <div class="rounded-[22px] border border-[#E8EEF5] bg-[#FBFCFE] p-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#8D9BAD]">{{ __('Returned By') }}</p>
                            <p class="mt-2 font-semibold text-[#0F1B2D]">{{ $report->returnedBy?->name ?? '—' }}</p>
                            <p class="mt-1 text-sm text-[#8D9BAD]">{{ $report->returned_at?->format('d M Y h:i A') ?? '—' }}</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-[28px] border border-[#E2E8F0] bg-white p-6 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-xl font-bold tracking-[-0.02em] text-[#0F1B2D]">{{ __('Revision Timeline') }}</h3>
                            <p class="mt-2 text-sm text-[#8D9BAD]">{{ __('Track the evolution of this report across revisions.') }}</p>
                        </div>
                        <div class="rounded-full bg-[#F4F7FB] px-3 py-1.5 text-xs font-semibold text-[#537188]">
                            {{ __(':count revisions', ['count' => $familyReports->count()]) }}
                        </div>
                    </div>

                    <div class="mt-5 space-y-3">
                        @forelse ($familyReports as $familyReport)
                            <div class="rounded-[22px] border border-[#E8EEF5] bg-[#FBFCFE] p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="font-semibold text-[#0F1B2D]">{{ $familyReport->report_number }}</p>
                                        <p class="mt-1 text-sm text-[#8D9BAD]">
                                            {{ __('Revision #:number', ['number' => $familyReport->revision_number]) }} · {{ $statuses[$familyReport->status->value] ?? $familyReport->status->value }}
                                        </p>
                                    </div>
                                    <a href="{{ route('admin.progress-reports.show', $familyReport) }}" class="text-sm font-semibold text-[#C05621]">
                                        {{ __('Open') }}
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-[22px] border border-dashed border-[#D8E2EC] bg-[#FBFCFE] px-6 py-10 text-center text-[#8D9BAD]">
                                {{ __('No revisions recorded yet.') }}
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
