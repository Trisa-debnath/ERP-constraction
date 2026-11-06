<form action="{{ $action }}" method="POST" class="space-y-6">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="grid grid-cols-12 gap-6">
            <x-form.select2 name="subcontractor_id" label="{{ __('Subcontractor') }}" :options="$subcontractors" :selected="$contract->subcontractor_id" req="true" />
            <x-form.select2 name="site_id" label="{{ __('Site') }}" :options="$sites" :selected="$contract->site_id" req="true" />
            <x-form.input name="title" label="{{ __('Contract Title') }}" :value="$contract->title" req="true" col="col-span-12" />
            <x-form.input name="contract_value" type="number" step="0.01" label="{{ __('Contract Value') }}" :value="$contract->contract_value" req="true" />
            <x-form.input name="advance_amount" type="number" step="0.01" label="{{ __('Advance Amount') }}" :value="$contract->advance_amount" />
            <x-form.input name="retention_percent" type="number" step="0.01" label="{{ __('Retention %') }}" :value="$contract->retention_percent" req="true" />
            <x-form.input name="withholding_percent" type="number" step="0.01" label="{{ __('Withholding %') }}" :value="$contract->withholding_percent" req="true" />
            <x-form.date-picker name="start_date" label="{{ __('Start Date') }}" :value="optional($contract->start_date)->format('Y-m-d')" />
            <x-form.date-picker name="end_date" label="{{ __('End Date') }}" :value="optional($contract->end_date)->format('Y-m-d')" />
            <x-form.select2 name="status" label="{{ __('Status') }}" :options="$statuses" :selected="$contract->status?->value ?? $contract->status" req="true" />
            <x-form.textarea name="scope_description" label="{{ __('Scope of Work') }}" :value="$contract->scope_description" col="col-span-12" />
            <x-form.textarea name="remarks" label="{{ __('Remarks') }}" :value="$contract->remarks" col="col-span-12" />
        </div>
        <p class="text-xs text-[#8D9BAD] mt-4">{{ __('Retention is released automatically 90 days after the contract end date.') }}</p>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.subcontractors.contracts.index') }}"
            class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
            {{ __('Cancel') }}
        </a>
        <button type="submit"
            class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
            {{ $submitText }}
        </button>
    </div>
</form>
