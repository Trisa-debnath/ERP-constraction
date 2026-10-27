@extends('admin.layouts.master')

@section('title', __('Equipment Register'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Equipment Register') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        {{-- <div class="mb-6">
            @include('admin.equipment.partials.navigation')
        </div> --}}

        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Equipment Register') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Track equipment identity, category, ownership, current site, working status, and linked documents.') }}</p>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                @can('admin.equipment.categories.index')
                    <a href="{{ route('admin.equipment.categories.index') }}" class="h-11 px-5 rounded-full border border-[#E2E6EA] inline-flex items-center text-[#475467]">{{ __('Categories') }}</a>
                @endcan
                @can('admin.equipment.assets.store')
                    <x-button.create text="{{ __('Add Equipment') }}" :url="route('admin.equipment.assets.create')" />
                @endcan
            </div>
        </div>

        <div class="grid grid-cols-12 gap-4 bg-white rounded-2xl border border-[#E2E6EA] p-5 mb-4">
            <x-form.input name="equipment_asset_search" inputId="equipment_asset_search" label="{{ __('Search') }}" :value="request('filter_search')" placeholder="Code, name, serial, registration" col="col-span-12 md:col-span-6 lg:col-span-4" mb="mb-0" />
            <x-form.select2 name="equipment_asset_category" inputId="equipment_asset_category" label="{{ __('Category') }}" :options="collect(['' => __('All Categories')])->merge($categories)->toArray()" :selected="request('filter_category')" col="col-span-12 md:col-span-6 lg:col-span-4" mb="mb-0" />
            <x-form.select2 name="equipment_asset_site" inputId="equipment_asset_site" label="{{ __('Site') }}" :options="collect(['' => __('All Sites')])->merge($sites)->toArray()" :selected="request('filter_site')" col="col-span-12 md:col-span-6 lg:col-span-4" mb="mb-0" />
            <x-form.select2 name="equipment_asset_working_status" inputId="equipment_asset_working_status" label="{{ __('Working Status') }}" :options="collect(['' => __('All Statuses')])->merge($equipmentStatuses)->toArray()" :selected="request('filter_working_status')" col="col-span-12 md:col-span-6 lg:col-span-4" mb="mb-0" />
            <x-form.select2 name="equipment_asset_ownership_type" inputId="equipment_asset_ownership_type" label="{{ __('Ownership') }}" :options="collect(['' => __('All Ownership')])->merge($ownershipTypes)->toArray()" :selected="request('filter_ownership_type')" col="col-span-12 md:col-span-6 lg:col-span-4" mb="mb-0" />
            <x-form.select2 name="equipment_asset_status" inputId="equipment_asset_status" label="{{ __('Record Status') }}" :options="collect(['' => __('All Records')])->merge($recordStatuses)->toArray()" :selected="request('filter_status')" col="col-span-12 md:col-span-6 lg:col-span-4" mb="mb-0" />
            <div class="col-span-12 flex items-center justify-end gap-3 mt-2">
                <button type="button" id="equipment_asset_reset" class="h-11 px-5 rounded-full border border-[#E2E6EA] inline-flex items-center text-[#8D9BAD]">{{ __('Reset') }}</button>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1100px]', 'id' => 'EquipmentAssetsTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.equipmentAssetFilters = {
            search: @json(request('filter_search', '')),
            category: @json(request('filter_category', '')),
            site: @json(request('filter_site', '')),
            working_status: @json(request('filter_working_status', '')),
            ownership_type: @json(request('filter_ownership_type', '')),
            status: @json(request('filter_status', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['EquipmentAssetsTable'];
            const searchInput = document.getElementById('equipment_asset_search');
            const resetButton = document.getElementById('equipment_asset_reset');

            if (!table) {
                return;
            }

            searchInput?.addEventListener('input', function () {
                window.equipmentAssetFilters.search = this.value;
                table.ajax.reload();
            });

            ['category', 'site', 'working_status', 'ownership_type', 'status'].forEach(function (key) {
                $('#equipment_asset_' + key).on('change', function () {
                    window.equipmentAssetFilters[key] = $(this).val();
                    table.ajax.reload();
                });
            });

            resetButton?.addEventListener('click', function () {
                window.equipmentAssetFilters = {
                    search: '',
                    category: '',
                    site: '',
                    working_status: '',
                    ownership_type: '',
                    status: '',
                };

                if (searchInput) {
                    searchInput.value = '';
                }

                $('#equipment_asset_category').val('').trigger('change');
                $('#equipment_asset_site').val('').trigger('change');
                $('#equipment_asset_working_status').val('').trigger('change');
                $('#equipment_asset_ownership_type').val('').trigger('change');
                $('#equipment_asset_status').val('').trigger('change');
                table.ajax.reload();
            });
        });
    </script>
@endpush
