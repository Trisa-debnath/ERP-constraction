<div>
    <p class="font-semibold text-[#0F172A]">{{ $employee['name'] ?? '—' }}</p>
    <p class="text-xs text-[#8D9BAD] mt-1">
        {{ $employee['employee_number'] ?? '—' }} · {{ $employee['designation'] ?? __('No designation') }}
    </p>
</div>
