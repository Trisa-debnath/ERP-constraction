@extends('admin.layouts.master')

@section('title', __('Attendance Reports'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Attendance Reports') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Attendance Reports') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Review monthly attendance by employee with a day-by-day status view.') }}</p>
        </div>

        <form method="GET" action="{{ route('admin.attendance.reports.index') }}" class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="grid grid-cols-12 gap-6">
                <x-form.input
                    name="month"
                    label="{{ __('Month & Year') }}"
                    type="month"
                    :value="$filters['month'] ?? now()->format('Y-m')"
                />
                <x-form.select2
                    name="employee_id"
                    label="{{ __('Employee') }}"
                    :options="collect(['' => __('All Employees')])->merge($employees->mapWithKeys(fn ($employee) => [$employee->id => $employee->name . ' (' . $employee->employee_number . ')']))->toArray()"
                    :selected="$filters['employee_id'] ?? null"
                />
            </div>

            <div class="flex items-center justify-end gap-3 mt-4">
                <a href="{{ route('admin.attendance.reports.index') }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Reset') }}</a>
                <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center justify-center gap-2 text-sm">{{ __('Apply Filters') }}</button>
            </div>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4">
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-5"><p class="text-xs uppercase text-[#8D9BAD]">{{ __('Employees') }}</p><p class="text-2xl font-bold text-[#0F172A] mt-2">{{ $report['summary']['employees'] }}</p></div>
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-5"><p class="text-xs uppercase text-[#8D9BAD]">{{ __('Present') }}</p><p class="text-2xl font-bold text-[#16A34A] mt-2">{{ $report['summary']['present'] }}</p></div>
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-5"><p class="text-xs uppercase text-[#8D9BAD]">{{ __('Late') }}</p><p class="text-2xl font-bold text-[#D97706] mt-2">{{ $report['summary']['late'] }}</p></div>
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-5"><p class="text-xs uppercase text-[#8D9BAD]">{{ __('Absent') }}</p><p class="text-2xl font-bold text-[#DC2626] mt-2">{{ $report['summary']['absent'] }}</p></div>
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-5"><p class="text-xs uppercase text-[#8D9BAD]">{{ __('Selected Month') }}</p><p class="text-2xl font-bold text-[#0F172A] mt-2">{{ $report['month']->format('M Y') }}</p></div>
        </div>

        @include('admin.reports.partials.export-panel', [
            'reportType' => 'attendance',
            'filters' => $filters,
            'recentExports' => $recentExports,
        ])

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto attendance-report-table-wrap">
                {{ $dataTable->table(['class' => 'w-full min-w-[1280px]', 'id' => 'AttendanceReportTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .attendance-report-head {
            display: flex;
            min-width: 2rem;
            flex-direction: column;
            align-items: center;
            gap: 0.15rem;
            line-height: 1.1;
        }

        .attendance-report-day {
            color: #475569;
            font-size: 0.95rem;
            font-weight: 700;
        }

        .attendance-report-weekday {
            color: #94a3b8;
            font-size: 0.68rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .attendance-report-table-wrap table.dataTable thead th {
            vertical-align: middle;
            white-space: nowrap;
        }

        .attendance-report-table-wrap table.dataTable tbody td {
            vertical-align: middle;
        }
    </style>
@endpush

@push('scripts')
    {{ $dataTable->scripts() }}
@endpush
