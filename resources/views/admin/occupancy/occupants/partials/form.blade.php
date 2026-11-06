<form action="{{ $action }}" method="POST" class="bg-white rounded-3xl border border-[#E2E6EA] p-6">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="grid grid-cols-12 gap-6">
        <x-form.input name="occupant_name" label="{{ __('Occupant Name') }}" :value="$occupant->occupant_name ?? null" req="true" />
        <x-form.select2 name="type" label="{{ __('Type') }}" :options="$types" :selected="$occupant->type?->value ?? null" req="true" />
        <x-form.input name="identity_number" label="{{ __('Identity Number') }}" :value="$occupant->identity_number ?? null" />
        <x-form.input name="contact_number" label="{{ __('Contact Number') }}" :value="$occupant->contact_number ?? null" />
        <x-form.input name="email" label="{{ __('Email') }}" type="email" :value="$occupant->email ?? null" />
        <x-form.input name="company_name" label="{{ __('Vendor / Company') }}" :value="$occupant->company_name ?? null" />
        <x-form.select2 name="linked_employee_id" label="{{ __('Linked Employee') }}" :options="$employees->mapWithKeys(fn ($employee) => [$employee->id => $employee->name . ' (' . $employee->employee_number . ')'])->toArray()" :selected="$occupant->linked_employee_id ?? null" />
        <x-form.select2 name="linked_supplier_id" label="{{ __('Linked Supplier') }}" :options="$suppliers->pluck('supplier_name', 'id')->toArray()" :selected="$occupant->linked_supplier_id ?? null" />
        <x-form.select2 name="status" label="{{ __('Record Status') }}" :options="$statuses" :selected="$occupant->status?->value ?? ($occupant->status ?? 'active')" req="true" />
        <x-form.input name="emergency_contact_name" label="{{ __('Emergency Contact Name') }}" :value="$occupant->emergency_contact_name ?? null" />
        <x-form.input name="emergency_contact_number" label="{{ __('Emergency Contact Number') }}" :value="$occupant->emergency_contact_number ?? null" />
        <x-form.textarea name="address" label="{{ __('Address') }}" :value="$occupant->address ?? null" rows="4" col="col-span-12" />
    </div>

    <div class="flex items-center justify-end gap-3 mt-4">
        <a href="{{ route('admin.occupancy.occupants.index') }}" class="h-10 px-5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 inline-flex items-center text-sm font-medium transition">{{ __('Cancel') }}</a>
        <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">{{ __('Save Occupant') }}</button>
    </div>
</form>
