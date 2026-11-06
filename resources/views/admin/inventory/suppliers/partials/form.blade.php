<form action="{{ $action }}" method="POST" class="space-y-6">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="grid grid-cols-12 gap-6">
            <x-form.input name="supplier_code" label="{{ __('Supplier Code') }}" :value="$supplier->supplier_code" req="true" />
            <x-form.input name="supplier_name" label="{{ __('Supplier Name') }}" :value="$supplier->supplier_name" req="true" />
            <x-form.input name="contact_person" label="{{ __('Contact Person') }}" :value="$supplier->contact_person" />
            <x-form.input name="phone" label="{{ __('Phone') }}" :value="$supplier->phone" />
            <x-form.input name="email" label="{{ __('Email') }}" :value="$supplier->email" />
            <x-form.input name="tax_number" label="{{ __('Tax Number') }}" :value="$supplier->tax_number" />
            <x-form.select2 name="status" label="{{ __('Status') }}" :options="$statuses" :selected="$supplier->status?->value ?? $supplier->status" req="true" />
            <x-form.textarea name="address" label="{{ __('Address') }}" :value="$supplier->address" col="col-span-12" />
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.inventory.suppliers.index') }}"
            class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
            {{ __('Cancel') }}
        </a>
        <button type="submit"
            class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
            {{ $submitText }}
        </button>
    </div>
</form>
