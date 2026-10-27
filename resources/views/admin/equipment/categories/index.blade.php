@extends('admin.layouts.master')

@section('title', __('Equipment Categories'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Equipment Categories') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Equipment Categories') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Maintain the SRS equipment groups used across the master, assignments, and reporting views.') }}</p>
            </div>
            @can('admin.equipment.categories.store')
                <x-button.create text="{{ __('Add Category') }}" :url="route('admin.equipment.categories.create')" />
            @endcan
        </div>

        <div class="table-filter-bar justify-between-wrap">
            <div class="table-search-box">
                <input id="equipment_category_search" type="text" placeholder="{{ __('Search by name or code…') }}" class="custom-input">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="table-filter-group">
                <div class="table-filter-item">
                    <x-form.select2 name="equipment_category_status" inputId="equipment_category_status" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected="" placeholder="{{ __('Filter by status') }}" col="" mb="mb-0" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[820px]', 'id' => 'EquipmentCategoriesTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.equipmentCategoryFilters = {
            search: @json(request('filter_search', '')),
            status: @json(request('filter_status', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['EquipmentCategoriesTable'];
            const searchInput = document.getElementById('equipment_category_search');
            const resetButton = document.getElementById('equipment_category_reset');

            if (!table) {
                return;
            }

            searchInput?.addEventListener('input', function () {
                window.equipmentCategoryFilters.search = this.value;
                table.ajax.reload();
            });

            $('#equipment_category_status').on('change', function () {
                window.equipmentCategoryFilters.status = $(this).val();
                table.ajax.reload();
            });

            resetButton?.addEventListener('click', function () {
                window.equipmentCategoryFilters = { search: '', status: '' };
                if (searchInput) {
                    searchInput.value = '';
                }
                $('#equipment_category_status').val('').trigger('change');
                table.ajax.reload();
            });
        });
    </script>
@endpush
