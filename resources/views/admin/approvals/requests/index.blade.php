@extends('admin.layouts.master')

@section('title', __('Approval Requests'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Approval Requests') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Approval Requests') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Track your draft, active, returned, and completed approval requests in one place.') }}</p>
            </div>
            @can('admin.approvals.requests.store')
                <x-button.create text="{{ __('New Request') }}" :url="route('admin.approvals.requests.create')" />
            @endcan
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative flex items-center">
                <input id="approval_request_search" type="text" placeholder="{{ __('Search by request number or title…') }}" class="custom-input w-full sm:w-auto sm:min-w-[300px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="approval_request_status" inputId="approval_request_status" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected="" placeholder="{{ __('Filter by status') }}" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1120px]', 'id' => 'ApprovalRequestsTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.approvalRequestFilters = {
            search: @json(request('filter_search', '')),
            status: @json(request('filter_status', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['ApprovalRequestsTable'];
            const searchInput = document.getElementById('approval_request_search');
            const resetButton = document.getElementById('approval_request_reset');

            if (!table) {
                return;
            }

            searchInput?.addEventListener('input', function () {
                window.approvalRequestFilters.search = this.value;
                table.ajax.reload();
            });

            $('#approval_request_status').on('change', function () {
                window.approvalRequestFilters.status = $(this).val();
                table.ajax.reload();
            });

            resetButton?.addEventListener('click', function () {
                window.approvalRequestFilters = { search: '', status: '' };
                if (searchInput) {
                    searchInput.value = '';
                }
                $('#approval_request_status').val('').trigger('change');
                table.ajax.reload();
            });
        });
    </script>
@endpush
