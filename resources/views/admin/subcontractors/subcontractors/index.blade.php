@extends('admin.layouts.master')

@section('title', __('Subcontractors'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Subcontractors') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Subcontractors') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Register subcontractors, their PINs and contact details.') }}</p>
            </div>
            @can('admin.subcontractors.subcontractors.store')
                <x-button.create text="{{ __('Add Subcontractor') }}" :url="route('admin.subcontractors.subcontractors.create')" />
            @endcan
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative flex items-center">
                <input id="subcontractor_search" type="text" placeholder="{{ __('Search by name, code, PIN, or contact…') }}" class="custom-input w-full sm:w-auto sm:min-w-[280px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="subcontractor_type" inputId="subcontractor_type" :options="collect(['' => __('All Types')])->merge($types)->toArray()" selected="" placeholder="{{ __('Filter by type') }}" />
                </div>
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="subcontractor_status" inputId="subcontractor_status" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected="" placeholder="{{ __('Filter by status') }}" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[980px]', 'id' => 'SubcontractorsTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.subcontractorFilters = {
            search: @json(request('filter_search', '')),
            type: @json(request('filter_type', '')),
            status: @json(request('filter_status', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['SubcontractorsTable'];

            if (!table) {
                return;
            }

            const searchInput = document.getElementById('subcontractor_search');

            searchInput?.addEventListener('input', function () {
                window.subcontractorFilters.search = this.value;
                table.ajax.reload();
            });

            $('#subcontractor_type').on('change', function () {
                window.subcontractorFilters.type = $(this).val();
                table.ajax.reload();
            });

            $('#subcontractor_status').on('change', function () {
                window.subcontractorFilters.status = $(this).val();
                table.ajax.reload();
            });
        });
    </script>
@endpush
