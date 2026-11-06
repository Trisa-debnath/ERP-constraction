@php
    $assignments = old(
        'assignments',
        isset($employee)
            ? $employee->siteAssignments->map(fn ($assignment) => [
                'id' => $assignment->id,
                'site_id' => $assignment->site_id,
                'designation_id' => $assignment->designation_id,
                'assigned_from' => $assignment->assigned_from?->format('Y-m-d'),
                'assigned_to' => $assignment->assigned_to?->format('Y-m-d'),
                'is_primary' => $assignment->is_primary,
                'remarks' => $assignment->remarks,
            ])->toArray()
            : [['site_id' => '', 'designation_id' => '', 'assigned_from' => '', 'assigned_to' => '', 'is_primary' => true, 'remarks' => '']],
    );
@endphp

<form action="{{ $action }}" method="POST" class="space-y-6" data-employee-assignment-form>
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $employee->name }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">
                    {{ $employee->employee_number }} · {{ $employee->designation?->name ?? __('No designation') }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                @include('admin.employee.partials.status', ['employee' => $employee])
                <span class="inline-flex items-center rounded-full bg-[#EFF6FF] px-3 py-1 text-xs font-semibold text-[#1D4ED8]">
                    {{ $employee->assignedSite?->site_name ?? __('No primary site') }}
                </span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="flex items-center justify-between gap-3 mb-4">
            <div>
                <h3 class="text-lg font-bold text-[#0F1B2D]">{{ __('Site Assignment Timeline') }}</h3>
                <p class="text-sm text-[#8D9BAD] mt-1">{{ __('Manage current and historical HR site assignments. Primary assignments must not overlap.') }}</p>
            </div>
            <button type="button" class="h-8.5 px-3.5 rounded-lg border border-blue-200 bg-blue-50/50 text-blue-600 hover:bg-blue-50 hover:border-blue-300 font-medium text-xs inline-flex items-center gap-1.5" data-add-assignment-row>
                {{ __('Add Assignment') }}
            </button>
        </div>

        @if ($errors->has('assignments'))
            <p class="text-red-500 text-sm mb-4">{{ $errors->first('assignments') }}</p>
        @endif

        <div class="space-y-4" data-assignment-rows data-next-index="{{ count($assignments) }}">
            @foreach ($assignments as $index => $assignment)
                <div class="border border-[#E2E6EA] rounded-2xl p-4" data-assignment-row>
                    <input type="hidden" name="assignments[{{ $index }}][id]" value="{{ $assignment['id'] ?? '' }}">
                    <div class="grid grid-cols-12 gap-4">
                        <div class="col-span-12 md:col-span-3 space-y-2">
                            <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Site') }}</label>
                            <select class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]" name="assignments[{{ $index }}][site_id]">
                                <option value="">{{ __('Select site') }}</option>
                                @foreach ($sites as $site)
                                    <option value="{{ $site->id }}" @selected((string) ($assignment['site_id'] ?? '') === (string) $site->id)>{{ $site->site_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-12 md:col-span-3 space-y-2">
                            <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Assignment Designation') }}</label>
                            <select class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]" name="assignments[{{ $index }}][designation_id]">
                                <option value="">{{ __('Use employee designation') }}</option>
                                @foreach ($designations as $designation)
                                    <option value="{{ $designation->id }}" @selected((string) ($assignment['designation_id'] ?? '') === (string) $designation->id)>{{ $designation->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-12 md:col-span-2 space-y-2">
                            <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Assigned From') }}</label>
                            <input type="date" class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]" name="assignments[{{ $index }}][assigned_from]" value="{{ $assignment['assigned_from'] ?? '' }}">
                        </div>
                        <div class="col-span-12 md:col-span-2 space-y-2">
                            <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Assigned To') }}</label>
                            <input type="date" class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]" name="assignments[{{ $index }}][assigned_to]" value="{{ $assignment['assigned_to'] ?? '' }}">
                        </div>
                        <div class="col-span-12 md:col-span-1 flex items-end justify-end">
                            <button type="button" class="h-11 w-11 rounded-full border border-[#FCA5A5] text-[#DC2626]" data-remove-assignment-row>
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                        <div class="col-span-12 md:col-span-3">
                            <label class="inline-flex items-center gap-2 text-sm text-[#0F1B2D] font-medium mt-2">
                                <input type="hidden" name="assignments[{{ $index }}][is_primary]" value="0">
                                <input type="checkbox" value="1" class="accent-blue-600" name="assignments[{{ $index }}][is_primary]" {{ !empty($assignment['is_primary']) ? 'checked' : '' }}>
                                {{ __('Primary assignment') }}
                            </label>
                        </div>
                        <div class="col-span-12">
                            <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Remarks') }}</label>
                            <textarea rows="3" class="w-full px-4 py-3 bg-[#F1F3F5] text-[#0D1828] text-[15px] border border-[#E2E6EA] rounded-[14px] focus:outline-none focus:bg-white focus:border-blue-500 transition-all" name="assignments[{{ $index }}][remarks]">{{ $assignment['remarks'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.employees.show', $employee) }}" class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
            {{ __('Back to Profile') }}
        </a>
        <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
            {{ $submitText }}
        </button>
    </div>
</form>

@push('scripts')
    <script>
        (function() {
            function initEmployeeAssignmentForm() {
                document.querySelectorAll('[data-employee-assignment-form]').forEach(function(form) {
                    if (form.dataset.assignmentReady === '1') {
                        return;
                    }

                    form.dataset.assignmentReady = '1';

                    const addButton = form.querySelector('[data-add-assignment-row]');
                    const rowsContainer = form.querySelector('[data-assignment-rows]');
                    const siteOptions = @json($sites->pluck('site_name', 'id')->toArray());
                    const designationOptions = @json($designations->pluck('name', 'id')->toArray());

                    if (!addButton || !rowsContainer) {
                        return;
                    }

                    function buildOptions(options, placeholder) {
                        return [`<option value="">${placeholder}</option>`]
                            .concat(Object.entries(options).map(([value, label]) => `<option value="${value}">${label}</option>`))
                            .join('');
                    }

                    function bindRemove(button) {
                        button.addEventListener('click', function() {
                            button.closest('[data-assignment-row]')?.remove();
                        });
                    }

                    rowsContainer.querySelectorAll('[data-remove-assignment-row]').forEach(bindRemove);

                    addButton.addEventListener('click', function() {
                        const index = Number(rowsContainer.dataset.nextIndex || rowsContainer.children.length || 0);
                        rowsContainer.dataset.nextIndex = String(index + 1);

                        const row = document.createElement('div');
                        row.className = 'border border-[#E2E6EA] rounded-2xl p-4';
                        row.setAttribute('data-assignment-row', '');
                        row.innerHTML = `
                            <input type="hidden" name="assignments[${index}][id]" value="">
                            <div class="grid grid-cols-12 gap-4">
                                <div class="col-span-12 md:col-span-3 space-y-2">
                                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Site') }}</label>
                                    <select class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]" name="assignments[${index}][site_id]">
                                        ${buildOptions(siteOptions, @json(__('Select site')))}
                                    </select>
                                </div>
                                <div class="col-span-12 md:col-span-3 space-y-2">
                                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Assignment Designation') }}</label>
                                    <select class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]" name="assignments[${index}][designation_id]">
                                        ${buildOptions(designationOptions, @json(__('Use employee designation')))}
                                    </select>
                                </div>
                                <div class="col-span-12 md:col-span-2 space-y-2">
                                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Assigned From') }}</label>
                                    <input type="date" class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]" name="assignments[${index}][assigned_from]" value="">
                                </div>
                                <div class="col-span-12 md:col-span-2 space-y-2">
                                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Assigned To') }}</label>
                                    <input type="date" class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]" name="assignments[${index}][assigned_to]" value="">
                                </div>
                                <div class="col-span-12 md:col-span-1 flex items-end justify-end">
                                    <button type="button" class="h-11 w-11 rounded-full border border-[#FCA5A5] text-[#DC2626]" data-remove-assignment-row>
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                                <div class="col-span-12 md:col-span-3">
                                    <label class="inline-flex items-center gap-2 text-sm text-[#0F1B2D] font-medium mt-2">
                                        <input type="hidden" name="assignments[${index}][is_primary]" value="0">
                                        <input type="checkbox" value="1" class="accent-blue-600" name="assignments[${index}][is_primary]">
                                        {{ __('Primary assignment') }}
                                    </label>
                                </div>
                                <div class="col-span-12">
                                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Remarks') }}</label>
                                    <textarea rows="3" class="w-full px-4 py-3 bg-[#F1F3F5] text-[#0D1828] text-[15px] border border-[#E2E6EA] rounded-[14px] focus:outline-none focus:bg-white focus:border-blue-500 transition-all" name="assignments[${index}][remarks]"></textarea>
                                </div>
                            </div>
                        `;

                        rowsContainer.appendChild(row);
                        bindRemove(row.querySelector('[data-remove-assignment-row]'));
                    });
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initEmployeeAssignmentForm);
            } else {
                initEmployeeAssignmentForm();
            }
        })();
    </script>
@endpush
