@extends('admin.layouts.master')

@section('title', __('Inventory Ledger'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Inventory Ledger') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Inventory Ledger') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Every stock mutation is captured here with before/after balances.') }}</p>
            </div>
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative flex items-center">
                <input id="inventory_transaction_search" type="text" placeholder="{{ __('Search by transaction number or material…') }}" class="custom-input w-full sm:w-auto sm:min-w-[300px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-full sm:w-[160px]">
                    <x-form.select2 name="inventory_transaction_site" inputId="inventory_transaction_site" :options="collect(['' => __('All Sites')])->merge($sites)->toArray()" selected="" placeholder="{{ __('Site') }}" />
                </div>
                <div class="w-full sm:w-[160px]">
                    <x-form.select2 name="inventory_transaction_store" inputId="inventory_transaction_store" :options="collect(['' => __('All Stores')])->merge($stores)->toArray()" selected="" placeholder="{{ __('Store') }}" />
                </div>
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="inventory_transaction_material" inputId="inventory_transaction_material" :options="collect(['' => __('All Materials')])->merge($materials)->toArray()" selected="" placeholder="{{ __('Material') }}" />
                </div>
                <div class="w-full sm:w-[160px]">
                    <x-form.select2 name="inventory_transaction_type" inputId="inventory_transaction_type" :options="collect(['' => __('All Types')])->merge($types)->toArray()" selected="" placeholder="{{ __('Type') }}" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1360px]', 'id' => 'InventoryTransactionsTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.inventoryTransactionFilters = {
            search: @json(request('filter_search', '')),
            site: @json(request('filter_site', '')),
            store: @json(request('filter_store', '')),
            material: @json(request('filter_material', '')),
            type: @json(request('filter_type', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['InventoryTransactionsTable'];

            if (!table) {
                return;
            }

            const searchInput = document.getElementById('inventory_transaction_search');
            const resetButton = document.getElementById('inventory_transaction_reset');

            searchInput?.addEventListener('input', function () {
                window.inventoryTransactionFilters.search = this.value;
                table.ajax.reload();
            });

            $('#inventory_transaction_site').on('change', function () {
                window.inventoryTransactionFilters.site = $(this).val();
                table.ajax.reload();
            });

            $('#inventory_transaction_store').on('change', function () {
                window.inventoryTransactionFilters.store = $(this).val();
                table.ajax.reload();
            });

            $('#inventory_transaction_material').on('change', function () {
                window.inventoryTransactionFilters.material = $(this).val();
                table.ajax.reload();
            });

            $('#inventory_transaction_type').on('change', function () {
                window.inventoryTransactionFilters.type = $(this).val();
                table.ajax.reload();
            });

            resetButton?.addEventListener('click', function () {
                window.inventoryTransactionFilters = { search: '', site: '', store: '', material: '', type: '' };
                if (searchInput) {
                    searchInput.value = '';
                }
                $('#inventory_transaction_site').val('').trigger('change');
                $('#inventory_transaction_store').val('').trigger('change');
                $('#inventory_transaction_material').val('').trigger('change');
                $('#inventory_transaction_type').val('').trigger('change');
                table.ajax.reload();
            });
        });
    </script>
@endpush
