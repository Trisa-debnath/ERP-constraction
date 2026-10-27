<div class="text-sm text-[#0F172A]">
    <p>{{ $record->check_in_at?->format('h:i A') ?? '—' }}</p>
    <p class="text-[#8D9BAD] mt-1">{{ $record->check_out_at?->format('h:i A') ?? '—' }}</p>
</div>
