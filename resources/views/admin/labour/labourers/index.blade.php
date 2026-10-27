@extends('admin.layouts.master')

@section('title', __('Casual Labour'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Casual Labour') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Casual Labour') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Register casual workers, their PINs, skill and daily rate.') }}</p>
            </div>
            @can('admin.labour.labourers.store')
                <x-button.create text="{{ __('Add Labourer') }}" :url="route('admin.labour.labourers.create')" />
            @endcan
        </div>

        <div class="table-filter-bar justify-between-wrap">
            <div class="table-search-box">
                <input id="labour_search" type="text" placeholder="{{ __('Search by name, code, ID or PIN…') }}" class="custom-input">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="table-filter-group table-filter-grid-mobile">
                <div class="table-filter-item">
                    <x-form.select2 name="labour_skill" inputId="labour_skill" :options="collect(['' => __('All Skills')])->merge($skillTypes)->toArray()" selected="" placeholder="{{ __('Filter by skill') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.select2 name="labour_status" inputId="labour_status" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected="" placeholder="{{ __('Filter by status') }}" col="" mb="mb-0" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1000px]', 'id' => 'LabourersTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.labourFilters = {
            search: @json(request('filter_search', '')),
            skill: @json(request('filter_skill', '')),
            status: @json(request('filter_status', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['LabourersTable'];

            if (!table) {
                return;
            }

            const searchInput = document.getElementById('labour_search');

            searchInput?.addEventListener('input', function () {
                window.labourFilters.search = this.value;
                table.ajax.reload();
            });

            $('#labour_skill').on('change', function () {
                window.labourFilters.skill = $(this).val();
                table.ajax.reload();
            });

            $('#labour_status').on('change', function () {
                window.labourFilters.status = $(this).val();
                table.ajax.reload();
            });
        });
    </script>
@endpush
