@extends('admin.layouts.master')

@section('title', __('Occupants'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Occupants') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Occupants') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Register staff, contractors, consultants, visitors, and vendors, then track where they stayed over time.') }}</p>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                @can('admin.occupancy.allocations.index')
                    <a href="{{ route('admin.occupancy.allocations.index') }}" class="h-11 px-6 rounded-full border border-[#0EA5E9] text-[#0EA5E9] inline-flex items-center">{{ __('Allocation List') }}</a>
                @endcan
                @can('admin.occupancy.occupants.store')
                    <x-button.create text="{{ __('Add Occupant') }}" :url="route('admin.occupancy.occupants.create')" />
                @endcan
            </div>
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative flex items-center">
                <input id="occupantSearchInput" type="text" placeholder="{{ __('Search by code, name, ID, phone, email, or company…') }}" class="custom-input w-full sm:w-auto sm:min-w-[320px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-full sm:w-[190px]">
                    <x-form.select2 name="occupant_type_filter" :options="collect(['' => __('All Types')])->merge($types)->toArray()" selected="" inputId="occupant_type_filter" placeholder="{{ __('Filter by type') }}" />
                </div>
                <div class="w-full sm:w-[190px]">
                    <x-form.select2 name="occupant_state_filter" :options="['active' => __('Active'), 'former' => __('Former'), 'unallocated' => __('Unallocated')]" selected="" inputId="occupant_state_filter" placeholder="{{ __('Filter by occupancy') }}" />
                </div>
                <div class="w-full sm:w-[200px]">
                    <x-form.select2 name="occupant_site_filter" :options="collect(['' => __('All Sites')])->merge($sites->pluck('site_name', 'id'))->toArray()" selected="" inputId="occupant_site_filter" placeholder="{{ __('Filter by site') }}" />
                </div>
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="occupant_status_filter" :options="collect(['' => __('All Record Statuses')])->merge($statuses)->toArray()" selected="" inputId="occupant_status_filter" placeholder="{{ __('Filter by record status') }}" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1200px]', 'id' => 'OccupantTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.occupantSearch = '';
        window.occupantType = '';
        window.occupantStatus = '';
        window.occupantSite = '';
        window.occupantOccupancyState = '';

        document.addEventListener('DOMContentLoaded', function() {
            const table = window.LaravelDataTables['OccupantTable'];

            document.getElementById('occupantSearchInput').addEventListener('input', function() {
                window.occupantSearch = this.value;
                table.ajax.reload();
            });

            $('#occupant_type_filter').on('change', function() {
                window.occupantType = $(this).val();
                table.ajax.reload();
            });

            $('#occupant_status_filter').on('change', function() {
                window.occupantStatus = $(this).val();
                table.ajax.reload();
            });

            $('#occupant_site_filter').on('change', function() {
                window.occupantSite = $(this).val();
                table.ajax.reload();
            });

            $('#occupant_state_filter').on('change', function() {
                window.occupantOccupancyState = $(this).val();
                table.ajax.reload();
            });
        });
    </script>
@endpush
