@extends('admin.layouts.master')

@section('title', __('Equipment Utilization Report'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Equipment Reports')]]" current="{{ __('Equipment Utilization Report') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">

        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Equipment Utilization Report') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Track actual equipment usage and efficiency based on meter readings.') }}</p>
            </div>
            @can('admin.equipment.reports.utilization.print')
            <a href="{{ route('admin.equipment.reports.utilization.print', $filters) }}" target="_blank"
               class="h-9 px-4 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-blue-600 hover:border-blue-300 inline-flex items-center gap-1.5 text-xs font-medium transition">
                {{ __('Print') }}
            </a>
            @endcan
        </div>

        <form method="GET" action="{{ route('admin.equipment.reports.utilization.index') }}" class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="grid grid-cols-12 gap-6">
                <x-form.input name="date_from" label="{{ __('Date From') }}" type="date" :value="$filters['date_from'] ?? $date_from" mb="mb-0" />
                <x-form.input name="date_to" label="{{ __('Date To') }}" type="date" :value="$filters['date_to'] ?? $date_to" mb="mb-0" />
                <x-form.select2 name="site_id" label="{{ __('Site') }}" :options="$sites->pluck('site_name', 'id')->all()" :selected="$filters['site_id'] ?? null" mb="mb-0" />
                <x-form.select2 name="equipment_id" label="{{ __('Equipment') }}" :options="$equipmentOptions" :selected="$filters['equipment_id'] ?? null" mb="mb-0" />
            </div>
            <div class="flex items-center justify-end gap-3 mt-4">
                <a href="{{ route('admin.equipment.reports.utilization.index') }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Reset') }}</a>
                <button type="submit" class="h-9 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center justify-center text-xs">{{ __('Apply Filters') }}</button>
            </div>
        </form>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-6 gap-4">
            @foreach ([
                ['label' => __('Total Equipment'),    'value' => $summary['total_equipment'],    'color' => 'text-[#0F172A]'],
                ['label' => __('Avg Utilization'),    'value' => $summary['avg_utilization'].'%','color' => 'text-[#1D4ED8]'],
                ['label' => __('Available Hours'),    'value' => $summary['total_available_hrs'],'color' => 'text-[#475467]'],
                ['label' => __('Used Hours'),         'value' => $summary['total_used_hrs'],     'color' => 'text-[#166534]'],
                ['label' => __('High Utilization'),   'value' => $summary['high_utilization'],   'color' => 'text-[#065F46]'],
                ['label' => __('Low Utilization'),    'value' => $summary['low_utilization'],    'color' => 'text-[#B91C1C]'],
            ] as $card)
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-5">
                    <p class="text-xs uppercase tracking-wide text-[#8D9BAD]">{{ $card['label'] }}</p>
                    <p class="text-2xl font-bold mt-2 {{ $card['color'] }}">{{ $card['value'] }}</p>
                </div>
            @endforeach
        </div>

        @if ($siteSummary->isNotEmpty())
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Site-wise Utilization Summary') }}</h2>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[600px] text-sm">
                        <thead>
                            <tr class="border-b border-[#E2E6EA]">
                                <th class="text-left py-3 px-4 text-[#475467] font-semibold">{{ __('Site') }}</th>
                                <th class="text-left py-3 px-4 text-[#475467] font-semibold">{{ __('Equipment Count') }}</th>
                                <th class="text-left py-3 px-4 text-[#475467] font-semibold">{{ __('Total Used Hours') }}</th>
                                <th class="text-left py-3 px-4 text-[#475467] font-semibold">{{ __('Avg Utilization %') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($siteSummary as $row)
                                <tr class="border-b border-[#F1F5F9] hover:bg-[#FAFBFC]">
                                    <td class="py-3 px-4 font-medium text-[#0F172A]">{{ $row['site'] }}</td>
                                    <td class="py-3 px-4 text-[#475467]">{{ $row['equipment_count'] }}</td>
                                    <td class="py-3 px-4 text-[#475467]">{{ $row['total_used_hrs'] }} hrs</td>
                                    <td class="py-3 px-4">
                                        @php $pct = $row['avg_utilization']; $color = $pct >= 70 ? 'text-[#166534]' : ($pct >= 30 ? 'text-[#92400E]' : 'text-[#B91C1C]'); @endphp
                                        <span class="font-semibold {{ $color }}">{{ $pct }}%</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @include('admin.reports.partials.export-panel', [
            'reportType'    => 'equipment_utilization',
            'filters'       => $filters,
            'recentExports' => $recentExports,
        ])

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Equipment-wise Utilization Ranking') }}</h2>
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
