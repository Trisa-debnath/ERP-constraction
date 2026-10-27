@extends('admin.layouts.master')

@section('title', __('Attendance Records'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Attendance Records') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Attendance Records') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Track site attendance, corrections, working minutes, overtime, and capture sources in one ledger.') }}</p>
            </div>
            @can('admin.attendance.records.store')
                <x-button.create text="{{ __('Add Attendance') }}" :url="route('admin.attendance.records.create')" />
            @endcan
        </div>

        <div class="table-filter-bar">
            <div class="table-search-box">
                <input id="attendanceSearchInput" type="text" placeholder="{{ __('Search by employee or site…') }}" class="custom-input">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="table-filter-group table-filter-grid-mobile">
                <div class="table-filter-item">
                    <x-form.select2 name="attendance_site_filter" :options="collect(['' => __('All Sites')])->merge($sites->pluck('site_name', 'id'))->toArray()" selected="" inputId="attendance_site_filter" placeholder="{{ __('Filter by site') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.select2 name="attendance_employee_filter" :options="collect(['' => __('All Employees')])->merge($employees->pluck('name', 'id'))->toArray()" selected="" inputId="attendance_employee_filter" placeholder="{{ __('Filter by employee') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.select2 name="attendance_shift_filter" :options="collect(['' => __('All Shifts')])->merge($shifts->pluck('name', 'id'))->toArray()" selected="" inputId="attendance_shift_filter" placeholder="{{ __('Filter by shift') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.select2 name="attendance_status_filter" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected="" inputId="attendance_status_filter" placeholder="{{ __('Filter by status') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.select2 name="attendance_source_filter" :options="collect(['' => __('All Sources')])->merge($sources)->toArray()" selected="" inputId="attendance_source_filter" placeholder="{{ __('Filter by source') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.input name="attendance_date_from_filter" inputId="attendance_date_from_filter" type="date" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.input name="attendance_date_to_filter" inputId="attendance_date_to_filter" type="date" col="" mb="mb-0" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1300px]', 'id' => 'AttendanceRecordTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.attendanceSearch = '';
        window.attendanceSite = '';
        window.attendanceEmployee = '';
        window.attendanceShift = '';
        window.attendanceStatus = '';
        window.attendanceSource = '';
        window.attendanceDateFrom = '';
        window.attendanceDateTo = '';

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['AttendanceRecordTable'];

            document.getElementById('attendanceSearchInput').addEventListener('input', function () {
                window.attendanceSearch = this.value;
                table.ajax.reload();
            });

            $('#attendance_site_filter').on('change', function () {
                window.attendanceSite = $(this).val();
                table.ajax.reload();
            });
            $('#attendance_employee_filter').on('change', function () {
                window.attendanceEmployee = $(this).val();
                table.ajax.reload();
            });
            $('#attendance_shift_filter').on('change', function () {
                window.attendanceShift = $(this).val();
                table.ajax.reload();
            });
            $('#attendance_status_filter').on('change', function () {
                window.attendanceStatus = $(this).val();
                table.ajax.reload();
            });
            $('#attendance_source_filter').on('change', function () {
                window.attendanceSource = $(this).val();
                table.ajax.reload();
            });
            document.getElementById('attendance_date_from_filter').addEventListener('change', function () {
                window.attendanceDateFrom = this.value;
                table.ajax.reload();
            });
            document.getElementById('attendance_date_to_filter').addEventListener('change', function () {
                window.attendanceDateTo = this.value;
                table.ajax.reload();
            });
        });
    </script>
@endpush
