<form action="{{ $action }}" method="POST" class="space-y-6">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="grid grid-cols-12 gap-6">
            <x-form.input name="subcontractor_code" label="{{ __('Subcontractor Code') }}" :value="$subcontractor->subcontractor_code" req="true" />
            <x-form.input name="name" label="{{ __('Name') }}" :value="$subcontractor->name" req="true" />
            <x-form.select2 name="type" label="{{ __('Type') }}" :options="$types" :selected="$subcontractor->type?->value ?? $subcontractor->type" req="true" />
            <x-form.input name="contact_person" label="{{ __('Contact Person') }}" :value="$subcontractor->contact_person" />
            <x-form.input name="phone" label="{{ __('Phone') }}" :value="$subcontractor->phone" />
            <x-form.input name="email" label="{{ __('Email') }}" :value="$subcontractor->email" />
            <x-form.input name="kra_pin" label="{{ __('KRA PIN') }}" :value="$subcontractor->kra_pin" />
            <x-form.input name="id_passport_no" label="{{ __('ID / Passport No') }}" :value="$subcontractor->id_passport_no" />
            <x-form.select2 name="is_vat_registered" label="{{ __('VAT Registered') }}" :options="['0' => __('No'), '1' => __('Yes')]" :selected="(string) (int) ($subcontractor->is_vat_registered ?? 0)" />
            <x-form.select2 name="status" label="{{ __('Status') }}" :options="$statuses" :selected="$subcontractor->status?->value ?? $subcontractor->status" req="true" />
            <x-form.textarea name="address" label="{{ __('Address') }}" :value="$subcontractor->address" col="col-span-12" />
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.subcontractors.subcontractors.index') }}"
            class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
            {{ __('Cancel') }}
        </a>
        <button type="submit"
            class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
            {{ $submitText }}
        </button>
    </div>
</form>
