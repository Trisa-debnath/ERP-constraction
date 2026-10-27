@extends('admin.layouts.master')

@section('title', __('Departments'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Departments') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Departments') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Maintain HR departments and archive inactive master records safely.') }}</p>
            </div>
            @can('admin.departments.store')
                <x-button.create text="{{ __('Add Department') }}" :url="route('admin.departments.create')" />
            @endcan
        </div>

        <div class="table-filter-bar justify-between-wrap">
            <div class="table-search-box">
                <input id="departmentSearchInput" type="text" placeholder="{{ __('Search by code or name…') }}" class="custom-input">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="table-filter-group">
                <div class="table-filter-item">
                    <x-form.select2 name="department_status_filter" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected=""
                        inputId="department_status_filter" placeholder="{{ __('Filter by status') }}" col="" mb="mb-0" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[900px]', 'id' => 'DepartmentTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.departmentSearch = '';
        window.departmentStatus = '';

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['DepartmentTable'];

            document.getElementById('departmentSearchInput').addEventListener('input', function () {
                window.departmentSearch = this.value;
                table.ajax.reload();
            });

            $('#department_status_filter').on('change', function () {
                window.departmentStatus = $(this).val();
                table.ajax.reload();
            });
        });
    </script>
@endpush
