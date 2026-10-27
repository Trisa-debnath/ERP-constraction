<form action="{{ $action }}" method="POST" class="bg-white rounded-3xl border border-[#E2E6EA] p-6">
    @csrf

    <div class="grid grid-cols-12 gap-6">
        <div class="col-span-12">
            <div class="rounded-2xl bg-[#F8FAFC] border border-[#E2E6EA] p-4">
                <p class="text-sm text-[#8D9BAD]">{{ __('Occupant') }}</p>
                <p class="text-[#0F172A] font-semibold mt-1">{{ $occupant->occupant_name }} ({{ $occupant->occupant_code }})</p>
                @if ($occupant->activeAllocation)
                    <p class="text-sm text-[#8D9BAD] mt-2">{{ __('Current') }}: {{ $occupant->activeAllocation->site?->site_name }}{{ $occupant->activeAllocation->allocation_area ? ' · ' . $occupant->activeAllocation->allocation_area : '' }}</p>
                @endif
            </div>
        </div>

        <x-form.input name="release_date" label="{{ __('Release Date') }}" type="date" :value="old('release_date')" req="true" />
        <x-form.textarea name="reason" label="{{ __('Release Reason') }}" :value="old('reason')" rows="3" req="true" col="col-span-12 md:col-span-6" />
        <x-form.textarea name="remarks" label="{{ __('Remarks') }}" :value="old('remarks')" rows="3" col="col-span-12 md:col-span-6" />
    </div>

    <div class="flex items-center justify-end gap-3 mt-4">
        <a href="{{ route('admin.occupancy.occupants.show', $occupant) }}" class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Cancel') }}</a>
        <button type="submit" class="h-12 px-7 rounded-full border border-[#EF4444] bg-[#FEF2F2] text-[#EF4444] hover:bg-[#EF4444] hover:text-white inline-flex items-center">{{ __('Release Occupant') }}</button>
    </div>
</form>
