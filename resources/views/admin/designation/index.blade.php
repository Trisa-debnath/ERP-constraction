@extends('admin.layouts.master')

@section('title', __('Designations'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Designations') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Designations') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Track role titles by department for employees and assignment history.') }}</p>
            </div>
            @can('admin.designations.store')
                <x-button.create text="{{ __('Add Designation') }}" :url="route('admin.designations.create')" />
            @endcan
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative flex items-center">
                <input id="designationSearchInput" type="text" placeholder="{{ __('Search by code or name…') }}" class="custom-input w-full sm:w-auto sm:min-w-[255px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-full sm:w-[220px]">
                    <x-form.select2 name="designation_department_filter" :options="collect(['' => __('All Departments')])->merge($departments->pluck('name', 'id'))->toArray()" selected=""
                        inputId="designation_department_filter" placeholder="{{ __('Filter by department') }}" />
                </div>
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="designation_status_filter" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected=""
                        inputId="designation_status_filter" placeholder="{{ __('Filter by status') }}" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1000px]', 'id' => 'DesignationTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.designationSearch = '';
        window.designationStatus = '';
        window.designationDepartment = '';

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['DesignationTable'];

            document.getElementById('designationSearchInput').addEventListener('input', function () {
                window.designationSearch = this.value;
                table.ajax.reload();
            });

            $('#designation_status_filter').on('change', function () {
                window.designationStatus = $(this).val();
                table.ajax.reload();
            });

            $('#designation_department_filter').on('change', function () {
                window.designationDepartment = $(this).val();
                table.ajax.reload();
            });
        });
    </script>
@endpush
