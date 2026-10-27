@extends('admin.layouts.master')

@section('title', __('Material Categories'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Material Categories') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Material Categories') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Group materials for reporting, reorder rules, and clean stock master data.') }}</p>
            </div>
            @can('admin.inventory.categories.store')
                <x-button.create text="{{ __('Add Category') }}" :url="route('admin.inventory.categories.create')" />
            @endcan
        </div>

        <div class="table-filter-bar justify-between-wrap">
            <div class="table-search-box">
                <input id="inventory_category_search" type="text" placeholder="{{ __('Search by name or code…') }}" class="custom-input">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="table-filter-group">
                <div class="table-filter-item">
                    <x-form.select2 name="inventory_category_status" inputId="inventory_category_status" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected="" placeholder="{{ __('Filter by status') }}" col="" mb="mb-0" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[820px]', 'id' => 'InventoryCategoriesTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.inventoryCategoryFilters = {
            search: @json(request('filter_search', '')),
            status: @json(request('filter_status', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['InventoryCategoriesTable'];

            if (!table) {
                return;
            }

            const searchInput = document.getElementById('inventory_category_search');
            const resetButton = document.getElementById('inventory_category_reset');

            searchInput?.addEventListener('input', function () {
                window.inventoryCategoryFilters.search = this.value;
                table.ajax.reload();
            });

            $('#inventory_category_status').on('change', function () {
                window.inventoryCategoryFilters.status = $(this).val();
                table.ajax.reload();
            });

            resetButton?.addEventListener('click', function () {
                window.inventoryCategoryFilters = { search: '', status: '' };
                if (searchInput) {
                    searchInput.value = '';
                }
                $('#inventory_category_status').val('').trigger('change');
                table.ajax.reload();
            });
        });
    </script>
@endpush
