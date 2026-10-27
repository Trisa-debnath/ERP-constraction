<div class="col-span-12 lg:col-span-6 xl:col-span-4">
    <div class="rounded-3xl border border-[#E2E6EA] bg-white p-6 shadow-sm h-full">
        <div class="flex items-start justify-between gap-3">
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <h2 class="text-lg font-bold text-[#0F172A]">{{ $site->site_name }}</h2>
                    @include('admin.site.partials.active', ['site' => $site])
                </div>
                <p class="mt-1 text-sm text-[#64748B]">{{ $site->site_code }} · {{ $site->project?->project_name ?? __('No project') }}</p>
            </div>
            @include('admin.site.partials.status', ['site' => $site])
        </div>

        <div class="mt-5 grid grid-cols-2 gap-3">
            <div class="rounded-2xl bg-[#F8FAFC] px-4 py-3">
                <p class="text-xs uppercase text-[#94A3B8]">{{ __('Manager') }}</p>
                <p class="mt-1 text-sm font-semibold text-[#0F172A]">{{ $site->assignedSiteManager?->name ?? '—' }}</p>
            </div>
            <div class="rounded-2xl bg-[#F8FAFC] px-4 py-3">
                <p class="text-xs uppercase text-[#94A3B8]">{{ __('Budget') }}</p>
                <p class="mt-1 text-sm font-semibold text-[#0F172A]">
                    {{ $site->estimated_budget ? number_format((float) $site->estimated_budget, 2) : '—' }}
                </p>
            </div>
            <div class="rounded-2xl bg-[#F8FAFC] px-4 py-3">
                <p class="text-xs uppercase text-[#94A3B8]">{{ __('Stores') }}</p>
                <p class="mt-1 text-sm font-semibold text-[#0F172A]">{{ $site->stores_count }}</p>
            </div>
            <div class="rounded-2xl bg-[#F8FAFC] px-4 py-3">
                <p class="text-xs uppercase text-[#94A3B8]">{{ __('Access Users') }}</p>
                <p class="mt-1 text-sm font-semibold text-[#0F172A]">{{ $site->site_accesses_count }}</p>
            </div>
        </div>

        <div class="mt-5">
            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#94A3B8]">{{ __('Address') }}</p>
            <p class="mt-2 text-sm text-[#334155]">{{ $site->site_address }}</p>
        </div>

        <div class="mt-5">
            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#94A3B8]">{{ __('Recent Status Timeline') }}</p>
            <div class="mt-3 space-y-2">
                @forelse ($site->statusHistories as $history)
                    <div class="flex items-center justify-between gap-3 rounded-2xl border border-[#E2E6EA] px-4 py-3">
                        <div>
                            <p class="text-sm font-semibold text-[#0F172A]">
                                {{ \App\Enums\ProjectStatus::options()[$history->to_status->value] ?? $history->to_status?->value }}
                            </p>
                            <p class="text-xs text-[#94A3B8]">{{ $history->created_at?->format('d M Y, h:i A') }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-[#94A3B8]">{{ __('No status history recorded yet.') }}</p>
                @endforelse
            </div>
        </div>

        <div class="mt-6 flex items-center justify-between gap-3 flex-wrap">
            <a href="{{ route('admin.sites.show', $site) }}"
                class="inline-flex items-center rounded-full border border-[#E2E8F0] px-4 py-2 text-sm font-medium text-[#475569] transition hover:bg-[#F8FAFC]">
                {{ __('View Details') }}
            </a>
            <a href="{{ route('admin.sites.assignments', ['user' => '', 'project' => $site->project_id, 'search' => $site->site_code, 'archived' => $site->archived_at ? 'yes' : 'no']) }}"
                class="inline-flex items-center rounded-full border border-[#FF6A00] bg-[#FFFBEB] px-4 py-2 text-sm font-medium text-[#B45309] transition hover:bg-[#FF6A00] hover:text-white">
                {{ __('Open Assignments') }}
            </a>
        </div>
    </div>
</div>
