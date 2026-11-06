@php
    $initialSteps = old(
        'steps',
        $workflow->steps->map(fn ($step) => [
            'id' => $step->id,
            'step_name' => $step->step_name,
            'approver_type' => $step->approver_type?->value,
            'role_id' => $step->role_id,
            'user_id' => $step->user_id,
            // 'required_permission_id' => $step->required_permission_id,
            'is_mandatory' => (bool) $step->is_mandatory,
            'can_reject' => (bool) $step->can_reject,
            'can_return' => (bool) $step->can_return,
        ])->values()->all()
    );
    $alpineSteps = ! empty($initialSteps) ? $initialSteps : [[
        'id' => null,
        'step_name' => '',
        'approver_type' => 'role',
        'role_id' => '',
        'user_id' => '',
        // 'required_permission_id' => '',
        'is_mandatory' => true,
        'can_reject' => true,
        'can_return' => false,
    ]];
@endphp

<form action="{{ $action }}" method="POST" class="space-y-6" data-approval-workflow-form>
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="grid grid-cols-12 gap-6">
            <x-form.input name="name" label="{{ __('Workflow Name') }}" :value="$workflow->name" req="true" />
            <x-form.input name="code" label="{{ __('Workflow Code') }}" :value="$workflow->code" req="true" />
            <x-form.select2 name="applies_to_type" label="{{ __('Applies To Type') }}" :options="$appliesToTypes" :selected="$workflow->applies_to_type" placeholder="{{ __('Select module') }}" req="true" />
            <div class="col-span-12 md:col-span-6 space-y-2">
                <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Active Workflow') }}</label>
                <input type="hidden" name="is_active" value="0">
                <label class="inline-flex items-center gap-3 text-sm text-[#475569]">
                    <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $workflow->is_active ?? true))>
                    <span>{{ __('Enable this workflow for new requests') }}</span>
                </label>
            </div>
            <div class="col-span-12 md:col-span-6 space-y-2">
                <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Allow Self Approval') }}</label>
                <input type="hidden" name="allow_self_approval" value="0">
                <label class="inline-flex items-center gap-3 text-sm text-[#475569]">
                    <input type="checkbox" name="allow_self_approval" value="1" @checked((bool) old('allow_self_approval', $workflow->allow_self_approval ?? false))>
                    <span>{{ __('Permit the requester to approve their own request') }}</span>
                </label>
            </div>
            <x-form.textarea name="description" label="{{ __('Description') }}" :value="$workflow->description" col="col-span-12" />
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-5">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Workflow Steps') }}</h2>
                <p class="text-sm text-[#8D9BAD] mt-1">{{ __('Configure the sequence of approvers using roles, named users, or site-specific roles.') }}</p>
            </div>
            <button type="button" data-add-workflow-step
                class="h-8.5 px-3.5 rounded-lg border border-blue-200 bg-blue-50/50 text-blue-600 hover:bg-blue-50 hover:border-blue-300 font-medium text-xs inline-flex items-center gap-1.5 inline-flex items-center">
                {{ __('Add Step') }}
            </button>
        </div>

        <x-input-error :messages="$errors->get('steps')" />

        <div class="space-y-4" data-workflow-steps data-next-index="{{ count($alpineSteps) }}">
            @foreach ($alpineSteps as $index => $step)
                <div class="border border-[#E2E6EA] rounded-2xl p-5 space-y-4" data-workflow-step>
                    <input type="hidden" name="steps[{{ $index }}][id]" value="{{ $step['id'] }}">

                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-base font-semibold text-[#0f172a]" data-step-heading>{{ __('Step :number', ['number' => $loop->iteration]) }}</h3>
                        <button type="button" class="h-9 px-3 rounded-full border border-[#FECACA] text-[#DC2626]" data-remove-workflow-step>
                            {{ __('Remove') }}
                        </button>
                    </div>

                    <div class="grid grid-cols-12 gap-4">
                        <div class="col-span-12 md:col-span-4">
                            <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Step Name') }}</label>
                            <input type="text"
                                class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5] text-[#4A5568] outline-none focus:border-blue-500 focus:bg-white transition-all duration-200"
                                name="steps[{{ $index }}][step_name]"
                                value="{{ $step['step_name'] }}">
                        </div>

                        <div class="col-span-12 md:col-span-4 space-y-2">
                            <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Approver Type') }}</label>
                            <select class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]"
                                name="steps[{{ $index }}][approver_type]"
                                data-approver-type>
                                @foreach (\App\Enums\ApprovalStepApproverType::options() as $approverValue => $approverLabel)
                                    <option value="{{ $approverValue }}" @selected(($step['approver_type'] ?? 'role') === $approverValue)>{{ __($approverLabel) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-12 md:col-span-4 space-y-2" data-role-field>
                            <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Role') }}</label>
                            <select class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]"
                                name="steps[{{ $index }}][role_id]">
                                <option value="">{{ __('Select Role') }}</option>
                                @foreach ($roles as $roleId => $roleName)
                                    <option value="{{ $roleId }}" @selected((string) ($step['role_id'] ?? '') === (string) $roleId)>{{ $roleName }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-12 md:col-span-4 space-y-2" data-user-field>
                            <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Named User') }}</label>
                            <select class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]"
                                name="steps[{{ $index }}][user_id]">
                                <option value="">{{ __('Select User') }}</option>
                                @foreach ($users as $userId => $userName)
                                    <option value="{{ $userId }}" @selected((string) ($step['user_id'] ?? '') === (string) $userId)>{{ $userName }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- <div class="col-span-12 md:col-span-4 space-y-2">
                            <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Required Permission') }}</label>
                            <select class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]"
                                name="steps[{{ $index }}][required_permission_id]">
                                <option value="">{{ __('No Extra Permission') }}</option>
                                @foreach ($permissions as $permissionId => $permissionName)
                                    <option value="{{ $permissionId }}" @selected((string) ($step['required_permission_id'] ?? '') === (string) $permissionId)>{{ $permissionName }}</option>
                                @endforeach
                            </select>
                        </div> --}}

                        <div class="col-span-12 md:col-span-4 flex items-center gap-6">
                            <label class="flex items-center gap-2 text-sm text-[#475569]">
                                <input type="hidden" name="steps[{{ $index }}][is_mandatory]" value="0">
                                <input type="checkbox" name="steps[{{ $index }}][is_mandatory]" value="1" @checked((bool) ($step['is_mandatory'] ?? true))>
                                <span>{{ __('Mandatory') }}</span>
                            </label>
                            <label class="flex items-center gap-2 text-sm text-[#475569]">
                                <input type="hidden" name="steps[{{ $index }}][can_reject]" value="0">
                                <input type="checkbox" name="steps[{{ $index }}][can_reject]" value="1" @checked((bool) ($step['can_reject'] ?? true))>
                                <span>{{ __('Can Reject') }}</span>
                            </label>
                            <label class="flex items-center gap-2 text-sm text-[#475569]">
                                <input type="hidden" name="steps[{{ $index }}][can_return]" value="0">
                                <input type="checkbox" name="steps[{{ $index }}][can_return]" value="1" @checked((bool) ($step['can_return'] ?? false))>
                                <span>{{ __('Can Return') }}</span>
                            </label>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <template data-workflow-step-template>
            <div class="border border-[#E2E6EA] rounded-2xl p-5 space-y-4" data-workflow-step>
                <input type="hidden" name="steps[__INDEX__][id]" value="">

                <div class="flex items-center justify-between gap-3">
                    <h3 class="text-base font-semibold text-[#0f172a]" data-step-heading>{{ __('Step') }}</h3>
                    <button type="button" class="h-9 px-3 rounded-full border border-[#FECACA] text-[#DC2626]" data-remove-workflow-step>
                        {{ __('Remove') }}
                    </button>
                </div>

                <div class="grid grid-cols-12 gap-4">
                    <div class="col-span-12 md:col-span-4">
                        <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Step Name') }}</label>
                        <input type="text"
                            class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5] text-[#4A5568] outline-none focus:border-blue-500 focus:bg-white transition-all duration-200"
                            name="steps[__INDEX__][step_name]"
                            value="">
                    </div>

                    <div class="col-span-12 md:col-span-4 space-y-2">
                        <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Approver Type') }}</label>
                        <select class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]"
                            name="steps[__INDEX__][approver_type]"
                            data-approver-type>
                            @foreach (\App\Enums\ApprovalStepApproverType::options() as $approverValue => $approverLabel)
                                <option value="{{ $approverValue }}" @selected($approverValue === 'role')>{{ __($approverLabel) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-span-12 md:col-span-4 space-y-2" data-role-field>
                        <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Role') }}</label>
                        <select class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]"
                            name="steps[__INDEX__][role_id]">
                            <option value="">{{ __('Select Role') }}</option>
                            @foreach ($roles as $roleId => $roleName)
                                <option value="{{ $roleId }}">{{ $roleName }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-span-12 md:col-span-4 space-y-2" data-user-field>
                        <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Named User') }}</label>
                        <select class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]"
                            name="steps[__INDEX__][user_id]">
                            <option value="">{{ __('Select User') }}</option>
                            @foreach ($users as $userId => $userName)
                                <option value="{{ $userId }}">{{ $userName }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- <div class="col-span-12 md:col-span-4 space-y-2">
                        <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __('Required Permission') }}</label>
                        <select class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5]"
                            name="steps[__INDEX__][required_permission_id]">
                            <option value="">{{ __('No Extra Permission') }}</option>
                            @foreach ($permissions as $permissionId => $permissionName)
                                <option value="{{ $permissionId }}">{{ $permissionName }}</option>
                            @endforeach
                        </select>
                    </div> --}}

                    <div class="col-span-12 md:col-span-4 flex items-center gap-6">
                        <label class="flex items-center gap-2 text-sm text-[#475569]">
                            <input type="hidden" name="steps[__INDEX__][is_mandatory]" value="0">
                            <input type="checkbox" name="steps[__INDEX__][is_mandatory]" value="1" checked>
                            <span>{{ __('Mandatory') }}</span>
                        </label>
                        <label class="flex items-center gap-2 text-sm text-[#475569]">
                            <input type="hidden" name="steps[__INDEX__][can_reject]" value="0">
                            <input type="checkbox" name="steps[__INDEX__][can_reject]" value="1" checked>
                            <span>{{ __('Can Reject') }}</span>
                        </label>
                        <label class="flex items-center gap-2 text-sm text-[#475569]">
                            <input type="hidden" name="steps[__INDEX__][can_return]" value="0">
                            <input type="checkbox" name="steps[__INDEX__][can_return]" value="1">
                            <span>{{ __('Can Return') }}</span>
                        </label>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.approvals.workflows.index') }}"
            class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
            {{ __('Cancel') }}
        </a>
        <button type="submit"
            class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
            {{ $submitText }}
        </button>
    </div>
