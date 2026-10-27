<div>
    <p class="font-semibold text-[#0F172A]">{{ $occupant->occupant_name }}</p>
    <p class="text-sm text-[#8D9BAD]">{{ $occupant->occupant_code }} · {{ $occupant->company_name ?: ($occupant->contact_number ?: '—') }}</p>
</div>
