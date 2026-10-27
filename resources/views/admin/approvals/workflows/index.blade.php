@extends('admin.layouts.master')

@section('title', __('Approval Workflows'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Approval Workflows') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Approval Workflows') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Define reusable sequential approval paths before connecting business modules.') }}</p>
            </div>
            {{-- @can('admin.approvals.workflows.store')
                <x-button.create text="{{ __('Add Workflow') }}" :url="route('admin.approvals.workflows.create')" />
            @endcan --}}
        </div>

        <div class="table-filter-bar justify-between-wrap">
            <div class="table-search-box">
                <input id="approval_workflow_search" type="text" placeholder="{{ __('Search by workflow name, code, or type…') }}" class="custom-input">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="table-filter-group table-filter-grid-mobile">
                <div class="table-filter-item">
                    <x-form.select2 name="approval_workflow_active" inputId="approval_workflow_active" :options="['' => __('All Workflows'), '1' => __('Active'), '0' => __('Inactive')]" selected="" placeholder="{{ __('Filter by status') }}" col="" mb="mb-0" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1040px]', 'id' => 'ApprovalWorkflowsTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.approvalWorkflowFilters = {
            search: @json(request('filter_search', '')),
            active: @json(request('filter_active', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['ApprovalWorkflowsTable'];
            const searchInput = document.getElementById('approval_workflow_search');
            const resetButton = document.getElementById('approval_workflow_reset');

            if (!table) {
                return;
            }

            searchInput?.addEventListener('input', function () {
                window.approvalWorkflowFilters.search = this.value;
                table.ajax.reload();
            });

            $('#approval_workflow_active').on('change', function () {
                window.approvalWorkflowFilters.active = $(this).val();
                table.ajax.reload();
            });

            resetButton?.addEventListener('click', function () {
                window.approvalWorkflowFilters = { search: '', active: '' };
                if (searchInput) {
                    searchInput.value = '';
                }
                $('#approval_workflow_active').val('').trigger('change');
                table.ajax.reload();
            });
        });
    </script>
@endpush
