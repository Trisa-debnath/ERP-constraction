@extends('admin.layouts.master')

@section('title', __('Maintenance Plans'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Maintenance Plans') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Maintenance Plans') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Manage recurring service plans, due thresholds, and reminder baselines for all accessible equipment.') }}</p>
            </div>
            @can('admin.equipment.maintenance-plans.store')
                <x-button.create text="{{ __('Create Maintenance Plan') }}" :url="route('admin.equipment.maintenance-plans.create')" />
            @endcan
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative flex items-center">
                <input id="equipment_maintenance_plan_search" type="text" value="{{ request('filter_search') }}" placeholder="{{ __('Search maintenance plans…') }}" class="custom-input w-full sm:w-auto sm:min-w-[280px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="equipment_maintenance_plan_site" inputId="equipment_maintenance_plan_site" :options="$sites" :selected="request('filter_site')" placeholder="{{ __('Filter by site') }}" />
                </div>
                <div class="w-full sm:w-[220px]">
                    <x-form.select2 name="equipment_maintenance_plan_equipment" inputId="equipment_maintenance_plan_equipment" :options="$equipmentOptions" :selected="request('filter_equipment')" placeholder="{{ __('Filter by equipment') }}" />
                </div>
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="equipment_maintenance_plan_trigger" inputId="equipment_maintenance_plan_trigger" :options="$triggerTypes" :selected="request('filter_trigger')" placeholder="{{ __('Filter by trigger') }}" />
                </div>
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="equipment_maintenance_plan_status" inputId="equipment_maintenance_plan_status" :options="$statusOptions" :selected="request('filter_status')" placeholder="{{ __('Filter by status') }}" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1100px] text-sm', 'id' => 'EquipmentMaintenancePlansTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.equipmentMaintenancePlanFilters = {
            search: @json(request('filter_search', '')),
            site: @json(request('filter_site', '')),
            equipment: @json(request('filter_equipment', '')),
            trigger: @json(request('filter_trigger', '')),
            status: @json(request('filter_status', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['EquipmentMaintenancePlansTable'];
            const searchInput = document.getElementById('equipment_maintenance_plan_search');

            if (!table) {
                return;
            }

            searchInput?.addEventListener('input', function () {
                window.equipmentMaintenancePlanFilters.search = this.value;
                table.ajax.reload();
            });

            ['site', 'equipment', 'trigger', 'status'].forEach(function (key) {
                $('#equipment_maintenance_plan_' + key).on('change', function () {
                    window.equipmentMaintenancePlanFilters[key] = $(this).val();
                    table.ajax.reload();
                });
            });
        });
    </script>
@endpush
