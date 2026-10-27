@extends('admin.layouts.master')

@section('title', __('Occupancy Allocations'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Occupancy Allocations') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Occupancy Allocations') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Review current and past room or site allocations with quick filters for occupant, type, site, and date.') }}</p>
            </div>
            @can('admin.occupancy.allocations.store')
                <x-button.create text="{{ __('Add Allocation') }}" :url="route('admin.occupancy.allocations.create')" />
            @endcan
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative flex items-center">
                <input id="occupancyAllocationSearchInput" type="text" placeholder="{{ __('Search by occupant, code, site, area, phone, or remark…') }}" class="custom-input w-full sm:w-auto sm:min-w-[320px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="occupancy_allocation_type_filter" :options="collect(['' => __('All Types')])->merge($types)->toArray()" selected="" inputId="occupancy_allocation_type_filter" placeholder="{{ __('Filter by type') }}" />
                </div>
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="occupancy_allocation_status_filter" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected="" inputId="occupancy_allocation_status_filter" placeholder="{{ __('Filter by status') }}" />
                </div>
                <div class="w-full sm:w-[220px]">
                    <x-form.select2 name="occupancy_allocation_site_filter" :options="collect(['' => __('All Sites')])->merge($sites->pluck('site_name', 'id'))->toArray()" selected="" inputId="occupancy_allocation_site_filter" placeholder="{{ __('Filter by site') }}" />
                </div>
                <div class="w-full sm:w-[190px]">
                    <x-form.input name="occupancy_allocation_date_from" type="date" label="{{ __('From') }}" value="" inputId="occupancy_allocation_date_from" />
                </div>
                <div class="w-full sm:w-[190px]">
                    <x-form.input name="occupancy_allocation_date_to" type="date" label="{{ __('To') }}" value="" inputId="occupancy_allocation_date_to" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1550px]', 'id' => 'OccupancyAllocationTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.occupancyAllocationSearch = '';
        window.occupancyAllocationStatus = '';
        window.occupancyAllocationSite = '';
        window.occupancyAllocationType = '';
        window.occupancyAllocationDateFrom = '';
        window.occupancyAllocationDateTo = '';

        document.addEventListener('DOMContentLoaded', function() {
            const table = window.LaravelDataTables['OccupancyAllocationTable'];

            document.getElementById('occupancyAllocationSearchInput').addEventListener('input', function() {
                window.occupancyAllocationSearch = this.value;
                table.ajax.reload();
            });

            $('#occupancy_allocation_type_filter').on('change', function() {
                window.occupancyAllocationType = $(this).val();
                table.ajax.reload();
            });

            $('#occupancy_allocation_status_filter').on('change', function() {
                window.occupancyAllocationStatus = $(this).val();
                table.ajax.reload();
            });

            $('#occupancy_allocation_site_filter').on('change', function() {
                window.occupancyAllocationSite = $(this).val();
                table.ajax.reload();
            });

            document.getElementById('occupancy_allocation_date_from').addEventListener('change', function() {
                window.occupancyAllocationDateFrom = this.value;
                table.ajax.reload();
            });

            document.getElementById('occupancy_allocation_date_to').addEventListener('change', function() {
                window.occupancyAllocationDateTo = this.value;
                table.ajax.reload();
            });
        });
    </script>
@endpush
