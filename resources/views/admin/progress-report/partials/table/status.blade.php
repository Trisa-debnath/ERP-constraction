<span class="inline-flex rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-1 text-xs font-semibold text-[#475467]">
    {{ \App\Enums\ProgressReportStatus::options()[$report->status->value] ?? $report->status->value }}
</span>
