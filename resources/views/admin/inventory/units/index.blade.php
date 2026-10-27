@extends('admin.layouts.master')

@section('title', __('Units of Measure'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Units of Measure') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Units of Measure') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Standardize how materials are purchased, stored, and reported.') }}</p>
            </div>
            @can('admin.inventory.units.store')
                <x-button.create text="{{ __('Add Unit') }}" :url="route('admin.inventory.units.create')" />
            @endcan
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative flex items-center">
                <input id="inventory_unit_search" type="text" placeholder="{{ __('Search by name or symbol…') }}" class="custom-input w-full sm:w-auto sm:min-w-[255px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="inventory_unit_status" inputId="inventory_unit_status" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected="" placeholder="{{ __('Filter by status') }}" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[820px]', 'id' => 'InventoryUnitsTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.inventoryUnitFilters = {
            search: @json(request('filter_search', '')),
            status: @json(request('filter_status', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['InventoryUnitsTable'];

            if (!table) {
                return;
            }

            const searchInput = document.getElementById('inventory_unit_search');
            const resetButton = document.getElementById('inventory_unit_reset');

            searchInput?.addEventListener('input', function () {
                window.inventoryUnitFilters.search = this.value;
                table.ajax.reload();
            });

            $('#inventory_unit_status').on('change', function () {
                window.inventoryUnitFilters.status = $(this).val();
                table.ajax.reload();
            });

            resetButton?.addEventListener('click', function () {
                window.inventoryUnitFilters = { search: '', status: '' };
                if (searchInput) {
                    searchInput.value = '';
                }
                $('#inventory_unit_status').val('').trigger('change');
                table.ajax.reload();
            });
        });
    </script>
@endpush
