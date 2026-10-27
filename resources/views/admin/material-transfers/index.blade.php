@extends('admin.layouts.master')

@section('title', __('Material Transfers'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Material Transfers') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Material Transfers') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Track approvals, dispatch, receipts, and discrepancy handling for inter-site stock movement.') }}</p>
            </div>
            @can('admin.material-transfers.store')
                <x-button.create text="{{ __('New Transfer') }}" :url="route('admin.material-transfers.create')" />
            @endcan
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative flex items-center">
                <input id="material_transfer_search" type="text" placeholder="{{ __('Search transfers…') }}" class="custom-input w-full sm:w-auto sm:min-w-[255px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="material_transfer_site" inputId="material_transfer_site" :options="collect(['' => __('All Sites')])->merge($sites)->toArray()" selected="" placeholder="{{ __('Filter by site') }}" />
                </div>
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="material_transfer_status" inputId="material_transfer_status" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected="" placeholder="{{ __('Filter by status') }}" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1320px]', 'id' => 'MaterialTransfersTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.materialTransferFilters = {
            site: @json(request('filter_site', '')),
            status: @json(request('filter_status', '')),
            search: @json(request('filter_search', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['MaterialTransfersTable'];
            const searchInput = document.getElementById('material_transfer_search');
            const resetButton = document.getElementById('material_transfer_reset');

            if (!table) {
                return;
            }

            $('#material_transfer_site').on('change', function () {
                window.materialTransferFilters.site = $(this).val();
                table.ajax.reload();
            });

            $('#material_transfer_status').on('change', function () {
                window.materialTransferFilters.status = $(this).val();
                table.ajax.reload();
            });

            searchInput?.addEventListener('input', function () {
                window.materialTransferFilters.search = this.value;
                table.ajax.reload();
            });

            resetButton?.addEventListener('click', function () {
                window.materialTransferFilters = { site: '', status: '', search: '' };
                $('#material_transfer_site').val('').trigger('change');
                $('#material_transfer_status').val('').trigger('change');
                if (searchInput) {
                    searchInput.value = '';
                }
                table.ajax.reload();
            });
        });
    </script>
@endpush
