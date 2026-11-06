<form action="{{ $action }}" method="POST" class="space-y-6">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="grid grid-cols-12 gap-6">
            @if (($method ?? 'POST') === 'POST')
                <x-form.select2 name="contract_id" label="{{ __('Contract') }}" :options="$contracts" :selected="$certificate->contract_id" req="true" col="col-span-12" />
            @else
                <div class="col-span-12">
                    <div class="text-[#8D9BAD] text-sm">{{ __('Contract') }}</div>
                    <div class="font-semibold">{{ $certificate->contract?->contract_number }} — {{ $certificate->contract?->subcontractor?->name }}</div>
                </div>
            @endif
            <x-form.input name="work_done_percent" type="number" step="0.01" label="{{ __('Work Done % (cumulative)') }}" :value="$certificate->work_done_percent" req="true" />
            <x-form.input name="advance_recovery" type="number" step="0.01" label="{{ __('Advance Recovery') }}" :value="$certificate->advance_recovery" />
            <x-form.date-picker name="period_from" label="{{ __('Period From') }}" :value="optional($certificate->period_from)->format('Y-m-d')" />
            <x-form.date-picker name="period_to" label="{{ __('Period To') }}" :value="optional($certificate->period_to)->format('Y-m-d')" />
            <x-form.textarea name="remarks" label="{{ __('Remarks') }}" :value="$certificate->remarks" col="col-span-12" />
        </div>
        <p class="text-xs text-[#8D9BAD] mt-4">{{ __('Net payable is auto-computed: work value this period − retention − advance recovery − withholding. VAT is recorded when the subcontractor is VAT registered.') }}</p>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.subcontractors.certificates.index') }}"
            class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
            {{ __('Cancel') }}
        </a>
        <button type="submit"
            class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
            {{ $submitText }}
        </button>
    </div>
</form>
