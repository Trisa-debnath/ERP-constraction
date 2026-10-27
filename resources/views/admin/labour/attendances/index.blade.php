@extends('admin.layouts.master')

@section('title', __('Labour Attendance'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Labour Attendance') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Labour Attendance') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Daily attendance feeds the Saturday–Friday weekly payroll.') }}</p>
            </div>
            @can('admin.labour.attendances.store')
                <x-button.create text="{{ __('Record Attendance') }}" :url="route('admin.labour.attendances.create')" />
            @endcan
        </div>

        <div class="table-filter-bar">
            <div class="table-search-box">
                <input id="labour_attendance_search" type="text" placeholder="{{ __('Search by labourer…') }}" class="custom-input">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[900px]', 'id' => 'LabourAttendanceTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.labourAttendanceFilters = { search: @json(request('filter_search', '')) };
        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['LabourAttendanceTable'];
            if (!table) return;
            document.getElementById('labour_attendance_search')?.addEventListener('input', function () {
                window.labourAttendanceFilters.search = this.value;
                table.ajax.reload();
            });
        });
    </script>
@endpush
