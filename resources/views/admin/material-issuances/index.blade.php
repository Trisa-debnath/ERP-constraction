@extends('admin.layouts.master')

@section('title', __('Material Issue Requests'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Material Issue Requests') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Material Issue Requests') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Track requests from draft through confirmation, physical issue, and unused returns.') }}</p>
            </div>
            @can('admin.material-issuances.store')
                <x-button.create text="{{ __('New Issue Request') }}" :url="route('admin.material-issuances.create')" />
            @endcan
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative flex items-center">
                <input id="material_issue_search" type="text" placeholder="{{ __('Search issue requests…') }}" class="custom-input w-full sm:w-auto sm:min-w-[255px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="material_issue_site" inputId="material_issue_site" :options="collect(['' => __('All Sites')])->merge($sites)->toArray()" selected="" placeholder="{{ __('Filter by site') }}" />
                </div>
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="material_issue_status" inputId="material_issue_status" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected="" placeholder="{{ __('Filter by status') }}" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1220px]', 'id' => 'MaterialIssueRequestsTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.materialIssueFilters = {
            site: @json(request('filter_site', '')),
            status: @json(request('filter_status', '')),
            search: @json(request('filter_search', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['MaterialIssueRequestsTable'];
            const searchInput = document.getElementById('material_issue_search');
            const resetButton = document.getElementById('material_issue_reset');

            if (!table) {
                return;
            }

            $('#material_issue_site').on('change', function () {
                window.materialIssueFilters.site = $(this).val();
                table.ajax.reload();
            });

            $('#material_issue_status').on('change', function () {
                window.materialIssueFilters.status = $(this).val();
                table.ajax.reload();
            });

            searchInput?.addEventListener('input', function () {
                window.materialIssueFilters.search = this.value;
                table.ajax.reload();
            });

            resetButton?.addEventListener('click', function () {
                window.materialIssueFilters = { site: '', status: '', search: '' };
                $('#material_issue_site').val('').trigger('change');
                $('#material_issue_status').val('').trigger('change');
                if (searchInput) {
                    searchInput.value = '';
                }
                table.ajax.reload();
            });
        });
    </script>
@endpush
