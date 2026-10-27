@extends('admin.layouts.master')

@section('title', __('Site Assignments'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Equipment Register'), 'url' => route('admin.equipment.assets.index')]]" current="{{ __('Site Assignments') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        {{-- <div class="mb-6">
            @include('admin.equipment.partials.navigation')
        </div> --}}

        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Site Assignments') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Review every equipment-to-site handover, create new assignments, and jump back to the related equipment profile.') }}</p>
            </div>
            @can('admin.equipment.assets.assignments.store')
                <x-button.create text="{{ __('Create Assignment') }}" :url="route('admin.equipment.assets.assignments.create')" />
            @endcan
        </div>

        <div class="grid grid-cols-12 gap-4 bg-white rounded-2xl border border-[#E2E6EA] p-5 mb-6">
            <x-form.input name="equipment_assignment_search" inputId="equipment_assignment_search" label="{{ __('Search') }}" :value="request('filter_search')" placeholder="{{ __('Equipment name or code') }}" col="col-span-12 md:col-span-6 lg:col-span-4" mb="mb-0" />
            <x-form.select2 name="equipment_assignment_equipment" inputId="equipment_assignment_equipment" label="{{ __('Equipment') }}" :options="collect(['' => __('All Equipment')])->merge($equipmentOptions)->toArray()" :selected="request('filter_equipment')" col="col-span-12 md:col-span-6 lg:col-span-3" mb="mb-0" />
            <x-form.select2 name="equipment_assignment_site" inputId="equipment_assignment_site" label="{{ __('Site') }}" :options="collect(['' => __('All Sites')])->merge($sites)->toArray()" :selected="request('filter_site')" col="col-span-12 md:col-span-6 lg:col-span-3" mb="mb-0" />
            <x-form.select2 name="equipment_assignment_condition" inputId="equipment_assignment_condition" label="{{ __('Condition') }}" :options="collect(['' => __('All Conditions')])->merge($conditionStatuses)->toArray()" :selected="request('filter_condition')" col="col-span-12 md:col-span-6 lg:col-span-2" mb="mb-0" />
            <div class="col-span-12 flex items-center justify-end gap-3 mt-2">
                <button type="button" id="equipment_assignment_reset" class="h-11 px-5 rounded-full border border-[#E2E6EA] inline-flex items-center text-[#8D9BAD]">{{ __('Reset') }}</button>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1100px]', 'id' => 'EquipmentAssignmentsTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.equipmentAssignmentFilters = {
            search: @json(request('filter_search', '')),
            equipment: @json(request('filter_equipment', '')),
            site: @json(request('filter_site', '')),
            condition: @json(request('filter_condition', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['EquipmentAssignmentsTable'];
            const searchInput = document.getElementById('equipment_assignment_search');
            const resetButton = document.getElementById('equipment_assignment_reset');

            if (!table) {
                return;
            }

            searchInput?.addEventListener('input', function () {
                window.equipmentAssignmentFilters.search = this.value;
                table.ajax.reload();
            });

            ['equipment', 'site', 'condition'].forEach(function (key) {
                $('#equipment_assignment_' + key).on('change', function () {
                    window.equipmentAssignmentFilters[key] = $(this).val();
                    table.ajax.reload();
                });
            });

            resetButton?.addEventListener('click', function () {
                window.equipmentAssignmentFilters = {
                    search: '',
                    equipment: '',
                    site: '',
                    condition: '',
                };

                if (searchInput) {
                    searchInput.value = '';
                }

                $('#equipment_assignment_equipment').val('').trigger('change');
                $('#equipment_assignment_site').val('').trigger('change');
                $('#equipment_assignment_condition').val('').trigger('change');
                table.ajax.reload();
            });
        });
    </script>
@endpush
