@extends('admin.layouts.master')

@section('title', __('Equipment Lifecycle Report'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Equipment Reports')]]" current="{{ __('Equipment Lifecycle Report') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">

        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Equipment Lifecycle Report') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Complete operational history of a single equipment across all activity types.') }}</p>
            </div>
            @if ($equipment)
                @can('admin.equipment.reports.lifecycle.print')
                <a href="{{ route('admin.equipment.reports.lifecycle.print', $filters) }}" target="_blank"
                   class="h-9 px-4 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-blue-600 hover:border-blue-300 inline-flex items-center gap-1.5 text-xs font-medium transition">
                    {{ __('Print') }}
                </a>
                @endcan
            @endif
        </div>

        <form method="GET" action="{{ route('admin.equipment.reports.lifecycle.index') }}" class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="grid grid-cols-12 gap-6">
                <x-form.select2 name="equipment_id" label="{{ __('Equipment') }} *" :options="$equipmentOptions" :selected="$filters['equipment_id'] ?? null" mb="mb-0" />
                <x-form.input name="date_from" label="{{ __('Date From') }}" type="date" :value="$filters['date_from'] ?? null" mb="mb-0" />
                <x-form.input name="date_to" label="{{ __('Date To') }}" type="date" :value="$filters['date_to'] ?? null" mb="mb-0" />
            </div>
            <div class="flex items-center justify-end gap-3 mt-4">
                <a href="{{ route('admin.equipment.reports.lifecycle.index') }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Reset') }}</a>
                <button type="submit" class="h-9 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center justify-center text-xs">{{ __('Load Report') }}</button>
            </div>
        </form>

        @if (! $equipment)
            <div class="bg-white rounded-2xl border border-dashed border-[#D6DEE6] px-6 py-16 text-center">
                <p class="text-[#8D9BAD] text-sm">{{ __('Select an equipment above to view its complete lifecycle history.') }}</p>
            </div>
        @else
            {{-- Equipment Summary --}}
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Equipment Summary') }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
                    @foreach ([
                        ['label' => __('Equipment Code'), 'value' => $equipment->equipment_code ?? '—'],
                        ['label' => __('Equipment Name'), 'value' => $equipment->equipment_name],
                        ['label' => __('Category'),       'value' => $equipment->category?->category_name ?? '—'],
                        ['label' => __('Current Site'),   'value' => $equipment->assignedSite?->site_name ?? 'Unassigned'],
                        ['label' => __('Current Status'), 'value' => \App\Enums\EquipmentStatus::options()[$equipment->working_status?->value ?? $equipment->working_status] ?? str($equipment->working_status?->value ?? $equipment->working_status)->replace('_', ' ')->title()],
                    ] as $item)
                        <div class="rounded-xl border border-[#E2E6EA] p-4">
                            <p class="text-xs uppercase tracking-wide text-[#8D9BAD]">{{ $item['label'] }}</p>
                            <p class="text-sm font-semibold text-[#0F172A] mt-1">{{ $item['value'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            @include('admin.reports.partials.export-panel', [
                'reportType'    => 'equipment_lifecycle',
                'filters'       => $filters,
                'recentExports' => $recentExports,
            ])

            {{-- Timeline --}}
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Activity Timeline') }}</h2>
                <div class="dashboard-table-shell overflow-hidden rounded-xl border border-[#E2E6EA]">
                    <div class="overflow-x-auto">
                        {{ $dataTable->table(['class' => 'w-full min-w-[600px] text-sm']) }}
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
@endpush
