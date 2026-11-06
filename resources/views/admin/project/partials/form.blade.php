<form action="{{ $action }}" method="POST" class="space-y-6">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="grid grid-cols-12 gap-6">
            <x-form.input name="project_code" label="{{ __('Project Code') }}" :value="$project->project_code ?? null" req="true"
                col="col-span-12 md:col-span-4" />
            <x-form.input name="project_name" label="{{ __('Project Name') }}" :value="$project->project_name ?? null" req="true"
                col="col-span-12 md:col-span-8" />
            <x-form.select2 name="project_manager_user_id" label="{{ __('Project Manager') }}" :options="$managers->pluck('name', 'id')->toArray()"
                :selected="$project->project_manager_user_id ?? null" col="col-span-12 md:col-span-6" />
            <x-form.select2 name="status" label="{{ __('Status') }}" :options="$statuses" :selected="$project->status?->value ?? ($project->status ?? 'planning')" req="true"
                col="col-span-12 md:col-span-6" />
            <x-form.date-picker name="start_date" label="{{ __('Start Date') }}" :value="$project->start_date?->format('Y-m-d') ?? null"
                col="col-span-12 md:col-span-4" />
            <x-form.date-picker name="expected_end_date" label="{{ __('Expected End Date') }}" :value="$project->expected_end_date?->format('Y-m-d') ?? null"
                col="col-span-12 md:col-span-4" />
            <x-form.date-picker name="actual_end_date" label="{{ __('Actual End Date') }}" :value="$project->actual_end_date?->format('Y-m-d') ?? null"
                col="col-span-12 md:col-span-4" />
            <x-form.input name="estimated_budget" type="number" step="0.01" label="{{ __('Estimated Budget') }}" :value="$project->estimated_budget ?? null"
                col="col-span-12 md:col-span-6" />
            <x-form.textarea name="project_description" label="{{ __('Description') }}" :value="$project->project_description ?? null"
                rows="5" col="col-span-12" />
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.projects.index') }}"
            class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
            {{ __('Cancel') }}
        </a>
        <button type="submit"
            class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
            {{ $submitText }}
        </button>
    </div>
</form>
