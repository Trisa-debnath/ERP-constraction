@extends('admin.layouts.master')

@section('title', __('Approval Inbox'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Approval Inbox') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Approval Inbox') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Review requests waiting on your current workflow step.') }}</p>
            </div>
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="relative flex items-center">
                <input id="approval_inbox_search" type="text" placeholder="{{ __('Search by request number or title…') }}" class="custom-input w-full sm:w-auto sm:min-w-[320px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1080px]', 'id' => 'ApprovalInboxTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.approvalInboxFilters = {
            search: @json(request('filter_search', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['ApprovalInboxTable'];
            const searchInput = document.getElementById('approval_inbox_search');
            const resetButton = document.getElementById('approval_inbox_reset');

            if (!table) {
                return;
            }

            searchInput?.addEventListener('input', function () {
                window.approvalInboxFilters.search = this.value;
                table.ajax.reload();
            });

            resetButton?.addEventListener('click', function () {
                window.approvalInboxFilters = { search: '' };
                if (searchInput) {
                    searchInput.value = '';
                }
                table.ajax.reload();
            });
        });
    </script>
@endpush
