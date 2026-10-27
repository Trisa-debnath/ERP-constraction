<div>
    <p class="font-semibold text-[#0F1B2D]">{{ $document->title }}</p>
    <p class="mt-1 text-sm text-[#8D9BAD]">{{ $document->document_number ?: __('Pending number') }}</p>
    @if ($document->description)
        <p class="mt-3 line-clamp-2 text-sm text-[#475467]">{{ $document->description }}</p>
    @endif
</div>
