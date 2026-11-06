<form action="{{ $action }}" method="POST" class="space-y-6">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="grid grid-cols-12 gap-6">
            <x-form.select2 name="employee_id" label="{{ __('Employee') }}" :options="$employees->mapWithKeys(fn ($employee) => [$employee->id => $employee->name . ' (' . $employee->employee_number . ')'])->toArray()" :selected="$record->employee_id ?? null" req="true" />
            <x-form.select2 name="site_id" label="{{ __('Site') }}" :options="$sites->pluck('site_name', 'id')->toArray()" :selected="$record->site_id ?? null" req="true" />
            <x-form.select2 name="shift_id" label="{{ __('Shift') }}" :options="$shifts->pluck('name', 'id')->toArray()" :selected="$record->shift_id ?? null" />
            <x-form.input name="attendance_date" label="{{ __('Attendance Date') }}" type="date" :value="$record->attendance_date?->format('Y-m-d') ?? $record->attendance_date ?? null" req="true" />
            <x-form.input name="check_in_at" label="{{ __('Check In') }}" type="datetime-local" :value="$record->check_in_at?->format('Y-m-d\\TH:i') ?? null" />
            <x-form.input name="check_out_at" label="{{ __('Check Out') }}" type="datetime-local" :value="$record->check_out_at?->format('Y-m-d\\TH:i') ?? null" />
            <x-form.select2 name="status" label="{{ __('Status') }}" :options="$statuses" :selected="$record->status?->value ?? ($record->status ?? 'present')" req="true" />
            <x-form.select2 name="source" label="{{ __('Source') }}" :options="$sources" :selected="$record->source?->value ?? ($record->source ?? 'manual')" req="true" />
            <x-form.input name="check_in_latitude" label="{{ __('Check In Latitude') }}" :value="$record->check_in_latitude ?? null" />
            <x-form.input name="check_in_longitude" label="{{ __('Check In Longitude') }}" :value="$record->check_in_longitude ?? null" />
            <x-form.input name="check_out_latitude" label="{{ __('Check Out Latitude') }}" :value="$record->check_out_latitude ?? null" />
            <x-form.input name="check_out_longitude" label="{{ __('Check Out Longitude') }}" :value="$record->check_out_longitude ?? null" />
            <x-form.textarea name="remarks" label="{{ __('Remarks') }}" :value="$record->remarks ?? null" rows="4" col="col-span-12" />
            @if ($isEdit)
                <x-form.textarea name="correction_reason" label="{{ __('Correction Reason') }}" :value="null" rows="3" col="col-span-12" req="true" />
            @endif
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.attendance.records.index') }}" class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
            {{ __('Cancel') }}
        </a>
        <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
            {{ $submitText }}
        </button>
    </div>
</form>
