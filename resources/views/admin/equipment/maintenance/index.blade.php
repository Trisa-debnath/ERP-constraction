@extends('admin.layouts.master')

@section('title', __('Equipment Maintenance'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Equipment Maintenance') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Equipment Maintenance') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Track service plans, approvals, work progress, costs, and next-service obligations for every asset.') }}</p>
            </div>
            @can('admin.equipment.maintenance.store')
                <x-button.create text="{{ __('Create Maintenance Record') }}" :url="route('admin.equipment.maintenance.create')" />
            @endcan
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative flex items-center">
                <input id="equipment_maintenance_search" type="text" placeholder="{{ __('Search maintenance records…') }}" class="custom-input w-full sm:w-auto sm:min-w-[280px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="equipment_maintenance_status" inputId="equipment_maintenance_status" :options="$statuses" selected="" placeholder="{{ __('Filter by status') }}" />
                </div>
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="equipment_maintenance_site" inputId="equipment_maintenance_site" :options="$sites" selected="" placeholder="{{ __('Filter by site') }}" />
                </div>
                <div class="w-full sm:w-[200px]">
                    <x-form.select2 name="equipment_maintenance_equipment" inputId="equipment_maintenance_equipment" :options="$equipmentOptions" selected="" placeholder="{{ __('Filter by equipment') }}" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1000px] text-sm', 'id' => 'EquipmentMaintenanceTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.equipmentMaintenanceFilters = {
            search: @json(request('filter_search', '')),
            status: @json(request('filter_status', '')),
            site: @json(request('filter_site', '')),
            equipment: @json(request('filter_equipment', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['EquipmentMaintenanceTable'];
            const searchInput = document.getElementById('equipment_maintenance_search');
            const resetButton = document.getElementById('equipment_maintenance_reset');

            if (!table) {
                return;
            }

            searchInput?.addEventListener('input', function () {
                window.equipmentMaintenanceFilters.search = this.value;
                table.ajax.reload();
            });

            $('#equipment_maintenance_status').on('change', function () {
                window.equipmentMaintenanceFilters.status = $(this).val();
                table.ajax.reload();
            });

            $('#equipment_maintenance_site').on('change', function () {
                window.equipmentMaintenanceFilters.site = $(this).val();
                table.ajax.reload();
            });

            $('#equipment_maintenance_equipment').on('change', function () {
                window.equipmentMaintenanceFilters.equipment = $(this).val();
                table.ajax.reload();
            });

            resetButton?.addEventListener('click', function () {
                window.equipmentMaintenanceFilters = { search: '', status: '', site: '', equipment: '' };
                if (searchInput) {
                    searchInput.value = '';
                }
                $('#equipment_maintenance_status').val('').trigger('change');
                $('#equipment_maintenance_site').val('').trigger('change');
                $('#equipment_maintenance_equipment').val('').trigger('change');
                table.ajax.reload();
            });
        });
    </script>
@endpush
