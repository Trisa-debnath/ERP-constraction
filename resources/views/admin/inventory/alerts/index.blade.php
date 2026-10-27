@extends('admin.layouts.master')

@section('title', __('Stock Alerts'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Stock Alerts') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Stock Alerts') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Low, out-of-stock, and excess alerts generated automatically from stock thresholds.') }}</p>
            </div>
        </div>

        <div class="table-filter-bar">
            <div class="table-filter-group table-filter-grid-mobile">
                <div class="table-filter-item">
                    <x-form.select2 name="inventory_alert_status" inputId="inventory_alert_status" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected="" placeholder="{{ __('Filter by status') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.select2 name="inventory_alert_type" inputId="inventory_alert_type" :options="collect(['' => __('All Types')])->merge($types)->toArray()" selected="" placeholder="{{ __('Filter by type') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.select2 name="inventory_alert_store" inputId="inventory_alert_store" :options="collect(['' => __('All Stores')])->merge($stores)->toArray()" selected="" placeholder="{{ __('Filter by store') }}" col="" mb="mb-0" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1220px]', 'id' => 'InventoryStockAlertsTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.inventoryAlertFilters = {
            status: @json(request('filter_status', '')),
            type: @json(request('filter_type', '')),
            store: @json(request('filter_store', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['InventoryStockAlertsTable'];

            if (!table) {
                return;
            }

            const resetButton = document.getElementById('inventory_alert_reset');

            $('#inventory_alert_status').on('change', function () {
                window.inventoryAlertFilters.status = $(this).val();
                table.ajax.reload();
            });

            $('#inventory_alert_type').on('change', function () {
                window.inventoryAlertFilters.type = $(this).val();
                table.ajax.reload();
            });

            $('#inventory_alert_store').on('change', function () {
                window.inventoryAlertFilters.store = $(this).val();
                table.ajax.reload();
            });

            resetButton?.addEventListener('click', function () {
                window.inventoryAlertFilters = { status: '', type: '', store: '' };
                $('#inventory_alert_status').val('').trigger('change');
                $('#inventory_alert_type').val('').trigger('change');
                $('#inventory_alert_store').val('').trigger('change');
                table.ajax.reload();
            });
        });
    </script>
@endpush
