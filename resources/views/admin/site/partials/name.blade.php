<div>
    <p class="text-[#0F1B2D] font-semibold">
        <a href="{{ route('admin.sites.show', $site) }}" class="hover:text-[#FF6A00]">
            {{ $site->site_name }}
        </a>
    </p>
    <p class="text-sm text-[#8D9BAD]">{{ $site->site_code }}</p>
</div>
