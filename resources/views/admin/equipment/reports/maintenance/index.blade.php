@extends('admin.layouts.master')

@section('title', __('Maintenance Report'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Equipment Reports')]]" current="{{ __('Maintenance Report') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">

        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Maintenance Report') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Analyze maintenance workload, cost, and status across all accessible equipment.') }}</p>
            </div>
            <a href="{{ route('admin.equipment.reports.maintenance.print', $filters) }}" target="_blank"
               class="h-9 px-4 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-blue-600 hover:border-blue-300 inline-flex items-center gap-1.5 text-xs font-medium transition">
                {{ __('Print') }}
            </a>
        </div>

        <form method="GET" action="{{ route('admin.equipment.reports.maintenance.index') }}" class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="grid grid-cols-12 gap-6">
                <x-form.input name="date_from" label="{{ __('Date From') }}" type="date" :value="$filters['date_from'] ?? null" mb="mb-0" />
                <x-form.input name="date_to" label="{{ __('Date To') }}" type="date" :value="$filters['date_to'] ?? null" mb="mb-0" />
                <x-form.select2 name="site_id" label="{{ __('Site') }}" :options="$sites->pluck('site_name', 'id')->all()" :selected="$filters['site_id'] ?? null" mb="mb-0" />
                <x-form.select2 name="equipment_id" label="{{ __('Equipment') }}" :options="$equipmentOptions" :selected="$filters['equipment_id'] ?? null" mb="mb-0" />
                <x-form.select2 name="status" label="{{ __('Maintenance Status') }}" :options="\App\Enums\EquipmentMaintenanceStatus::options()" :selected="$filters['status'] ?? null" mb="mb-0" />
            </div>
            <div class="flex items-center justify-end gap-3 mt-4">
                <a href="{{ route('admin.equipment.reports.maintenance.index') }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Reset') }}</a>
                <button type="submit" class="h-9 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center justify-center text-xs">{{ __('Apply Filters') }}</button>
            </div>
        </form>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-6 gap-4">
            @foreach ([
                ['label' => __('Total Records'),  'value' => $summary['total'],       'color' => 'text-[#0F172A]'],
                ['label' => __('Scheduled'),      'value' => $summary['scheduled'],   'color' => 'text-[#1D4ED8]'],
                ['label' => __('In Progress'),    'value' => $summary['in_progress'], 'color' => 'text-[#92400E]'],
                ['label' => __('Completed'),      'value' => $summary['completed'],   'color' => 'text-[#166534]'],
                ['label' => __('Cancelled'),      'value' => $summary['cancelled'],   'color' => 'text-[#B91C1C]'],
                ['label' => __('Total Cost'),     'value' => number_format((float) $summary['total_cost'], 2), 'color' => 'text-[#7C3AED]'],
            ] as $card)
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-5">
                    <p class="text-xs uppercase tracking-wide text-[#8D9BAD]">{{ $card['label'] }}</p>
                    <p class="text-2xl font-bold mt-2 {{ $card['color'] }}">{{ $card['value'] }}</p>
                </div>
            @endforeach
        </div>

        @include('admin.reports.partials.export-panel', [
            'reportType'    => 'equipment_maintenance',
            'filters'       => $filters,
            'recentExports' => $recentExports,
        ])

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            {{-- Status Breakdown --}}
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Status Breakdown') }}</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-[#8D9BAD] border-b border-[#E2E6EA]">
                                <th class="py-3 pr-4">{{ __('Status') }}</th>
                                <th class="py-3 pr-4 text-right">{{ __('Records') }}</th>
                                <th class="py-3 pr-4 text-right">{{ __('Cost') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($statusBreakdown as $row)
                                <tr class="border-b border-[#F2F4F7]">
                                    <td class="py-3 pr-4 text-[#475467]">{{ $row['status'] }}</td>
                                    <td class="py-3 pr-4 text-right font-semibold text-[#0F172A]">{{ $row['records'] }}</td>
                                    <td class="py-3 pr-4 text-right text-[#475467]">{{ $row['cost'] }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-6 text-center text-[#8D9BAD]">{{ __('No data.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Site Breakdown --}}
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Site Breakdown') }}</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-[#8D9BAD] border-b border-[#E2E6EA]">
                                <th class="py-3 pr-4">{{ __('Site') }}</th>
                                <th class="py-3 pr-4 text-right">{{ __('Records') }}</th>
                                <th class="py-3 pr-4 text-right">{{ __('Completed') }}</th>
                                <th class="py-3 pr-4 text-right">{{ __('Cost') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($siteBreakdown as $row)
                                <tr class="border-b border-[#F2F4F7]">
                                    <td class="py-3 pr-4 text-[#475467]">{{ $row['site'] }}</td>
                                    <td class="py-3 pr-4 text-right font-semibold text-[#0F172A]">{{ $row['records'] }}</td>
                                    <td class="py-3 pr-4 text-right text-[#166534]">{{ $row['completed'] }}</td>
                                    <td class="py-3 pr-4 text-right text-[#475467]">{{ $row['cost'] }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-6 text-center text-[#8D9BAD]">{{ __('No data.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Cost Breakdown --}}
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Cost by Maintenance Type') }}</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-[#8D9BAD] border-b border-[#E2E6EA]">
                                <th class="py-3 pr-4">{{ __('Type') }}</th>
                                <th class="py-3 pr-4 text-right">{{ __('Records') }}</th>
                                <th class="py-3 pr-4 text-right">{{ __('Cost') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($costBreakdown as $row)
                                <tr class="border-b border-[#F2F4F7]">
                                    <td class="py-3 pr-4 text-[#475467]">{{ $row['type'] }}</td>
                                    <td class="py-3 pr-4 text-right font-semibold text-[#0F172A]">{{ $row['records'] }}</td>
                                    <td class="py-3 pr-4 text-right text-[#7C3AED]">{{ $row['cost'] }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-6 text-center text-[#8D9BAD]">{{ __('No data.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Maintenance Records') }}</h2>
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
