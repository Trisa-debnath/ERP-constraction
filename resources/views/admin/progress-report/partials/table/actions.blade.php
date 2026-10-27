@php
    $user = auth()->user();
    $usesApprovalEngine = app(\App\Modules\Progress\Services\ProgressReportApprovalService::class)->usesApprovalEngine($report);

    $canView = $user?->can('admin.progress-reports.index');
    $canEdit = $user?->can('admin.progress-reports.update') && $report->canBeEditedBy($user);
    $canSubmit = $user?->can('admin.progress-reports.submit') && $report->canBeSubmittedBy($user);
    $canReview = $user?->can('admin.progress-reports.review') && $report->canBeReviewedBy($user) && ! $usesApprovalEngine;
    $canApprove = $user?->can('admin.progress-reports.approve') && $report->canBeApprovedBy($user) && ! $usesApprovalEngine;
    $canReturn = $user?->can('admin.progress-reports.return') && $report->canBeReturnedBy($user) && ! $usesApprovalEngine;
    $canDelete = $user?->can('admin.progress-reports.destroy') && $report->canBeDeletedBy($user);
    $canRevise = $user?->can('admin.progress-reports.revise') && $report->canCreateRevision($user);
    $canPrint = $report->status === \App\Enums\ProgressReportStatus::Approved;
@endphp

<div class="flex items-center justify-center gap-2 flex-wrap">
    @if ($canView)
        <a href="{{ route('admin.progress-reports.show', $report) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#DBE4EE] bg-[#F8FBFF] text-sky-600 transition hover:border-sky-200 hover:bg-sky-50" title="{{ __('View') }}">
            <i class="fas fa-eye text-xs"></i>
        </a>
        <a href="{{ route('admin.progress-reports.show', $report) }}#workflow-history" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#E2E8F0] bg-white text-[#64748B] transition hover:border-[#CBD5E1] hover:bg-[#F8FAFC]" title="{{ __('History') }}">
            <i class="fa-solid fa-clock-rotate-left text-xs"></i>
        </a>
    @endif

    @if ($canEdit)
        <a href="{{ route('admin.progress-reports.edit', $report) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#FED7AA] bg-[#FFF7ED] text-[#C2410C] transition hover:border-[#FDBA74]" title="{{ __('Edit') }}">
            <i class="fas fa-pen text-xs"></i>
        </a>
    @endif

    @if ($canSubmit)
        <form method="POST" action="{{ route('admin.progress-reports.submit', $report) }}" class="inline-flex">
            @csrf
            @method('PATCH')
            <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#99F6E4] bg-[#F0FDFA] text-[#0F766E] transition hover:border-[#5EEAD4]" title="{{ $report->status->value === 'returned' ? __('Resubmit') : __('Submit') }}">
                <i class="fa-solid fa-paper-plane text-xs"></i>
            </button>
        </form>
    @endif

    @if ($canReview)
        <form method="POST" action="{{ route('admin.progress-reports.review', $report) }}" class="inline-flex">
            @csrf
            @method('PATCH')
            <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#FCD34D] bg-[#FFFBEB] text-[#B45309] transition hover:border-[#FBBF24]" title="{{ __('Review') }}">
                <i class="fa-solid fa-clipboard-check text-xs"></i>
            </button>
        </form>
    @endif

    @if ($canApprove)
        <a href="{{ route('admin.progress-reports.show', $report) }}#approval-panel" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#BBF7D0] bg-[#F0FDF4] text-[#15803D] transition hover:border-[#86EFAC]" title="{{ __('Approve') }}">
            <i class="fa-solid fa-circle-check text-xs"></i>
        </a>
    @endif

    @if ($canReturn)
        <a href="{{ route('admin.progress-reports.show', $report) }}#return-panel" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#FECACA] bg-[#FEF2F2] text-[#B91C1C] transition hover:border-[#FCA5A5]" title="{{ __('Return') }}">
            <i class="fa-solid fa-reply text-xs"></i>
        </a>
    @endif

    @if ($canPrint)
        <a href="{{ route('admin.progress-reports.show', [$report, 'format' => 'print']) }}" target="_blank" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#D5DEE8] bg-white text-[#475467] transition hover:border-[#CBD5E1] hover:bg-[#F8FAFC]" title="{{ __('Print') }}">
            <i class="fa-solid fa-print text-xs"></i>
        </a>
        <a href="{{ route('admin.progress-reports.show', [$report, 'format' => 'pdf']) }}" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#FECACA] bg-[#FFF1F2] text-[#BE123C] transition hover:border-[#FDA4AF]" title="{{ __('Download PDF') }}">
            <i class="fa-solid fa-file-pdf text-xs"></i>
        </a>
    @endif

    @if ($canRevise)
        <form method="POST" action="{{ route('admin.progress-reports.revise', $report) }}" class="inline-flex">
            @csrf
            <input type="hidden" name="site_id" value="{{ $report->site_id }}">
            <input type="hidden" name="period_type" value="{{ $report->period_type->value }}">
            <input type="hidden" name="report_date" value="{{ $report->report_date?->format('Y-m-d') }}">
            <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#DDD6FE] bg-[#F5F3FF] text-[#7C3AED] transition hover:border-[#C4B5FD]" title="{{ __('Create Revision') }}">
                <i class="fa-solid fa-code-branch text-xs"></i>
            </button>
        </form>
    @endif

    @if ($canDelete)
        <form method="POST" action="{{ route('admin.progress-reports.destroy', $report) }}" class="inline-flex" onsubmit="return confirm('{{ __('Delete this draft report?') }}')">
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#FECACA] bg-[#FEF2F2] text-[#DC2626] transition hover:border-[#FCA5A5]" title="{{ __('Delete') }}">
                <i class="fa-regular fa-trash-can text-xs"></i>
            </button>
        </form>
    @endif
</div>
