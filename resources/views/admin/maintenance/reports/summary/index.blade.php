@extends('admin.layouts.master')

@section('title', __('Maintenance Summary Report'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Maintenance Reports')]]" current="{{ __('Maintenance Summary Report') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">

        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Maintenance Summary Report') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Overview of all maintenance requests, status distribution, and site-wise breakdown.') }}</p>
            </div>
            @can('admin.maintenance.reports.summary.print')
            <a href="{{ route('admin.maintenance.reports.summary.print', $filters) }}" target="_blank"
               class="h-9 px-4 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-blue-600 hover:border-blue-300 inline-flex items-center gap-1.5 text-xs font-medium transition">
                {{ __('Print') }}
            </a>
            @endcan
        </div>

        <form method="GET" action="{{ route('admin.maintenance.reports.summary.index') }}" class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="grid grid-cols-12 gap-6">
                <x-form.input name="date_from" label="{{ __('Date From') }}" type="date" :value="$filters['date_from'] ?? null" mb="mb-0" />
                <x-form.input name="date_to" label="{{ __('Date To') }}" type="date" :value="$filters['date_to'] ?? null" mb="mb-0" />
                <x-form.select2 name="site_id" label="{{ __('Site') }}" :options="$sites->pluck('site_name', 'id')->all()" :selected="$filters['site_id'] ?? null" mb="mb-0" />
                <x-form.select2 name="equipment_id" label="{{ __('Equipment') }}" :options="$equipmentOptions" :selected="$filters['equipment_id'] ?? null" mb="mb-0" />
                <x-form.select2 name="status" label="{{ __('Status') }}" :options="$statusOptions" :selected="$filters['status'] ?? null" mb="mb-0" />
            </div>
            <div class="flex items-center justify-end gap-3 mt-4">
                <a href="{{ route('admin.maintenance.reports.summary.index') }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Reset') }}</a>
                <button type="submit" class="h-9 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center justify-center text-xs">{{ __('Apply Filters') }}</button>
            </div>
        </form>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
            @foreach ([
                ['label' => __('Total Requests'),  'value' => $summary['total'],       'color' => 'text-[#0F172A]'],
                ['label' => __('Pending'),          'value' => $summary['pending'],     'color' => 'text-[#92400E]'],
                ['label' => __('In Progress'),      'value' => $summary['in_progress'], 'color' => 'text-[#1D4ED8]'],
                ['label' => __('Completed'),        'value' => $summary['completed'],   'color' => 'text-[#166534]'],
                ['label' => __('Overdue'),          'value' => $summary['overdue'],     'color' => 'text-[#B91C1C]'],
            ] as $card)
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-5">
                    <p class="text-xs uppercase tracking-wide text-[#8D9BAD]">{{ $card['label'] }}</p>
                    <p class="text-2xl font-bold mt-2 {{ $card['color'] }}">{{ $card['value'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            @if ($statusBreakdown->isNotEmpty())
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                    <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Status Breakdown') }}</h2>
                    <div class="space-y-3">
                        @foreach ($statusBreakdown as $row)
                            @if ($row['records'] > 0)
                                <div class="flex items-center justify-between py-2 border-b border-[#F1F5F9] last:border-0">
                                    <span class="text-sm text-[#475467]">{{ $row['status'] }}</span>
                                    <span class="font-semibold text-[#0F172A]">{{ $row['records'] }}</span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($siteBreakdown->isNotEmpty())
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                    <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Site-wise Maintenance Summary') }}</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-[#E2E6EA]">
                                    <th class="text-left py-2 px-3 text-[#475467] font-semibold">{{ __('Site') }}</th>
                                    <th class="text-left py-2 px-3 text-[#475467] font-semibold">{{ __('Total') }}</th>
                                    <th class="text-left py-2 px-3 text-[#475467] font-semibold">{{ __('Completed') }}</th>
                                    <th class="text-left py-2 px-3 text-[#475467] font-semibold">{{ __('Pending') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($siteBreakdown as $row)
                                    <tr class="border-b border-[#F1F5F9] hover:bg-[#FAFBFC]">
                                        <td class="py-2 px-3 font-medium text-[#0F172A]">{{ $row['site'] }}</td>
                                        <td class="py-2 px-3 text-[#475467]">{{ $row['total'] }}</td>
                                        <td class="py-2 px-3 text-[#166534] font-semibold">{{ $row['completed'] }}</td>
                                        <td class="py-2 px-3 text-[#92400E] font-semibold">{{ $row['pending'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        @include('admin.reports.partials.export-panel', [
            'reportType'    => 'maintenance_summary',
            'filters'       => $filters,
            'recentExports' => $recentExports,
        ])

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Maintenance Records') }}</h2>
            <div class="dashboard-table-shell overflow-hidden rounded-xl border border-[#E2E6EA]">
                <div class="overflow-x-auto">
                    {{ $dataTable->table(['class' => 'w-full min-w-[700px] text-sm']) }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
@endpush
