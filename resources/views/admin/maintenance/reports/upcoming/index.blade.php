@extends('admin.layouts.master')

@section('title', __('Upcoming Maintenance Report'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Maintenance Reports')]]" current="{{ __('Upcoming Maintenance Report') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">

        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Upcoming Maintenance Report') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Scheduled and overdue maintenance from plans and service records. Highlighted for urgency.') }}</p>
            </div>
            @can('admin.maintenance.reports.upcoming.print')
            <a href="{{ route('admin.maintenance.reports.upcoming.print', $filters) }}" target="_blank"
               class="h-9 px-4 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-blue-600 hover:border-blue-300 inline-flex items-center gap-1.5 text-xs font-medium transition">
                {{ __('Print') }}
            </a>
            @endcan
        </div>

        <form method="GET" action="{{ route('admin.maintenance.reports.upcoming.index') }}" class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="grid grid-cols-12 gap-6">
                <x-form.select2 name="site_id" label="{{ __('Site') }}" :options="$sites->pluck('site_name', 'id')->all()" :selected="$filters['site_id'] ?? null" mb="mb-0" />
                <x-form.select2 name="equipment_id" label="{{ __('Equipment') }}" :options="$equipmentOptions" :selected="$filters['equipment_id'] ?? null" mb="mb-0" />
            </div>
            <div class="flex items-center justify-end gap-3 mt-4">
                <a href="{{ route('admin.maintenance.reports.upcoming.index') }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Reset') }}</a>
                <button type="submit" class="h-9 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center justify-center text-xs">{{ __('Apply Filters') }}</button>
            </div>
        </form>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            @foreach ([
                ['label' => __('Total Scheduled'),  'value' => $summary['total'],          'color' => 'text-[#0F172A]'],
                ['label' => __('Overdue'),           'value' => $summary['overdue'],        'color' => 'text-[#B91C1C]'],
                ['label' => __('Due This Week'),     'value' => $summary['due_this_week'],  'color' => 'text-[#92400E]'],
                ['label' => __('Due This Month'),    'value' => $summary['due_this_month'], 'color' => 'text-[#1D4ED8]'],
            ] as $card)
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-5">
                    <p class="text-xs uppercase tracking-wide text-[#8D9BAD]">{{ $card['label'] }}</p>
                    <p class="text-2xl font-bold mt-2 {{ $card['color'] }}">{{ $card['value'] }}</p>
                </div>
            @endforeach
        </div>

        @include('admin.reports.partials.export-panel', [
            'reportType'    => 'maintenance_upcoming',
            'filters'       => $filters,
            'recentExports' => $recentExports,
        ])

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Upcoming Maintenance Schedule') }}</h2>
            <div class="dashboard-table-shell overflow-hidden rounded-xl border border-[#E2E6EA]">
                <div class="overflow-x-auto">
                    {{ $dataTable->table(['class' => 'w-full min-w-[800px] text-sm']) }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
@endpush
