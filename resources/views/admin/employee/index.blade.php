@extends('admin.layouts.master')

@section('title', __('Employees'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Employees') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Employees') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Manage employee profiles, login links, site assignment timelines, and archive state.') }}</p>
            </div>
            @can('admin.employees.store')
                <x-button.create text="{{ __('Add Employee') }}" :url="route('admin.employees.create')" />
            @endcan
        </div>

        <div class="table-filter-bar">
            <div class="table-search-box">
                <input id="employeeSearchInput" type="text" placeholder="{{ __('Search by employee number, name, email, or phone…') }}" class="custom-input">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="table-filter-group table-filter-grid-mobile">
                <div class="table-filter-item">
                    <x-form.select2 name="employee_department_filter" :options="collect(['' => __('All Departments')])->merge($departments->pluck('name', 'id'))->toArray()" selected=""
                        inputId="employee_department_filter" placeholder="{{ __('Filter by department') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.select2 name="employee_designation_filter" :options="collect(['' => __('All Designations')])->merge($designations->pluck('name', 'id'))->toArray()" selected=""
                        inputId="employee_designation_filter" placeholder="{{ __('Filter by designation') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.select2 name="employee_site_filter" :options="collect(['' => __('All Sites')])->merge($sites->pluck('site_name', 'id'))->toArray()" selected=""
                        inputId="employee_site_filter" placeholder="{{ __('Filter by site') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.select2 name="employee_status_filter" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected=""
                        inputId="employee_status_filter" placeholder="{{ __('Filter by status') }}" col="" mb="mb-0" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1200px]', 'id' => 'EmployeeTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.employeeSearch = '';
        window.employeeDepartment = '';
        window.employeeDesignation = '';
        window.employeeSite = '';
        window.employeeStatus = '';

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['EmployeeTable'];

            document.getElementById('employeeSearchInput').addEventListener('input', function () {
                window.employeeSearch = this.value;
                table.ajax.reload();
            });

            $('#employee_department_filter').on('change', function () {
                window.employeeDepartment = $(this).val();
                table.ajax.reload();
            });

            $('#employee_designation_filter').on('change', function () {
                window.employeeDesignation = $(this).val();
                table.ajax.reload();
            });

            $('#employee_site_filter').on('change', function () {
                window.employeeSite = $(this).val();
                table.ajax.reload();
            });

            $('#employee_status_filter').on('change', function () {
                window.employeeStatus = $(this).val();
                table.ajax.reload();
            });
        });
    </script>
@endpush
