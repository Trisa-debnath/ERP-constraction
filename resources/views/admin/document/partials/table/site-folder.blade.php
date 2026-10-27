<div class="text-sm text-[#475467]">
    <p>{{ $document->site?->site_name ?? __('Unknown Site') }}</p>
    <p class="mt-1 text-[#8D9BAD]">{{ $document->folder?->path ?: __('Root Folder') }}</p>
</div>
