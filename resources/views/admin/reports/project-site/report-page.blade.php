@extends('admin.layouts.master')

@section('title', __($reportType->label()))

@push('breadcrumb')
    <x-breadcrumb :items="[
        ['label' => __('Site & Project Reports'), 'url' => route('admin.reports.project-site.index')],
    ]" current="{{ __($reportType->label()) }}" />
@endpush

@php
    $options = $filterOptions;
    $fieldMap = [
        'dashboard_overview' => ['project_id', 'site_id', 'site_manager_id', 'status', 'date_from', 'date_to'],
        'project_breakdown' => ['status', 'date_from', 'date_to'],
        'site_breakdown' => ['project_id', 'site_id', 'site_manager_id', 'status', 'date_from', 'date_to'],
        'cost_summary' => ['project_id', 'site_id', 'date_from', 'date_to'],
        'delayed_sites' => ['project_id', 'site_id', 'site_manager_id', 'delay_status', 'date_from', 'date_to'],
    ];
@endphp

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Site & Project Reports') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __($reportType->description()) }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.reports.project-site.index', array_merge($filters, ['print' => 1])) }}" target="_blank" class="h-11 px-5 rounded-full border border-[#E2E6EA] text-[#475467] inline-flex items-center">{{ __('Print') }}</a>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-3">
            <div class="flex gap-2 flex-wrap">
                @foreach ($options['reports'] as $reportNav)
                    <a href="{{ route('admin.reports.project-site.index', ['report' => $reportNav->value]) }}"
                        class="px-4 py-2 rounded-full text-sm {{ $reportType === $reportNav ? 'bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]' : 'bg-[#F8FAFC] text-[#475467] border border-[#E2E8F0]' }}">
                        {{ __($reportNav->label()) }}
                    </a>
                @endforeach
                <a href="{{ route('admin.reports.cost-forecast.index') }}"
                    class="px-4 py-2 rounded-full text-sm bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A] hover:bg-[#FEF3C7] inline-flex items-center gap-1.5 font-medium transition">
                    <svg class="w-3.5 h-3.5 text-[#D97706]" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd" />
                    </svg>
                    {{ __('AI Cost Overrun Prediction') }}
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.reports.project-site.index') }}" class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <input type="hidden" name="report" value="{{ $reportType->value }}">
            <div class="grid grid-cols-12 gap-6">
                @foreach ($fieldMap[$reportType->value] as $field)
                    @if ($field === 'project_id')
                        <x-form.select2 name="project_id" label="{{ __('Project') }}" :options="$options['projects']->pluck('project_name', 'id')->toArray()" :selected="$filters['project_id'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                    @elseif ($field === 'site_id')
                        <x-form.select2 name="site_id" label="{{ __('Site') }}" :options="$options['sites']->pluck('site_name', 'id')->toArray()" :selected="$filters['site_id'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                    @elseif ($field === 'site_manager_id')
                        <x-form.select2 name="site_manager_id" label="{{ __('Site Manager') }}" :options="$options['siteManagers']->pluck('name', 'id')->toArray()" :selected="$filters['site_manager_id'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                    @elseif ($field === 'status')
                        <x-form.select2 name="status" label="{{ __('Status') }}" :options="$options['statuses']" :selected="$filters['status'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                    @elseif ($field === 'delay_status')
                        <x-form.select2 name="delay_status" label="{{ __('Delay Status') }}" :options="$options['delayStatuses']" :selected="$filters['delay_status'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                    @else
                        <x-form.input :name="$field" :label="__(str($field)->replace('_', ' ')->title()->toString())" type="date" :value="$filters[$field] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                    @endif
                @endforeach
            </div>
            <div class="flex items-center justify-end gap-3 mt-4">
                <a href="{{ route('admin.reports.project-site.index', ['report' => $reportType->value]) }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Reset') }}</a>
                <button type="submit" class="h-9 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center justify-center text-xs">{{ __('Apply Filters') }}</button>
            </div>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4">
            @foreach ($summaryCards as $card)
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-5">
                    <p class="text-xs uppercase text-[#8D9BAD]">{{ __($card['label']) }}</p>
                    <p class="text-2xl font-bold text-[#0F172A] mt-2">{{ $card['value'] }}</p>
                </div>
            @endforeach
        </div>

        @include('admin.reports.partials.export-panel', [
            'reportType' => $reportType->exportKey(),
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

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Totals') }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
                @forelse ($footerTotals as $label => $value)
                    <div class="rounded-2xl border border-[#EEF2F6] bg-[#FAFBFC] px-4 py-4">
                        <p class="text-xs uppercase text-[#8D9BAD]">{{ __($label) }}</p>
                        <p class="text-lg font-semibold text-[#0F172A] mt-2">{{ $value }}</p>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-[#D6DEE6] bg-[#FAFBFC] px-6 py-10 text-center text-[#8D9BAD] col-span-full">
                        {{ __('No totals available for the current filters.') }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
@endpush
