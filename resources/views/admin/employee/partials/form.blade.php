<form action="{{ $action }}" method="POST" class="space-y-6">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="grid grid-cols-12 gap-6">
            <x-form.input name="employee_number" label="{{ __('Employee Number') }}" :value="$employee->employee_number ?? null" req="true" />
            <x-form.input name="name" label="{{ __('Employee Name') }}" :value="$employee->name ?? null" req="true" />
            <x-form.input name="email" label="{{ __('Email') }}" type="email" :value="$employee->email ?? null" />
            <x-form.input name="phone" label="{{ __('Phone') }}" :value="$employee->phone ?? null" />
            <x-form.select2 name="department_id" label="{{ __('Department') }}" :options="$departments->pluck('name', 'id')->toArray()"
                :selected="$employee->department_id ?? null" />
            <x-form.select2 name="designation_id" label="{{ __('Designation') }}" :options="$designations->pluck('name', 'id')->toArray()"
                :selected="$employee->designation_id ?? null" />
            <x-form.input name="hourly_rate" type="number" step="0.01" min="0" label="{{ __('Hourly Rate') }}" :value="$employee->hourly_rate ?? null" req="true" />
            <x-form.input name="daily_rate" type="number" step="0.01" min="0" label="{{ __('Daily Rate') }}" :value="$employee->daily_rate ?? null" req="true" />
            <x-form.input name="monthly_salary" type="number" step="0.01" min="0" label="{{ __('Monthly Salary') }}" :value="$employee->monthly_salary ?? null" req="true" />
            <x-form.select2 name="user_id" label="{{ __('Linked User Login') }}" :options="$users->mapWithKeys(fn ($user) => [$user->id => $user->name . ' (' . ($user->email ?: 'no-email') . ')'])->toArray()"
                :selected="$employee->user_id ?? null" col="col-span-12 md:col-span-12" />
            <x-form.date-picker name="join_date" label="{{ __('Join Date') }}" :value="$employee->join_date?->format('Y-m-d') ?? null" />
            <x-form.date-picker name="leaving_date" label="{{ __('Leaving Date') }}" :value="$employee->leaving_date?->format('Y-m-d') ?? null" />
            <x-form.select2 name="status" label="{{ __('Status') }}" :options="$statuses" :selected="$employee->status?->value ?? ($employee->status ?? 'active')" req="true" />
            <x-form.input name="emergency_contact_name" label="{{ __('Emergency Contact Name') }}" :value="$employee->emergency_contact_name ?? null" />
            <x-form.input name="emergency_contact_phone" label="{{ __('Emergency Contact Phone') }}" :value="$employee->emergency_contact_phone ?? null" />
            <x-form.textarea name="address" label="{{ __('Address') }}" :value="$employee->address ?? null" rows="4" col="col-span-12" />
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.employees.index') }}"
            class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
            {{ __('Cancel') }}
        </a>
        <button type="submit"
            class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
            {{ $submitText }}
        </button>
    </div>
</form>