</form>

@once
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('[data-approval-workflow-form]').forEach(function(form) {
                    if (form.dataset.workflowStepsReady === '1') {
                        return;
                    }

                    form.dataset.workflowStepsReady = '1';

                    const stepsContainer = form.querySelector('[data-workflow-steps]');
                    const stepTemplate = form.querySelector('[data-workflow-step-template]');
                    const addButton = form.querySelector('[data-add-workflow-step]');

                    if (!stepsContainer || !stepTemplate || !addButton) {
                        return;
                    }

                    const refreshStepLabels = function() {
                        stepsContainer.querySelectorAll('[data-workflow-step]').forEach(function(stepElement, index) {
                            const heading = stepElement.querySelector('[data-step-heading]');

                            if (heading) {
                                heading.textContent = `Step ${index + 1}`;
                            }
                        });
                    };

                    const toggleApproverFields = function(stepElement) {
                        const approverType = stepElement.querySelector('[data-approver-type]');
                        const roleField = stepElement.querySelector('[data-role-field]');
                        const userField = stepElement.querySelector('[data-user-field]');

                        if (!approverType || !roleField || !userField) {
                            return;
                        }

                        const showUser = approverType.value === 'user';
                        roleField.style.display = showUser ? 'none' : '';
                        userField.style.display = showUser ? '' : 'none';
                    };

                    stepsContainer.querySelectorAll('[data-workflow-step]').forEach(function(stepElement) {
                        toggleApproverFields(stepElement);
                    });

                    addButton.addEventListener('click', function() {
                        const nextIndex = Number(stepsContainer.dataset.nextIndex || 0);
                        const html = stepTemplate.innerHTML.replaceAll('__INDEX__', nextIndex);
                        stepsContainer.insertAdjacentHTML('beforeend', html);
                        stepsContainer.dataset.nextIndex = String(nextIndex + 1);

                        const newStep = stepsContainer.querySelectorAll('[data-workflow-step]')[stepsContainer.querySelectorAll('[data-workflow-step]').length - 1];
                        toggleApproverFields(newStep);
                        refreshStepLabels();
                    });

                    form.addEventListener('click', function(event) {
                        const removeButton = event.target.closest('[data-remove-workflow-step]');

                        if (!removeButton) {
                            return;
                        }

                        const steps = stepsContainer.querySelectorAll('[data-workflow-step]');

                        if (steps.length <= 1) {
                            return;
                        }

                        removeButton.closest('[data-workflow-step]')?.remove();
                        refreshStepLabels();
                    });

                    form.addEventListener('change', function(event) {
                        const approverType = event.target.closest('[data-approver-type]');

                        if (!approverType) {
                            return;
                        }

                        const stepElement = approverType.closest('[data-workflow-step]');

                        if (stepElement) {
                            toggleApproverFields(stepElement);
                        }
                    });

                    refreshStepLabels();
                });
            });
        </script>
    @endpush
@endonce
