<div class="text-sm text-[#475467]">
    <p>{{ number_format($version->file_size / 1024, 0) }} KB</p>
    <p class="mt-1 text-[#8D9BAD]">{{ strtoupper($version->file_extension) }}</p>
    <p class="mt-1 text-[#8D9BAD]">{{ $version->uploaded_at?->format('d M Y, h:i A') }}</p>
    <p class="mt-2 break-all text-xs text-[#8D9BAD]">{{ __('Checksum') }}: {{ $version->checksum_sha256 }}</p>
</div>
