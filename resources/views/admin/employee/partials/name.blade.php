<div>
    <p class="font-semibold text-[#0F1B2D]">{{ $employee->name }}</p>
    <p class="text-sm text-[#8D9BAD]">{{ $employee->employee_number }} · {{ $employee->email ?: ($employee->phone ?: '—') }}</p>
</div>
