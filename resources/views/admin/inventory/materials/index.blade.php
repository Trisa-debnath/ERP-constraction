@extends('admin.layouts.master')

@section('title', __('Materials'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Materials') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Materials') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Maintain inventory items with consistent costing and thresholds.') }}</p>
            </div>
            @can('admin.inventory.materials.store')
                <x-button.create text="{{ __('Add Material') }}" :url="route('admin.inventory.materials.create')" />
            @endcan
        </div>

        <div class="table-filter-bar justify-between-wrap">
            <div class="table-search-box">
                <input id="inventory_material_search" type="text" placeholder="{{ __('Search by material name or code…') }}" class="custom-input">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="table-filter-group table-filter-grid-mobile">
                <div class="table-filter-item">
                    <x-form.select2 name="inventory_material_category" inputId="inventory_material_category" :options="collect(['' => __('All Categories')])->merge($categories)->toArray()" selected="" placeholder="{{ __('Filter by category') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.select2 name="inventory_material_status" inputId="inventory_material_status" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected="" placeholder="{{ __('Filter by status') }}" col="" mb="mb-0" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[960px]', 'id' => 'InventoryMaterialsTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.inventoryMaterialFilters = {
            search: @json(request('filter_search', '')),
            category: @json(request('filter_category', '')),
            status: @json(request('filter_status', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['InventoryMaterialsTable'];

            if (!table) {
                return;
            }

            const searchInput = document.getElementById('inventory_material_search');
            const resetButton = document.getElementById('inventory_material_reset');

            searchInput?.addEventListener('input', function () {
                window.inventoryMaterialFilters.search = this.value;
                table.ajax.reload();
            });

            $('#inventory_material_category').on('change', function () {
                window.inventoryMaterialFilters.category = $(this).val();
                table.ajax.reload();
            });

            $('#inventory_material_status').on('change', function () {
                window.inventoryMaterialFilters.status = $(this).val();
                table.ajax.reload();
            });

            resetButton?.addEventListener('click', function () {
                window.inventoryMaterialFilters = { search: '', category: '', status: '' };
                if (searchInput) {
                    searchInput.value = '';
                }
                $('#inventory_material_category').val('').trigger('change');
                $('#inventory_material_status').val('').trigger('change');
                table.ajax.reload();
            });
        });
    </script>
@endpush
