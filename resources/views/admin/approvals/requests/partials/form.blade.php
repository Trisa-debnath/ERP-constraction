<form action="{{ $action }}" method="POST" class="space-y-6">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
        <div class="grid grid-cols-12 gap-6">
            <x-form.select2 name="site_id" inputId="site_id" label="{{ __('Site') }}" :options="['' => __('No Site Context')] + $sites" :selected="$approvalRequest->site_id" />

            <x-form.select2 name="workflow_id" inputId="workflow_id" label="{{ __('Workflow') }}" :options="$workflows" :selected="$approvalRequest->workflow_id" req="true" />

            @if ($approvalRequest->exists)
                <div class="col-span-12 md:col-span-6 space-y-2">
                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">
                        {{ __('Linked Record') }}
                    </label>
                    <div class="h-12 px-4 rounded-xl bg-[#F1F3F5] border border-[#E2E6EA] flex items-center text-[#0D1828]">
                        {{ $approvableLabel ?? __('Not linked to a record') }}
                    </div>
                </div>
                <input type="hidden" name="approvable_id" value="{{ $approvalRequest->approvable_id }}">
            @else
                <x-form.select2 name="approvable_id" inputId="approvable_id" label="{{ __('Record') }}" :options="[]"
                    placeholder="{{ __('Select a site and workflow first') }}" req="true" />
            @endif

            <x-form.input name="title" label="{{ __('Request Title') }}" :value="$approvalRequest->title" req="true" />
            <x-form.textarea name="summary" label="{{ __('Summary') }}" :value="$approvalRequest->summary" col="col-span-12" />
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.approvals.requests.index') }}"
            class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
            {{ __('Cancel') }}
        </a>
        <button type="submit"
            class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
            {{ $submitText }}
        </button>
    </div>
</form>

@unless ($approvalRequest->exists)
    @push('scripts')
        <script>
            (function() {
                const workflowRecordsUrl = @json(route('admin.approvals.requests.workflow-records'));
                const oldApprovableId = @json(old('approvable_id'));

                function resetRecordField() {
                    const $record = $('#approvable_id');
                    $record.prop('disabled', true).empty().append('<option></option>').trigger('change.select2');
                    $record.closest('.space-y-2').hide();
                }

                function loadWorkflowRecords(preselectId) {
                    resetRecordField();

                    const workflowId = $('#workflow_id').val();

                    if (! workflowId) {
                        return;
                    }

                    $.getJSON(workflowRecordsUrl, {
                        workflow_id: workflowId,
                        site_id: $('#site_id').val()
                    }).done(function(response) {
                        const $record = $('#approvable_id');

                        if (! response.model_backed) {
                            return;
                        }

                        response.records.forEach(function(record) {
                            $record.append(new Option(record.text, record.id, false, String(record.id) === String(preselectId)));
                        });
                        $record.prop('disabled', false).trigger('change.select2');
                        $record.closest('.space-y-2').show();
                    });
                }

                $(document).on('change', '#workflow_id, #site_id', function() {
                    loadWorkflowRecords(null);
                });

                $(function() {
                    resetRecordField();

                    if ($('#workflow_id').val()) {
                        loadWorkflowRecords(oldApprovableId);
                    }
                });
            })();
        </script>
    @endpush
@endunless
