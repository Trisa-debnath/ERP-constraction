@extends('admin.layouts.master')

@section('title', __('Purchase Reorders'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Purchase Reorders') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Purchase Reorders') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Track reorder demand from alert through authorization, purchasing, and closure.') }}</p>
            </div>
            @can('admin.purchasing.reorders.store')
                <x-button.create text="{{ __('New Reorder') }}" :url="route('admin.purchasing.reorders.create')" />
            @endcan
        </div>

        <div class="table-filter-bar justify-between-wrap">
            <div class="table-search-box">
                <input id="purchase_reorder_search" type="text" placeholder="{{ __('Search reorders…') }}" class="custom-input">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="table-filter-group table-filter-grid-mobile">
                <div class="table-filter-item">
                    <x-form.select2 name="purchase_reorder_site" inputId="purchase_reorder_site" :options="collect(['' => __('All Sites')])->merge($sites)->toArray()" selected="" placeholder="{{ __('Filter by site') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.select2 name="purchase_reorder_status" inputId="purchase_reorder_status" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected="" placeholder="{{ __('Filter by status') }}" col="" mb="mb-0" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1200px]', 'id' => 'PurchaseReordersTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.purchaseReorderFilters = {
            site: @json(request('filter_site', '')),
            status: @json(request('filter_status', '')),
            search: @json(request('filter_search', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['PurchaseReordersTable'];
            const searchInput = document.getElementById('purchase_reorder_search');
            const resetButton = document.getElementById('purchase_reorder_reset');

            if (!table) {
                return;
            }

            $('#purchase_reorder_site').on('change', function () {
                window.purchaseReorderFilters.site = $(this).val();
                table.ajax.reload();
            });

            $('#purchase_reorder_status').on('change', function () {
                window.purchaseReorderFilters.status = $(this).val();
                table.ajax.reload();
            });

            searchInput?.addEventListener('input', function () {
                window.purchaseReorderFilters.search = this.value;
                table.ajax.reload();
            });

            resetButton?.addEventListener('click', function () {
                window.purchaseReorderFilters = { site: '', status: '', search: '' };
                $('#purchase_reorder_site').val('').trigger('change');
                $('#purchase_reorder_status').val('').trigger('change');
                if (searchInput) {
                    searchInput.value = '';
                }
                table.ajax.reload();
            });
        });
    </script>
@endpush
