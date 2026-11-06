<div>
    <p class="font-semibold text-slate-900 leading-snug">
        <a href="{{ route('admin.sites.show', $site) }}" class="text-blue-600 hover:text-blue-800 hover:underline transition-colors">
            {{ $site->site_name }}
        </a>
    </p>
    <p class="text-xs font-medium text-slate-500 mt-0.5">{{ $site->site_code }}</p>
</div>
