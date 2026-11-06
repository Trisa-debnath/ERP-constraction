@extends('admin.layouts.master')

@section('title', __('Progress Reports'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Progress Reports') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0F1B2D]">{{ __('Progress Reports') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Track preparation, submission, review, approval, returns, and revisions for site progress reporting.') }}</p>
            </div>
            @can('admin.progress-reports.store')
                <a href="{{ route('admin.progress-reports.create') }}"
                    class="inline-flex items-center justify-center rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2 text-xs font-semibold text-white shadow-xs">
                    {{ __('Create Progress Report') }}
                </a>
            @endcan
        </div>

        <form method="GET" class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="grid grid-cols-12 gap-4">
                <x-form.input name="search" label="{{ __('Search') }}" :value="$filters['search']" :placeholder="__('Report number, site, summary')" col="col-span-12 md:col-span-3" mb="mb-0" />
                <x-form.select2 name="site" label="{{ __('Site') }}" :options="$sites->pluck('site_name', 'id')->toArray()" :selected="$filters['site']" col="col-span-12 md:col-span-3" mb="mb-0" />
                <x-form.select2 name="period_type" label="{{ __('Period Type') }}" :options="$periodTypes" :selected="$filters['period_type']" col="col-span-12 md:col-span-2" mb="mb-0" />
                <x-form.select2 name="status" label="{{ __('Status') }}" :options="$statuses" :selected="$filters['status']" col="col-span-12 md:col-span-2" mb="mb-0" />
                <x-form.input name="month" type="month" label="{{ __('Month') }}" :value="$filters['month']" col="col-span-12 md:col-span-2" mb="mb-0" />
            </div>

            <div class="flex items-center justify-end gap-3 mt-4">
                <a href="{{ route('admin.progress-reports.index') }}" class="h-11 px-5 rounded-full border border-[#E2E6EA] inline-flex items-center text-[#64748B]">
                    {{ __('Reset') }}
                </a>
                <button type="submit" class="h-9 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-xs">
                    {{ __('Apply Filters') }}
                </button>
            </div>
        </form>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-800">{{ __('Report Register') }}</h3>
                <span class="text-xs text-slate-500 font-medium">{{ __('Auto-synced with site records') }}</span>
            </div>

            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1100px]', 'id' => 'ProgressReportTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        window.progressReportFilters = @json($filters);
    </script>
    {{ $dataTable->scripts() }}
@endpush
