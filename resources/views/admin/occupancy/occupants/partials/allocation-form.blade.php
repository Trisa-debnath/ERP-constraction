@php
    $dateField = $mode === 'transfer' ? 'transfer_date' : 'allocated_from';
    $dateLabel = $mode === 'transfer' ? __('Transfer Date') : __('Allocated From');
    $submitLabel = $mode === 'transfer' ? __('Transfer Occupant') : __('Allocate Occupant');
    $selectedOccupantId = old('occupant_id', $occupant?->id);
@endphp

<form action="{{ $action }}" method="POST" class="bg-white rounded-3xl border border-[#E2E6EA] p-6">
    @csrf

    <div class="grid grid-cols-12 gap-6">
        @if (($showOccupantSelector ?? false) === true)
            <x-form.select2
                name="occupant_id"
                label="{{ __('Occupant') }}"
                :options="$occupants->mapWithKeys(fn ($item) => [$item->id => $item->occupant_name . ' (' . $item->occupant_code . ')'])->toArray()"
                :selected="$selectedOccupantId"
                req="true"
                col="col-span-12"
            />
        @else
            <div class="col-span-12">
                <div class="rounded-2xl bg-[#F8FAFC] border border-[#E2E6EA] p-4">
                    <p class="text-sm text-[#8D9BAD]">{{ __('Occupant') }}</p>
                    <p class="text-[#0F172A] font-semibold mt-1">{{ $occupant->occupant_name }} ({{ $occupant->occupant_code }})</p>
                    @if ($mode === 'transfer' && $occupant->activeAllocation)
                        <p class="text-sm text-[#8D9BAD] mt-2">{{ __('Current') }}: {{ $occupant->activeAllocation->site?->site_name }}{{ $occupant->activeAllocation->allocation_area ? ' · ' . $occupant->activeAllocation->allocation_area : '' }}</p>
                    @endif
                </div>
            </div>
        @endif

        <x-form.select2 name="site_id" label="{{ __('Site') }}" :options="$sites->pluck('site_name', 'id')->toArray()" :selected="old('site_id')" req="true" />
        <x-form.input name="allocation_area" label="{{ __('Room / Area') }}" :value="old('allocation_area')" />
        <x-form.input name="{{ $dateField }}" label="{{ $dateLabel }}" type="date" :value="old($dateField)" req="true" />
        <x-form.input name="expected_release_date" label="{{ __('Expected Release Date') }}" type="date" :value="old('expected_release_date')" />
        <x-form.textarea name="reason" label="{{ __('Reason') }}" :value="old('reason')" rows="3" req="true" col="col-span-12 md:col-span-6" />
        <x-form.textarea name="remarks" label="{{ __('Remarks') }}" :value="old('remarks')" rows="3" col="col-span-12 md:col-span-6" />
    </div>

    <div class="flex items-center justify-end gap-3 mt-4">
        <a href="{{ $cancelUrl ?? route('admin.occupancy.occupants.show', $occupant) }}" class="h-10 px-5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 inline-flex items-center text-sm font-medium transition">{{ __('Cancel') }}</a>
        <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">{{ $submitLabel }}</button>
    </div>
</form>
