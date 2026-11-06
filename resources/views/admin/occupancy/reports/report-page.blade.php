@extends('admin.layouts.master')

@section('title', __($report['title']))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Occupancy Reports')]]" current="{{ __($report['title']) }}" />
@endpush

@php
    $showReleasedFilters = $report['type'] === \App\Modules\Occupancy\Services\OccupancyReportService::ALLOCATION_HISTORY;
    $printPermission = 'admin.occupancy.reports.' . str_replace('_', '-', $report['type']) . '.print';
@endphp

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __($report['pageTitle']) }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __($report['description']) }}</p>
            </div>
            <div class="flex items-center gap-3">
                @can($printPermission)
                    <a href="{{ $report['printRoute'] }}?{{ http_build_query(array_filter($filters, fn ($value) => filled($value))) }}" target="_blank" class="h-11 px-5 rounded-full border border-[#E2E6EA] text-[#475467] inline-flex items-center">{{ __('Print') }}</a>
                @endcan
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-3">
            <div class="flex gap-2 flex-wrap">
                @foreach ($reportNav as $navItem)
                    <a href="{{ $navItem['route'] }}"
                        class="px-4 py-2 rounded-full text-sm {{ $report['type'] === $navItem['key'] ? 'bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]' : 'bg-[#F8FAFC] text-[#475467] border border-[#E2E8F0]' }}">
                        {{ $navItem['label'] }}
                    </a>
                @endforeach
            </div>
        </div>

        <form method="GET" action="{{ $report['route'] }}" class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="grid grid-cols-12 gap-6">
                <x-form.select2 name="site_id" label="{{ __('Site') }}" :options="$filterOptions['sites']->pluck('site_name', 'id')->toArray()" :selected="$filters['site_id'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                <x-form.select2 name="occupant_type" label="{{ __('Occupant Type') }}" :options="$filterOptions['occupantTypes']" :selected="$filters['occupant_type'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                @if ($showReleasedFilters)
                    <x-form.select2 name="allocation_status" label="{{ __('Allocation Status') }}" :options="$filterOptions['allocationStatuses']" :selected="$filters['allocation_status'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                @else
                    <x-form.select2 name="occupant_status" label="{{ __('Occupant Status') }}" :options="$filterOptions['occupantStatuses']" :selected="$filters['occupant_status'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                @endif
                <x-form.input name="date_from" label="{{ __('Date From') }}" type="date" :value="$filters['date_from'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                <x-form.input name="date_to" label="{{ __('Date To') }}" type="date" :value="$filters['date_to'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                @if ($showReleasedFilters)
                    <x-form.input name="released_from" label="{{ __('Released From') }}" type="date" :value="$filters['released_from'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                    <x-form.input name="released_to" label="{{ __('Released To') }}" type="date" :value="$filters['released_to'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                @endif
                <x-form.input name="search" label="{{ __('Search') }}" type="text" :value="$filters['search'] ?? null" placeholder="{{ __('Search occupant, site, project, area, or user') }}" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
            </div>
            <div class="flex items-center justify-end gap-3 mt-4">
                <a href="{{ $report['route'] }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Reset') }}</a>
                <button type="submit" class="h-9 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center justify-center text-xs">{{ __('Apply Filters') }}</button>
            </div>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
            @foreach ($summaryCards as $card)
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-5">
                    <p class="text-xs uppercase text-[#8D9BAD]">{{ __($card['label']) }}</p>
                    <p class="text-2xl font-bold text-[#0F172A] mt-2">{{ $card['value'] }}</p>
                </div>
            @endforeach
        </div>

        @include('admin.reports.partials.export-panel', [
            'reportType' => $report['exportKey'],
            'filters' => $filters,
            'recentExports' => $recentExports,
        ])

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="dashboard-table-shell overflow-hidden rounded-xl border border-[#E2E6EA]">
                <div class="overflow-x-auto">
                    {{ $dataTable->table(['class' => 'w-full min-w-[1200px] text-sm']) }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
@endpush
