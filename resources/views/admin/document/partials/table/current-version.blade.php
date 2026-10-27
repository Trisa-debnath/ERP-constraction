@php
    $currentVersion = $document->currentVersion;
@endphp

<div class="text-sm text-[#475467]">
    <p>{{ __('v:version', ['version' => $document->current_version_no]) }}</p>
    <p class="mt-1 text-[#8D9BAD]">{{ $currentVersion?->original_name ?? '—' }}</p>
    @if ($currentVersion?->uploaded_at)
        <p class="mt-1 text-[#8D9BAD]">{{ $currentVersion->uploaded_at->format('d M Y, h:i A') }}</p>
    @endif
</div>
