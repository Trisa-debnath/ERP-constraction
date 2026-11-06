@extends('admin.layouts.master')

@section('title', __('Downtime Report'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Maintenance Reports')]]" current="{{ __('Downtime Report') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">

        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Downtime Report') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Critical KPI: equipment downtime hours, site-wise analysis, and most affected equipment.') }}</p>
            </div>
            @can('admin.maintenance.reports.downtime.print')
            <a href="{{ route('admin.maintenance.reports.downtime.print', $filters) }}" target="_blank"
               class="h-9 px-4 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-blue-600 hover:border-blue-300 inline-flex items-center gap-1.5 text-xs font-medium transition">
                {{ __('Print') }}
            </a>
            @endcan
        </div>

        <form method="GET" action="{{ route('admin.maintenance.reports.downtime.index') }}" class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="grid grid-cols-12 gap-6">
                <x-form.input name="date_from" label="{{ __('Date From') }}" type="date" :value="$filters['date_from'] ?? null" mb="mb-0" />
                <x-form.input name="date_to" label="{{ __('Date To') }}" type="date" :value="$filters['date_to'] ?? null" mb="mb-0" />
                <x-form.select2 name="site_id" label="{{ __('Site') }}" :options="$sites->pluck('site_name', 'id')->all()" :selected="$filters['site_id'] ?? null" mb="mb-0" />
                <x-form.select2 name="equipment_id" label="{{ __('Equipment') }}" :options="$equipmentOptions" :selected="$filters['equipment_id'] ?? null" mb="mb-0" />
            </div>
            <div class="flex items-center justify-end gap-3 mt-4">
                <a href="{{ route('admin.maintenance.reports.downtime.index') }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Reset') }}</a>
                <button type="submit" class="h-9 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center justify-center text-xs">{{ __('Apply Filters') }}</button>
            </div>
        </form>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            @foreach ([
                ['label' => __('Total Incidents'),    'value' => $summary['total_incidents'],                      'color' => 'text-[#0F172A]'],
                ['label' => __('Total Downtime Hrs'), 'value' => $summary['total_downtime_hrs'].' hrs',            'color' => 'text-[#B91C1C]'],
                ['label' => __('Avg Downtime Hrs'),   'value' => $summary['avg_downtime_hrs'].' hrs',              'color' => 'text-[#92400E]'],
                ['label' => __('Active Incidents'),   'value' => $summary['active_incidents'],                     'color' => 'text-[#7C3AED]'],
            ] as $card)
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-5">
                    <p class="text-xs uppercase tracking-wide text-[#8D9BAD]">{{ $card['label'] }}</p>
                    <p class="text-2xl font-bold mt-2 {{ $card['color'] }}">{{ $card['value'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            @if ($siteDowntime->isNotEmpty())
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                    <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Site-wise Downtime Analysis') }}</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-[#E2E6EA]">
                                    <th class="text-left py-2 px-3 text-[#475467] font-semibold">{{ __('Site') }}</th>
                                    <th class="text-left py-2 px-3 text-[#475467] font-semibold">{{ __('Incidents') }}</th>
                                    <th class="text-left py-2 px-3 text-[#475467] font-semibold">{{ __('Total Hours') }}</th>
                                    <th class="text-left py-2 px-3 text-[#475467] font-semibold">{{ __('Avg Hours') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($siteDowntime as $row)
                                    <tr class="border-b border-[#F1F5F9] hover:bg-[#FAFBFC]">
                                        <td class="py-2 px-3 font-medium text-[#0F172A]">{{ $row['site'] }}</td>
                                        <td class="py-2 px-3 text-[#475467]">{{ $row['incidents'] }}</td>
                                        <td class="py-2 px-3 text-[#B91C1C] font-semibold">{{ $row['total_downtime_hrs'] }} hrs</td>
                                        <td class="py-2 px-3 text-[#475467]">{{ $row['avg_downtime_hrs'] }} hrs</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            @if ($equipmentDowntime->isNotEmpty())
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                    <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Most Affected Equipment') }}</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-[#E2E6EA]">
                                    <th class="text-left py-2 px-3 text-[#475467] font-semibold">{{ __('Equipment') }}</th>
                                    <th class="text-left py-2 px-3 text-[#475467] font-semibold">{{ __('Incidents') }}</th>
                                    <th class="text-left py-2 px-3 text-[#475467] font-semibold">{{ __('Total Hours') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($equipmentDowntime->take(10) as $row)
                                    <tr class="border-b border-[#F1F5F9] hover:bg-[#FAFBFC]">
                                        <td class="py-2 px-3 font-medium text-[#0F172A]">{{ $row['equipment'] }}</td>
                                        <td class="py-2 px-3 text-[#475467]">{{ $row['incidents'] }}</td>
                                        <td class="py-2 px-3 text-[#B91C1C] font-semibold">{{ $row['total_downtime_hrs'] }} hrs</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        @include('admin.reports.partials.export-panel', [
            'reportType'    => 'maintenance_downtime',
            'filters'       => $filters,
            'recentExports' => $recentExports,
        ])

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Downtime Detail') }}</h2>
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
