@php
    $workItems = old(
        'work_items',
        isset($report)
            ? $report->workItems->map(fn ($item) => [
                'activity_name' => $item->activity_name,
                'location_or_area' => $item->location_or_area,
                'planned_quantity' => $item->planned_quantity,
                'completed_quantity' => $item->completed_quantity,
                'unit' => $item->unit,
                'completion_percentage' => $item->completion_percentage,
                'remarks' => $item->remarks,
            ])->toArray()
            : [['activity_name' => '', 'location_or_area' => '', 'planned_quantity' => '', 'completed_quantity' => '', 'unit' => '', 'completion_percentage' => '', 'remarks' => '']],
    );

    $issueItems = old(
        'issue_items',
        isset($report)
            ? $report->issueItems->map(fn ($item) => [
                'title' => $item->title,
                'location_or_area' => $item->location_or_area,
                'impact_summary' => $item->impact_summary,
                'resolution_plan' => $item->resolution_plan,
                'is_resolved' => $item->is_resolved,
            ])->toArray()
            : [['title' => '', 'location_or_area' => '', 'impact_summary' => '', 'resolution_plan' => '', 'is_resolved' => false]],
    );

    $selectedPeriodType = old('period_type', $report->period_type?->value ?? $report->period_type ?? 'daily');
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="space-y-6" data-progress-report-form>
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="grid grid-cols-12 gap-6">
            <x-form.select2 name="site_id" label="{{ __('Site') }}" :options="$sites->pluck('site_name', 'id')->toArray()"
                :selected="old('site_id', $report->site_id ?? null)" req="true" col="col-span-12 md:col-span-6" />

            <x-form.select2 name="period_type" label="{{ __('Period Type') }}" :options="$periodTypes"
                :selected="$selectedPeriodType" req="true" col="col-span-12 md:col-span-6" inputId="period_type_select" />

            <x-form.date-picker name="report_date" label="{{ __('Report Date') }}"
                :value="$report->report_date?->format('Y-m-d') ?? $report->report_date ?? now()->toDateString()" req="true"
                col="col-span-12 md:col-span-4" />

            <div class="col-span-12 md:col-span-4" data-period-start-field>
                <x-form.date-picker name="period_start" label="{{ __('Period Start') }}"
                    :value="$report->period_start?->format('Y-m-d') ?? null" col="col-span-12" />
            </div>

            <div class="col-span-12 md:col-span-4" data-period-end-field>
                <x-form.date-picker name="period_end" label="{{ __('Period End') }}"
                    :value="$report->period_end?->format('Y-m-d') ?? null" col="col-span-12" />
            </div>

            {{-- <x-form.select2 name="supervisor_user_id" label="{{ __('Supervisor User') }}" :options="$users->pluck('name', 'id')->toArray()"
                :selected="old('supervisor_user_id', $report->supervisor_user_id ?? null)" col="col-span-12 md:col-span-6" /> --}}

            <x-form.select2 name="supervisor_employee_id" label="{{ __('Supervisor Employee') }}" :options="$employees->pluck('name', 'id')->toArray()"
                :selected="old('supervisor_employee_id', $report->supervisor_employee_id ?? null)" col="col-span-12 md:col-span-6" />

            <x-form.input name="workforce_count" type="number" label="{{ __('Workforce Count') }}"
                :value="old('workforce_count', $report->workforce_count ?? null)" col="col-span-12 md:col-span-4" />

            <x-form.input name="progress_percentage" type="number" step="0.01" label="{{ __('Progress Percentage') }}"
                :value="old('progress_percentage', $report->progress_percentage ?? null)" col="col-span-12 md:col-span-4" />

            <x-form.textarea name="work_completed" label="{{ __('Work Completed') }}" :value="old('work_completed', $report->work_completed ?? null)"
                rows="4" col="col-span-12 md:col-span-6" />

            <x-form.textarea name="work_in_progress" label="{{ __('Work In Progress') }}" :value="old('work_in_progress', $report->work_in_progress ?? null)"
                rows="4" col="col-span-12 md:col-span-6" />

            <x-form.textarea name="remarks" label="{{ __('Remarks') }}" :value="old('remarks', $report->remarks ?? null)"
                rows="3" col="col-span-12 md:col-span-6" />

            <x-form.textarea name="issues" label="{{ __('Issue Summary') }}" :value="old('issues', $report->issues ?? null)"
                rows="3" col="col-span-12 md:col-span-6" />

            <x-form.textarea name="summary" label="{{ __('Summary') }}" :value="old('summary', $report->summary ?? null)"
                rows="4" col="col-span-12 md:col-span-6" />

            <x-form.textarea name="key_achievements" label="{{ __('Key Achievements') }}" :value="old('key_achievements', $report->key_achievements ?? null)"
                rows="4" col="col-span-12 md:col-span-6" />

            <x-form.textarea name="outstanding_issues" label="{{ __('Outstanding Issues') }}" :value="old('outstanding_issues', $report->outstanding_issues ?? null)"
                rows="4" col="col-span-12 md:col-span-6" />

            <x-form.textarea name="next_week_plan" label="{{ __('Next Week Plan') }}" :value="old('next_week_plan', $report->next_week_plan ?? null)"
                rows="4" col="col-span-12 md:col-span-6" />

            <x-form.textarea name="completion_analysis" label="{{ __('Completion Analysis') }}" :value="old('completion_analysis', $report->completion_analysis ?? null)"
                rows="4" col="col-span-12 md:col-span-6" />

            <x-form.textarea name="resource_utilization" label="{{ __('Resource Utilization') }}" :value="old('resource_utilization', $report->resource_utilization ?? null)"
                rows="4" col="col-span-12 md:col-span-6" />

            <x-form.textarea name="milestones" label="{{ __('Milestones') }}" :value="old('milestones', $report->milestones ?? null)"
                rows="4" col="col-span-12 md:col-span-6" />

            <x-form.textarea name="delays" label="{{ __('Delays') }}" :value="old('delays', $report->delays ?? null)"
                rows="4" col="col-span-12 md:col-span-6" />

            <x-form.textarea name="risks" label="{{ __('Risks') }}" :value="old('risks', $report->risks ?? null)"
                rows="4" col="col-span-12 md:col-span-6" />
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="flex items-center justify-between gap-4 mb-4">
            <div>
                <h3 class="text-lg font-bold text-[#0F1B2D]">{{ __('Detailed Activities') }}</h3>
                <p class="text-sm text-[#8D9BAD] mt-1">{{ __('Normalize planned versus completed work for charting and reporting.') }}</p>
            </div>
            <button type="button" class="h-8.5 px-3.5 rounded-lg border border-blue-200 bg-blue-50/50 text-blue-600 hover:bg-blue-50 hover:border-blue-300 font-medium text-xs inline-flex items-center gap-1.5" data-add-work-item>
                {{ __('Add Activity') }}
            </button>
        </div>

        <div class="space-y-4" data-work-items data-next-index="{{ count($workItems) }}">
            @foreach ($workItems as $index => $item)
                <div class="rounded-2xl border border-[#E2E6EA] p-4" data-work-item>
                    <div class="mb-4 flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-[#0F172A]">{{ __('Activity') }} {{ $loop->iteration }}</p>
                            <p class="text-xs text-[#64748B]">{{ __('Capture the area, quantities, and percent complete for this line item.') }}</p>
                        </div>
                        <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#FECACA] text-[#DC2626]" data-remove-work-item>
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>

                    <div class="grid grid-cols-12 gap-4">
                        <x-form.input name="work_items[{{ $index }}][activity_name]" label="{{ __('Activity Name') }}" :value="$item['activity_name'] ?? ''"
                            col="col-span-12 md:col-span-4" />
                        <x-form.input name="work_items[{{ $index }}][location_or_area]" label="{{ __('Location / Area') }}" :value="$item['location_or_area'] ?? ''"
                            col="col-span-12 md:col-span-4" />
                        <x-form.input name="work_items[{{ $index }}][unit]" label="{{ __('Unit') }}" :value="$item['unit'] ?? ''"
                            col="col-span-12 md:col-span-4" />
                        <x-form.input name="work_items[{{ $index }}][planned_quantity]" type="number" step="0.001" label="{{ __('Planned Quantity') }}" :value="$item['planned_quantity'] ?? ''"
                            col="col-span-12 md:col-span-4" />
                        <x-form.input name="work_items[{{ $index }}][completed_quantity]" type="number" step="0.001" label="{{ __('Completed Quantity') }}" :value="$item['completed_quantity'] ?? ''"
                            col="col-span-12 md:col-span-4" />
                        <x-form.input name="work_items[{{ $index }}][completion_percentage]" type="number" step="0.01" label="{{ __('Completion %') }}" :value="$item['completion_percentage'] ?? ''"
                            col="col-span-12 md:col-span-4" />
                        <x-form.textarea name="work_items[{{ $index }}][remarks]" label="{{ __('Activity Remarks') }}" :value="$item['remarks'] ?? ''"
                            rows="3" col="col-span-12" />
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="flex items-center justify-between gap-4 mb-4">
            <div>
                <h3 class="text-lg font-bold text-[#0F1B2D]">{{ __('Issue Register') }}</h3>
                <p class="text-sm text-[#8D9BAD] mt-1">{{ __('Track field issues, impact, and mitigation in normalized rows.') }}</p>
            </div>
            <button type="button" class="h-8.5 px-3.5 rounded-lg border border-blue-200 bg-blue-50/50 text-blue-600 hover:bg-blue-50 hover:border-blue-300 font-medium text-xs inline-flex items-center gap-1.5" data-add-issue-item>
                {{ __('Add Issue') }}
            </button>
        </div>

        <div class="space-y-4" data-issue-items data-next-index="{{ count($issueItems) }}">
            @foreach ($issueItems as $index => $item)
                <div class="rounded-2xl border border-[#E2E6EA] p-4" data-issue-item>
                    <div class="mb-4 flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-[#0F172A]">{{ __('Issue') }} {{ $loop->iteration }}</p>
                            <p class="text-xs text-[#64748B]">{{ __('Keep risk and action details searchable instead of burying them in one note.') }}</p>
                        </div>
                        <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#FECACA] text-[#DC2626]" data-remove-issue-item>
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>

                    <div class="grid grid-cols-12 gap-4">
                        <x-form.input name="issue_items[{{ $index }}][title]" label="{{ __('Issue Title') }}" :value="$item['title'] ?? ''"
                            col="col-span-12 md:col-span-6" />
                        <x-form.input name="issue_items[{{ $index }}][location_or_area]" label="{{ __('Location / Area') }}" :value="$item['location_or_area'] ?? ''"
                            col="col-span-12 md:col-span-6" />
                        <x-form.textarea name="issue_items[{{ $index }}][impact_summary]" label="{{ __('Impact Summary') }}" :value="$item['impact_summary'] ?? ''"
                            rows="3" col="col-span-12 md:col-span-6" />
                        <x-form.textarea name="issue_items[{{ $index }}][resolution_plan]" label="{{ __('Resolution Plan') }}" :value="$item['resolution_plan'] ?? ''"
                            rows="3" col="col-span-12 md:col-span-6" />
                        <div class="col-span-12 md:col-span-4">
                            <label class="flex items-center gap-3 rounded-2xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3">
                                <input type="hidden" name="issue_items[{{ $index }}][is_resolved]" value="0">
                                <input type="checkbox" name="issue_items[{{ $index }}][is_resolved]" value="1"
                                    {{ old("issue_items.$index.is_resolved", $item['is_resolved'] ?? false) ? 'checked' : '' }}>
                                <span class="text-sm font-medium text-[#0F172A]">{{ __('Mark as resolved') }}</span>
                            </label>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="flex items-start justify-between gap-4 mb-4 flex-wrap">
            <div>
                <h3 class="text-lg font-bold text-[#0F1B2D]">{{ __('Attachments') }}</h3>
                <p class="text-sm text-[#8D9BAD] mt-1">{{ __('Add one or more supporting files now. Previously uploaded files stay attached after update, and you can add more later from the details page.') }}</p>
            </div>
            <div class="px-3 py-2 rounded-full bg-[#FFF7E8] text-[#B45309] text-xs font-semibold tracking-[0.08em] uppercase">
                {{ __('Multiple Files') }}
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12">
                <label for="progress_report_attachment_files" class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">
                    {{ __('Attachment Files') }} <span class="text-danger">*</span>
                </label>
                <input
                    id="progress_report_attachment_files"
                    type="file"
                    name="attachment_files[]"
                    multiple required
                    accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx"
                    class="@error('attachment_files') border-red-500 @else border-[#E2E6EA] @enderror @error('attachment_files.*') border-red-500 @enderror w-full rounded-[14px] border bg-white px-4 py-3 text-[15px] text-[#0D1828] file:mr-4 file:rounded-full file:border-0 file:bg-blue-600 file:hover:bg-blue-700 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white focus:border-blue-500 focus:outline-none"
                >
                <x-input-error :messages="$errors->get('attachment_files')" class="mt-1" />
                <x-input-error :messages="$errors->get('attachment_files.*')" class="mt-1" />
                <p class="text-xs text-[#8D9BAD] mt-2">{{ __('Accepted: JPG, PNG, PDF, DOC, DOCX, XLS, XLSX • Max 10 MB each') }}</p>
            </div>

            <x-form.select2
                name="attachment_folder_id"
                :label="__('Attachment Folder')"
                :options="$mediaFolders->pluck('label', 'id')->all()"
                :selected="old('attachment_folder_id', $defaultAttachmentFolderId)"
                :placeholder="__('Select folder')"
                req="true"
                col="col-span-12 md:col-span-6"
            />

            <x-form.select2
                name="attachment_category_id"
                :label="__('Attachment Category')"
                :options="$mediaCategories->pluck('name', 'id')->all()"
                :selected="old('attachment_category_id')"
                :placeholder="__('Select category')"
                req="true"
                col="col-span-12 md:col-span-6"
            />

            <x-form.textarea
                name="attachment_notes"
                :label="__('Attachment Notes')"
                :value="old('attachment_notes')"
                :placeholder="__('Optional internal note for all uploaded files in this save.')"
                rows="3"
                col="col-span-12"
            />
        </div>

        @if (isset($report) && $report->attachments->isNotEmpty())
            <div class="mt-6 border-t border-[#E2E6EA] pt-6">
                <h4 class="text-sm font-semibold uppercase tracking-[0.08em] text-[#64748B]">{{ __('Existing Attachments') }}</h4>
                <p class="mt-2 text-sm text-[#8D9BAD]">{{ __('These files remain linked to the report unless someone deletes them manually from the details page.') }}</p>
                <div class="mt-3 space-y-3">
                    @foreach ($report->attachments as $attachment)
                        <div class="rounded-2xl border border-[#E2E6EA] px-4 py-3">
                            <p class="font-semibold text-[#0F1B2D] break-all">{{ $attachment->original_name }}</p>
                            <p class="text-sm text-[#8D9BAD] mt-1">
                                {{ $attachment->mediaFolder?->name ?? __('No folder') }}
                                ·
                                {{ $attachment->mediaCategory?->name ?? __('No category') }}
                                ·
                                {{ $attachment->uploaded_at?->format('d M Y, h:i A') }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.progress-reports.index') }}"
            class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
            {{ __('Cancel') }}
        </a>
        <button type="submit"
            class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
            {{ $submitText }}
        </button>
    </div>
</form>

@push('scripts')
    <script>
        (function() {
            function createInput(name, label, type = 'text', value = '') {
                return `
                    <div class="col-span-12 md:col-span-4 space-y-2 mb-6">
                        <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">${label}</label>
                        <input type="${type}" name="${name}" value="${value}" step="${type === 'number' ? '0.01' : ''}" class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5] text-[#4A5568] focus:border-blue-500 focus:bg-white">
                    </div>
                `;
            }

            function createTextarea(name, label, value = '') {
                return `
                    <div class="col-span-12 space-y-2 mb-3">
                        <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">${label}</label>
                        <textarea name="${name}" rows="3" class="w-full px-4 py-3 bg-[#F1F3F5] text-[#0D1828] text-[15px] border border-[#E2E6EA] rounded-[14px] focus:outline-none focus:bg-white focus:border-blue-500">${value}</textarea>
                    </div>
                `;
            }

            function bindRemove(containerSelector, buttonSelector, itemSelector) {
                document.querySelectorAll(containerSelector).forEach(function(container) {
                    container.querySelectorAll(buttonSelector).forEach(function(button) {
                        if (button.dataset.bound === '1') {
                            return;
                        }

                        button.dataset.bound = '1';
                        button.addEventListener('click', function() {
                            button.closest(itemSelector)?.remove();
                        });
                    });
                });
            }

            function syncPeriodFields(form) {
                const selector = form.querySelector('#period_type_select');
                const startField = form.querySelector('[data-period-start-field]');
                const endField = form.querySelector('[data-period-end-field]');

                if (!selector || !startField || !endField) {
                    return;
                }

                const toggle = function() {
                    const show = selector.value !== 'daily';
                    startField.style.display = show ? '' : 'none';
                    endField.style.display = show ? '' : 'none';
                };

                toggle();
                selector.addEventListener('change', toggle);
            }

            function initForm(form) {
                if (form.dataset.progressReady === '1') {
                    return;
                }

                form.dataset.progressReady = '1';
                syncPeriodFields(form);

                const workContainer = form.querySelector('[data-work-items]');
                const addWorkButton = form.querySelector('[data-add-work-item]');
                const issueContainer = form.querySelector('[data-issue-items]');
                const addIssueButton = form.querySelector('[data-add-issue-item]');

                bindRemove('[data-work-items]', '[data-remove-work-item]', '[data-work-item]');
                bindRemove('[data-issue-items]', '[data-remove-issue-item]', '[data-issue-item]');

                addWorkButton?.addEventListener('click', function() {
                    const index = Number(workContainer.dataset.nextIndex || 0);
                    workContainer.dataset.nextIndex = String(index + 1);
                    const item = document.createElement('div');
                    item.className = 'rounded-2xl border border-[#E2E6EA] p-4';
                    item.setAttribute('data-work-item', '');
                    item.innerHTML = `
                        <div class="mb-4 flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-[#0F172A]">{{ __('Activity') }}</p>
                                <p class="text-xs text-[#64748B]">{{ __('Capture the area, quantities, and percent complete for this line item.') }}</p>
                            </div>
                            <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#FECACA] text-[#DC2626]" data-remove-work-item>
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                        <div class="grid grid-cols-12 gap-4">
                            ${createInput(`work_items[${index}][activity_name]`, @json(__('Activity Name')))}
                            ${createInput(`work_items[${index}][location_or_area]`, @json(__('Location / Area')))}
                            ${createInput(`work_items[${index}][unit]`, @json(__('Unit')))}
                            ${createInput(`work_items[${index}][planned_quantity]`, @json(__('Planned Quantity')), 'number')}
                            ${createInput(`work_items[${index}][completed_quantity]`, @json(__('Completed Quantity')), 'number')}
                            ${createInput(`work_items[${index}][completion_percentage]`, @json(__('Completion %')), 'number')}
                            ${createTextarea(`work_items[${index}][remarks]`, @json(__('Activity Remarks')))}
                        </div>
                    `;

                    workContainer.appendChild(item);
                    bindRemove('[data-work-items]', '[data-remove-work-item]', '[data-work-item]');
                });

                addIssueButton?.addEventListener('click', function() {
                    const index = Number(issueContainer.dataset.nextIndex || 0);
                    issueContainer.dataset.nextIndex = String(index + 1);
                    const item = document.createElement('div');
                    item.className = 'rounded-2xl border border-[#E2E6EA] p-4';
                    item.setAttribute('data-issue-item', '');
                    item.innerHTML = `
                        <div class="mb-4 flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-[#0F172A]">{{ __('Issue') }}</p>
                                <p class="text-xs text-[#64748B]">{{ __('Keep risk and action details searchable instead of burying them in one note.') }}</p>
                            </div>
                            <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#FECACA] text-[#DC2626]" data-remove-issue-item>
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                        <div class="grid grid-cols-12 gap-4">
                            ${createInput(`issue_items[${index}][title]`, @json(__('Issue Title')))}
                            ${createInput(`issue_items[${index}][location_or_area]`, @json(__('Location / Area')))}
                            ${createTextarea(`issue_items[${index}][impact_summary]`, @json(__('Impact Summary')))}
                            ${createTextarea(`issue_items[${index}][resolution_plan]`, @json(__('Resolution Plan')))}
                            <div class="col-span-12 md:col-span-4">
                                <label class="flex items-center gap-3 rounded-2xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3">
                                    <input type="hidden" name="issue_items[${index}][is_resolved]" value="0">
                                    <input type="checkbox" name="issue_items[${index}][is_resolved]" value="1">
                                    <span class="text-sm font-medium text-[#0F172A]">{{ __('Mark as resolved') }}</span>
                                </label>
                            </div>
                        </div>
                    `;

                    issueContainer.appendChild(item);
                    bindRemove('[data-issue-items]', '[data-remove-issue-item]', '[data-issue-item]');
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function() {
                    document.querySelectorAll('[data-progress-report-form]').forEach(initForm);
                });
            } else {
                document.querySelectorAll('[data-progress-report-form]').forEach(initForm);
            }
        })();
    </script>
@endpush
