<div>
    <p class="font-semibold text-[#0F172A]">{{ $record->employee?->name ?? '—' }}</p>
    <p class="text-xs text-[#8D9BAD] mt-1">{{ $record->employee?->employee_number ?? '—' }}</p>
</div>
