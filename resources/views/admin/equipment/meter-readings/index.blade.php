@extends('admin.layouts.master')

@section('title', __('Equipment Meter Readings'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Equipment Register'), 'url' => route('admin.equipment.assets.index')]]" current="{{ __('Meter Readings') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        {{-- @include('admin.equipment.partials.navigation') --}}

        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4 mt-6">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Equipment Meter Readings') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Mileage and hour meter readings recorded for accessible equipment.') }}</p>
            </div>
            @can('admin.equipment.meter-readings.store')
                <x-button.create text="{{ __('Record Meter Reading') }}" :url="route('admin.equipment.meter-readings.create')" />
            @endcan
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative flex items-center">
                <input id="equipment_meter_reading_search" type="text" value="{{ request('filter_search') }}" placeholder="{{ __('Search equipment…') }}" class="custom-input w-full sm:w-auto sm:min-w-[280px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-full sm:w-[220px]">
                    <x-form.select2 name="equipment_meter_reading_equipment" inputId="equipment_meter_reading_equipment" :options="$equipmentOptions" :selected="request('filter_equipment')" placeholder="{{ __('Filter by equipment') }}" />
                </div>
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="equipment_meter_reading_site" inputId="equipment_meter_reading_site" :options="$sites" :selected="request('filter_site')" placeholder="{{ __('Filter by site') }}" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1100px] text-sm', 'id' => 'EquipmentMeterReadingsTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.equipmentMeterReadingFilters = {
            search: @json(request('filter_search', '')),
            equipment: @json(request('filter_equipment', '')),
            site: @json(request('filter_site', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['EquipmentMeterReadingsTable'];
            const searchInput = document.getElementById('equipment_meter_reading_search');

            if (!table) {
                return;
            }

            searchInput?.addEventListener('input', function () {
                window.equipmentMeterReadingFilters.search = this.value;
                table.ajax.reload();
            });

            ['equipment', 'site'].forEach(function (key) {
                $('#equipment_meter_reading_' + key).on('change', function () {
                    window.equipmentMeterReadingFilters[key] = $(this).val();
                    table.ajax.reload();
                });
            });
        });
    </script>
@endpush
