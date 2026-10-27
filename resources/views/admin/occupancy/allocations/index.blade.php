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

        <div class="table-filter-bar">
            <div class="table-search-box">
                <input id="occupancyAllocationSearchInput" type="text" placeholder="{{ __('Search by occupant, code, site, area, phone, or remark…') }}" class="custom-input">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="table-filter-group table-filter-grid-mobile">
                <div class="table-filter-item">
                    <x-form.select2 name="occupancy_allocation_type_filter" :options="collect(['' => __('All Types')])->merge($types)->toArray()" selected="" inputId="occupancy_allocation_type_filter" placeholder="{{ __('Filter by type') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.select2 name="occupancy_allocation_status_filter" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected="" inputId="occupancy_allocation_status_filter" placeholder="{{ __('Filter by status') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.select2 name="occupancy_allocation_site_filter" :options="collect(['' => __('All Sites')])->merge($sites->pluck('site_name', 'id'))->toArray()" selected="" inputId="occupancy_allocation_site_filter" placeholder="{{ __('Filter by site') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.input name="occupancy_allocation_date_from" type="date" value="" inputId="occupancy_allocation_date_from" placeholder="{{ __('Date From') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.input name="occupancy_allocation_date_to" type="date" value="" inputId="occupancy_allocation_date_to" placeholder="{{ __('Date To') }}" col="" mb="mb-0" />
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
