<div class="text-sm">
    <p class="font-medium text-[#0F172A]">{{ $notification->site?->site_name ?? __('Company-wide') }}</p>
    @if ($notification->site?->project)
        <p class="mt-0.5 text-xs text-[#64748B]">{{ $notification->site->project->project_name }}</p>
    @endif
</div>
