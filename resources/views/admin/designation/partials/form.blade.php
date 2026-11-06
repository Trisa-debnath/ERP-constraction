<form action="{{ $action }}" method="POST" class="space-y-6">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="grid grid-cols-12 gap-6">
            <x-form.select2 name="department_id" label="{{ __('Department') }}" :options="$departments->pluck('name', 'id')->toArray()"
                :selected="$designation->department_id ?? null" />
            <x-form.input name="name" label="{{ __('Designation Name') }}" :value="$designation->name ?? null" req="true" />
            <x-form.input name="code" label="{{ __('Designation Code') }}" :value="$designation->code ?? null" req="true" />
            <x-form.select2 name="status" label="{{ __('Status') }}" :options="$statuses" :selected="$designation->status?->value ?? ($designation->status ?? 'active')" req="true" />
            <x-form.textarea name="description" label="{{ __('Description') }}" :value="$designation->description ?? null" rows="4"
                col="col-span-12" />
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.designations.index') }}"
            class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
            {{ __('Cancel') }}
        </a>
        <button type="submit"
            class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
            {{ $submitText }}
        </button>
    </div>
</form>
