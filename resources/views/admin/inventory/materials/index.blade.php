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

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative flex items-center">
                <input id="inventory_material_search" type="text" placeholder="{{ __('Search by material name or code…') }}" class="custom-input w-full sm:w-auto sm:min-w-[280px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-full sm:w-[200px]">
                    <x-form.select2 name="inventory_material_category" inputId="inventory_material_category" :options="collect(['' => __('All Categories')])->merge($categories)->toArray()" selected="" placeholder="{{ __('Filter by category') }}" />
                </div>
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="inventory_material_status" inputId="inventory_material_status" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected="" placeholder="{{ __('Filter by status') }}" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1050px]', 'id' => 'InventoryMaterialsTable']) }}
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
