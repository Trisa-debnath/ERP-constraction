@extends('admin.layouts.master')

@section('title', __('Stock Adjustments'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Stock Adjustments') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Stock Adjustments') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Review and approve counted variances without editing stock directly.') }}</p>
            </div>
            @can('admin.stock-adjustments.store')
                <x-button.create text="{{ __('Request Adjustment') }}" :url="route('admin.stock-adjustments.create')" />
            @endcan
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative flex items-center">
                <input id="inventory_adjustment_search" type="text" placeholder="{{ __('Search by adjustment number or reason…') }}" class="custom-input w-full sm:w-auto sm:min-w-[300px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="inventory_adjustment_site" inputId="inventory_adjustment_site" :options="collect(['' => __('All Sites')])->merge($sites)->toArray()" selected="" placeholder="{{ __('Filter by site') }}" />
                </div>
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="inventory_adjustment_status" inputId="inventory_adjustment_status" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected="" placeholder="{{ __('Filter by status') }}" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1080px]', 'id' => 'InventoryStockAdjustmentsTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.inventoryAdjustmentFilters = {
            search: @json(request('filter_search', '')),
            site: @json(request('filter_site', '')),
            status: @json(request('filter_status', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['InventoryStockAdjustmentsTable'];

            if (!table) {
                return;
            }

            const searchInput = document.getElementById('inventory_adjustment_search');
            const resetButton = document.getElementById('inventory_adjustment_reset');

            searchInput?.addEventListener('input', function () {
                window.inventoryAdjustmentFilters.search = this.value;
                table.ajax.reload();
            });

            $('#inventory_adjustment_site').on('change', function () {
                window.inventoryAdjustmentFilters.site = $(this).val();
                table.ajax.reload();
            });

            $('#inventory_adjustment_status').on('change', function () {
                window.inventoryAdjustmentFilters.status = $(this).val();
                table.ajax.reload();
            });

            resetButton?.addEventListener('click', function () {
                window.inventoryAdjustmentFilters = { search: '', site: '', status: '' };
                if (searchInput) {
                    searchInput.value = '';
                }
                $('#inventory_adjustment_site').val('').trigger('change');
                $('#inventory_adjustment_status').val('').trigger('change');
                table.ajax.reload();
            });
        });
    </script>
@endpush
