@extends('admin.layouts.master')

@section('title', __('Weekly Payroll'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Weekly Payroll') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Weekly Payroll') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Saturday–Friday wage runs generated from attendance.') }}</p>
            </div>
            @can('admin.labour.payrolls.store')
                <x-button.create text="{{ __('Generate Payroll') }}" :url="route('admin.labour.payrolls.create')" />
            @endcan
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="relative flex items-center">
                <input id="labour_payroll_search" type="text" placeholder="{{ __('Search by payroll # or site…') }}" class="custom-input w-full sm:w-auto sm:min-w-[280px] !m-0">
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[900px]', 'id' => 'LabourPayrollTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.labourPayrollFilters = { search: @json(request('filter_search', '')) };
        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['LabourPayrollTable'];
            if (!table) return;
            document.getElementById('labour_payroll_search')?.addEventListener('input', function () {
                window.labourPayrollFilters.search = this.value;
                table.ajax.reload();
            });
        });
    </script>
@endpush
