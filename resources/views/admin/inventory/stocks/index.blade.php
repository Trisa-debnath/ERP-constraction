@extends('admin.layouts.master')

@section('title', __('Stock Overview'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Stock Overview') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Stock Overview') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Monitor on-hand balances, thresholds, and stores that need attention.') }}</p>
            </div>
            @can('admin.inventory.stocks.opening-balance.store')
                <x-button.create text="{{ __('Record Opening Balance') }}" :url="route('admin.inventory.stocks.opening-balance.create')" />
            @endcan
        </div>

        <div class="grid grid-cols-12 gap-4 mb-6">
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Tracked Stock Lines') }}</div>
                <div class="text-3xl font-bold text-[#0f172a] mt-2">{{ $summary['total_items'] }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-[#FEF3C7] rounded-2xl border border-[#FCD34D] p-5">
                <div class="text-sm text-[#92400E]">{{ __('Low Stock') }}</div>
                <div class="text-3xl font-bold text-[#92400E] mt-2">{{ $summary['low_count'] }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-[#FEE2E2] rounded-2xl border border-[#FCA5A5] p-5">
                <div class="text-sm text-[#991B1B]">{{ __('Out of Stock') }}</div>
                <div class="text-3xl font-bold text-[#991B1B] mt-2">{{ $summary['out_count'] }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-[#DBEAFE] rounded-2xl border border-[#93C5FD] p-5">
                <div class="text-sm text-[#1D4ED8]">{{ __('Excess Stock') }}</div>
                <div class="text-3xl font-bold text-[#1D4ED8] mt-2">{{ $summary['excess_count'] }}</div>
            </div>
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative flex items-center">
                <input id="inventory_stock_search" type="text" placeholder="{{ __('Search by material name or code…') }}" class="custom-input w-full sm:w-auto sm:min-w-[280px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="inventory_stock_site" inputId="inventory_stock_site" :options="collect(['' => __('All Sites')])->merge($sites)->toArray()" selected="" placeholder="{{ __('Filter by site') }}" />
                </div>
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="inventory_stock_store" inputId="inventory_stock_store" :options="collect(['' => __('All Stores')])->merge($stores)->toArray()" selected="" placeholder="{{ __('Filter by store') }}" />
                </div>
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="inventory_stock_status" inputId="inventory_stock_status" :options="['' => __('All States'), 'low' => __('Low Stock'), 'out' => __('Out of Stock'), 'excess' => __('Excess Stock')]" selected="" placeholder="{{ __('Stock state') }}" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1220px]', 'id' => 'InventoryStocksTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.inventoryStockFilters = {
            search: @json(request('filter_search', '')),
            site: @json(request('filter_site', '')),
            store: @json(request('filter_store', '')),
            status: @json(request('filter_status', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['InventoryStocksTable'];

            if (!table) {
                return;
            }

            const searchInput = document.getElementById('inventory_stock_search');
            const resetButton = document.getElementById('inventory_stock_reset');

            searchInput?.addEventListener('input', function () {
                window.inventoryStockFilters.search = this.value;
                table.ajax.reload();
            });

            $('#inventory_stock_site').on('change', function () {
                window.inventoryStockFilters.site = $(this).val();
                table.ajax.reload();
            });

            $('#inventory_stock_store').on('change', function () {
                window.inventoryStockFilters.store = $(this).val();
                table.ajax.reload();
            });

            $('#inventory_stock_status').on('change', function () {
                window.inventoryStockFilters.status = $(this).val();
                table.ajax.reload();
            });

            resetButton?.addEventListener('click', function () {
                window.inventoryStockFilters = { search: '', site: '', store: '', status: '' };
                if (searchInput) {
                    searchInput.value = '';
                }
                $('#inventory_stock_site').val('').trigger('change');
                $('#inventory_stock_store').val('').trigger('change');
                $('#inventory_stock_status').val('').trigger('change');
                table.ajax.reload();
            });
        });
    </script>
@endpush
