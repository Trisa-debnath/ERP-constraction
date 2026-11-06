<form action="{{ $action }}" method="POST" class="space-y-6">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="grid grid-cols-12 gap-6">
            <x-form.input name="labour_code" label="{{ __('Labour Code') }}" :value="$labourer->labour_code" req="true" />
            <x-form.input name="name" label="{{ __('Name') }}" :value="$labourer->name" req="true" />
            <x-form.input name="id_no" label="{{ __('ID No') }}" :value="$labourer->id_no" />
            <x-form.input name="kra_pin" label="{{ __('KRA PIN') }}" :value="$labourer->kra_pin" />
            <x-form.input name="profession" label="{{ __('Profession') }}" :value="$labourer->profession" />
            <x-form.select2 name="skill_type" label="{{ __('Skill Type') }}" :options="$skillTypes" :selected="$labourer->skill_type?->value ?? $labourer->skill_type" req="true" />
            <x-form.input name="phone" label="{{ __('Phone') }}" :value="$labourer->phone" />
            <x-form.input name="daily_rate" type="number" step="0.01" label="{{ __('Daily Rate') }}" :value="$labourer->daily_rate" req="true" />
            <x-form.select2 name="assigned_site_id" label="{{ __('Assigned Site') }}" :options="collect(['' => __('— None —')])->merge($sites)->toArray()" :selected="$labourer->assigned_site_id" />
            <x-form.select2 name="status" label="{{ __('Status') }}" :options="$statuses" :selected="$labourer->status?->value ?? $labourer->status" req="true" />
        </div>
        <p class="text-xs text-[#8D9BAD] mt-4">{{ __('Daily rate is set per worker by whoever registers them; skilled/unskilled is a classification only.') }}</p>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.labour.labourers.index') }}"
            class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
            {{ __('Cancel') }}
        </a>
        <button type="submit"
            class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
            {{ $submitText }}
        </button>
    </div>
</form>
