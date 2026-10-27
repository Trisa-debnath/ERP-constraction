@extends('admin.layouts.master')

@section('title', __('Subcontractor Contracts'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Contracts') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Subcontractor Contracts') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Work orders with agreed value, retention and withholding.') }}</p>
            </div>
            @can('admin.subcontractors.contracts.store')
                <x-button.create text="{{ __('Add Contract') }}" :url="route('admin.subcontractors.contracts.create')" />
            @endcan
        </div>

        <div class="table-filter-bar justify-between-wrap">
            <div class="table-search-box">
                <input id="contract_search" type="text" placeholder="{{ __('Search by contract #, title, or subcontractor…') }}" class="custom-input">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="table-filter-group">
                <div class="table-filter-item">
                    <x-form.select2 name="contract_status" inputId="contract_status" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected="" placeholder="{{ __('Filter by status') }}" col="" mb="mb-0" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[980px]', 'id' => 'SubcontractorContractsTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.subcontractorContractFilters = {
            search: @json(request('filter_search', '')),
            status: @json(request('filter_status', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['SubcontractorContractsTable'];

            if (!table) {
                return;
            }

            const searchInput = document.getElementById('contract_search');

            searchInput?.addEventListener('input', function () {
                window.subcontractorContractFilters.search = this.value;
                table.ajax.reload();
            });

            $('#contract_status').on('change', function () {
                window.subcontractorContractFilters.status = $(this).val();
                table.ajax.reload();
            });
        });
    </script>
@endpush
