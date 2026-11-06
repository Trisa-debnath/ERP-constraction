@php
    $dispatchRecords = $equipment->movements->sortByDesc('movement_date');
    $arrivalRecords = $equipment->movements->filter(fn ($movement) => $movement->received_at !== null)->sortByDesc('received_at');
    $latestAssignment = $equipment->assignments->sortByDesc('assigned_from')->first();
    $latestDispatch = $dispatchRecords->first();
    $latestArrival = $arrivalRecords->first();
    $latestMeterReading = $equipment->meterReadings->sortByDesc('reading_at')->first();
    $latestStatusHistory = $equipment->statusHistories->sortByDesc('changed_at')->first();
    $latestMaintenanceRecord = $equipment->maintenanceRecords->sortByDesc('service_date')->first();
    $workingStatusLabel = str($equipment->working_status?->value ?? $equipment->working_status)->replace('_', ' ')->title();
    $conditionStatusLabel = str($equipment->condition_status?->value ?? $equipment->condition_status)->replace('_', ' ')->title();
    $recordStatusLabel = $equipment->status ? str($equipment->status?->value ?? $equipment->status)->replace('_', ' ')->title() : '—';
    $currentSiteLabel = $equipment->assignedSite?->site_name ?? __('Unassigned');
    $currentStoreLabel = $equipment->assignedStore?->store_name ?? __('Unassigned');
    $currentLocationLabel = $equipment->current_location ?: '—';
    $brandModelLabel = trim(($equipment->brand ?: '').' '.($equipment->model ?: '')) ?: '—';
    $ownershipLabel = $ownershipTypes[$equipment->ownership_type?->value ?? $equipment->ownership_type] ?? '—';
    $meterTypeLabel = $meterTypes[$equipment->meter_type?->value ?? $equipment->meter_type] ?? '—';
    $latestPlan = $equipment->maintenancePlans->first();
    $heroStats = [
        ['label' => __('Current Site'), 'value' => $currentSiteLabel, 'tone' => 'bg-white/10 border-white/15', 'labelClass' => 'text-white/70', 'valueClass' => 'text-white'],
        ['label' => __('Current Store'), 'value' => $currentStoreLabel, 'tone' => 'bg-white/5 border-white/10', 'labelClass' => 'text-white/70', 'valueClass' => 'text-white'],
        ['label' => __('Open Movements'), 'value' => number_format($equipment->movements->count()), 'tone' => 'bg-[#fff3e8] border-[#ffd2ae]', 'labelClass' => 'text-[#c2410c]/70', 'valueClass' => 'text-[#9a3412]'],
        ['label' => __('Maintenance Records'), 'value' => number_format($equipment->maintenanceRecords->count()), 'tone' => 'bg-[#ecfeff] border-[#bae6fd]', 'labelClass' => 'text-[#0f766e]/70', 'valueClass' => 'text-[#155e75]'],
    ];
    $profileItems = [
        ['label' => __('Category'), 'value' => $equipment->category?->name ?? '—'],
        ['label' => __('Ownership'), 'value' => $ownershipLabel],
        ['label' => __('Type'), 'value' => $equipment->equipment_type ?: '—'],
        ['label' => __('Brand / Model'), 'value' => $brandModelLabel],
        ['label' => __('Serial Number'), 'value' => $equipment->serial_number ?: '—'],
        ['label' => __('Registration'), 'value' => $equipment->registration_number ?: '—'],
        ['label' => __('Purchase Cost'), 'value' => $equipment->purchase_cost !== null ? number_format((float) $equipment->purchase_cost, 2) : '—'],
        ['label' => __('Current Site / Store'), 'value' => $currentSiteLabel.' / '.$currentStoreLabel],
        ['label' => __('Current Location'), 'value' => $currentLocationLabel],
    ];
    $meterSnapshot = [
        ['label' => __('Meter Type'), 'value' => $meterTypeLabel],
        ['label' => __('Mileage'), 'value' => number_format((float) $equipment->current_mileage, 2)],
        ['label' => __('Hour Meter'), 'value' => number_format((float) $equipment->current_hour_meter, 2)],
        ['label' => __('Record Status'), 'value' => $recordStatusLabel],
    ];
    $snapshotItems = [
        [
            'label' => __('Latest Assignment'),
            'title' => $latestAssignment?->site?->site_name ?? __('No assignment yet'),
            'meta' => $latestAssignment?->assigned_from?->format('d M Y, h:i A') ?? '—',
            'icon' => 'fa-location-dot',
            'color' => '#2563EB',
            'bg' => '#EFF6FF',
        ],
        [
            'label' => __('Latest Dispatch'),
            'title' => $latestDispatch?->movement_number ?? __('No dispatch yet'),
            'meta' => trim(($latestDispatch?->sourceSite?->site_name ?? '—').' -> '.($latestDispatch?->destinationSite?->site_name ?? __('Central pool / return'))),
            'icon' => 'fa-truck-fast',
            'color' => '#D97706',
            'bg' => '#FFFBEB',
        ],
        [
            'label' => __('Latest Arrival'),
            'title' => $latestArrival?->movement_number ?? __('No arrival posted yet'),
            'meta' => $latestArrival?->received_at?->format('d M Y, h:i A') ?? '—',
            'icon' => 'fa-flag-checkered',
            'color' => '#16A34A',
            'bg' => '#F0FDF4',
        ],
        [
            'label' => __('Latest Meter Reading'),
            'title' => $latestMeterReading
                ? __('Mileage :m · Hour :h', ['m' => number_format((float) $latestMeterReading->mileage_reading, 2), 'h' => number_format((float) $latestMeterReading->hour_meter_reading, 2)])
                : __('No reading yet'),
            'meta' => $latestMeterReading?->reading_at?->format('d M Y, h:i A') ?? '—',
            'icon' => 'fa-gauge-high',
            'color' => '#7C3AED',
            'bg' => '#F5F3FF',
        ],
        [
            'label' => __('Latest Status Update'),
            'title' => $latestStatusHistory
                ? str($latestStatusHistory->to_status?->value ?? $latestStatusHistory->to_status)->replace('_', ' ')->title()
                : __('No update yet'),
            'meta' => $latestStatusHistory?->changed_at?->format('d M Y, h:i A') ?? '—',
            'icon' => 'fa-rotate',
            'color' => '#0F766E',
            'bg' => '#F0FDFA',
        ],
        [
            'label' => __('Latest Maintenance Record'),
            'title' => $latestMaintenanceRecord ? str($latestMaintenanceRecord->maintenance_type)->replace('_', ' ')->title() : __('No record yet'),
            'meta' => $latestMaintenanceRecord?->service_date?->format('d M Y') ?? '—',
            'icon' => 'fa-screwdriver-wrench',
            'color' => '#BE123C',
            'bg' => '#FFF1F2',
        ],
    ];
@endphp

@extends('admin.layouts.master')

@section('title', __('Equipment Register Details'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Equipment Register'), 'url' => route('admin.equipment.assets.index')]]" current="{{ __('Equipment Register Details') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        {{-- @include('admin.equipment.partials.navigation', ['workspace' => 'register']) --}}

        <div class="overflow-hidden rounded-[28px] border border-[#E2E8F0] bg-white shadow-[0_16px_50px_rgba(15,23,42,0.06)]">
            <div class="border-b border-[#EEF2F6] bg-[linear-gradient(135deg,#fff7ed_0%,#ffffff_42%,#f8fbff_100%)] px-6 py-6">
                <div class="flex flex-col gap-6 xl:flex-row xl:items-start xl:justify-between">
                    <div class="space-y-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center rounded-full bg-[#0F172A] px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-white">
                                {{ __('Equipment Register') }}
                            </span>
                            <span class="inline-flex items-center rounded-full bg-[#FFF7ED] px-3 py-1 text-xs font-semibold text-[#C2410C]">
                                {{ $workingStatusLabel }}
                            </span>
                            <span class="inline-flex items-center rounded-full bg-[#F8FAFC] px-3 py-1 text-xs font-semibold text-[#475467]">
                                {{ $conditionStatusLabel }}
                            </span>
                        </div>

                        <div>
                            <h1 class="text-[26px] font-bold tracking-[-0.03em] text-[#0F172A] md:text-[32px]">{{ $equipment->equipment_name }}</h1>
                            <p class="mt-2 text-sm text-[#64748B] md:text-base">{{ $equipment->equipment_code }} · {{ $equipment->category?->name ?? __('No category') }} · {{ $brandModelLabel }}</p>
                        </div>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                            @foreach ($heroStats as $stat)
                                <div class="rounded-2xl border border-[#E2E8F0] bg-white p-4">
                                    <p class="text-xs uppercase tracking-[0.18em] text-[#94A3B8]">{{ $stat['label'] }}</p>
                                    <p class="mt-3 text-lg font-semibold text-[#0F172A]">{{ $stat['value'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="w-full xl:max-w-[360px]">
                        <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#94A3B8]">{{ __('Equipment Status') }}</p>
                                    <p class="mt-3 text-2xl font-bold text-[#0F172A]">{{ $recordStatusLabel }}</p>
                                    <p class="mt-2 text-sm text-[#64748B]">{{ __('Location') }}: {{ $currentLocationLabel }}</p>
                                </div>
                                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FFF7ED] text-[#C2410C]">
                                    <i class="fa-solid fa-truck-monster text-lg"></i>
                                </span>
                            </div>

                            <div class="mt-5 grid grid-cols-2 gap-3">
                                <div class="rounded-2xl bg-[#FFF7ED] p-4">
                                    <p class="text-xs uppercase tracking-[0.16em] text-[#C2410C]/70">{{ __('Assignments') }}</p>
                                    <p class="mt-2 text-2xl font-bold text-[#9A3412]">{{ number_format($equipment->assignments->count()) }}</p>
                                </div>
                                <div class="rounded-2xl bg-[#F0FDF4] p-4">
                                    <p class="text-xs uppercase tracking-[0.16em] text-[#166534]/70">{{ __('Meter Reads') }}</p>
                                    <p class="mt-2 text-2xl font-bold text-[#166534]">{{ number_format($equipment->meterReadings->count()) }}</p>
                                </div>
                            </div>

                            <div class="mt-5 flex flex-wrap gap-3">
                                @can('admin.equipment.assets.update')
                                    <a href="{{ route('admin.equipment.assets.edit', $equipment) }}" class="inline-flex min-h-[40px] items-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 shadow-xs">
                                        {{ __('Edit Register') }}
                                    </a>
                                @endcan
                                @can('admin.equipment.assets.archive')
                                    <form action="{{ route('admin.equipment.assets.archive', $equipment) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex min-h-[44px] items-center rounded-full border border-[#CBD5E1] px-5 py-3 text-sm font-semibold text-[#475467] transition hover:bg-[#F8FAFC]">
                                            {{ $equipment->archived_at ? __('Restore') : __('Archive') }}
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="equipment-register" class="grid grid-cols-12 gap-6">
            <div class="col-span-12 xl:col-span-8 space-y-6">
                <div class="rounded-[28px] border border-[#E2E8F0] bg-white p-6 shadow-[0_16px_50px_rgba(15,23,42,0.06)]">
                    <div class="flex items-start justify-between gap-4 flex-wrap">
                        <div>
                            <h2 class="text-xl font-bold tracking-[-0.03em] text-[#0F1B2D]">{{ __('Equipment Profile') }}</h2>
                            <p class="mt-1 text-sm text-[#64748B]">{{ __('Identity, ownership, specification, and current operating placement in one clean summary.') }}</p>
                        </div>
                        <span class="inline-flex rounded-full bg-[#EFF6FF] px-3 py-1 text-xs font-semibold text-[#1D4ED8]">
                            {{ __('Master Card') }}
                        </span>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                        @foreach ($profileItems as $item)
                            <div class="rounded-2xl border border-[#EEF2F6] bg-[#FCFDFE] p-4">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#94A3B8]">{{ $item['label'] }}</p>
                                <p class="mt-3 text-[15px] font-semibold leading-6 text-[#0F1B2D]">{{ $item['value'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-[28px] border border-[#E2E8F0] bg-white p-6 shadow-[0_16px_50px_rgba(15,23,42,0.06)]">
                    <div class="flex items-start justify-between gap-4 flex-wrap">
                        <div>
                            <h2 class="text-xl font-bold tracking-[-0.03em] text-[#0F1B2D]">{{ __('Meter & Record Snapshot') }}</h2>
                            <p class="mt-1 text-sm text-[#64748B]">{{ __('Fast access to the key measurement values and overall register state.') }}</p>
                        </div>
                        <span class="inline-flex rounded-full bg-[#FFF7ED] px-3 py-1 text-xs font-semibold text-[#C2410C]">
                            {{ __('Live Figures') }}
                        </span>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                        @foreach ($meterSnapshot as $item)
                            <div class="rounded-2xl border border-[#F1F5F9] bg-white p-4">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#94A3B8]">{{ $item['label'] }}</p>
                                <p class="mt-3 text-lg font-bold text-[#0F172A]">{{ $item['value'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 rounded-2xl border border-dashed border-[#E2E8F0] bg-[#F8FAFC] p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#94A3B8]">{{ __('Remarks') }}</p>
                        <p class="mt-3 text-sm leading-6 text-[#334155]">{{ $equipment->remarks ?: '—' }}</p>
                    </div>
                </div>
            </div>

            <div class="col-span-12 xl:col-span-4 space-y-6">
                <div class="rounded-[28px] border border-[#E2E8F0] bg-white p-6 shadow-[0_16px_50px_rgba(15,23,42,0.06)]">
                    <div>
                        <h2 class="text-xl font-bold tracking-[-0.03em] text-[#0F1B2D]">{{ __('Current Operating Snapshot') }}</h2>
                        <p class="mt-1 text-sm text-[#64748B]">{{ __('Recent assignment, movement, meter, status, and maintenance references for this equipment.') }}</p>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-3">
                        @foreach ($snapshotItems as $item)
                            <div class="rounded-2xl border border-[#E2E8F0] bg-[#FCFDFE] p-4">
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full" style="background-color: {{ $item['bg'] }}; color: {{ $item['color'] }};">
                                        <i class="fa-solid {{ $item['icon'] }} text-xs"></i>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-xs font-medium uppercase tracking-[0.16em] text-[#8D9BAD]">{{ $item['label'] }}</p>
                                        <p class="mt-1 text-sm font-semibold leading-snug text-[#0F172A]" title="{{ $item['title'] }}">{{ $item['title'] }}</p>
                                        <p class="mt-1 text-xs text-[#475467]">{{ $item['meta'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 rounded-2xl border border-dashed border-[#E2E8F0] bg-[#F8FAFC] p-4">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#94A3B8]">{{ __('Quick Access') }}</p>
                        <div class="mt-3 flex flex-wrap gap-3">
                            <a href="{{ route('admin.equipment.movements.index', ['equipment_id' => $equipment->id]) }}" class="inline-flex rounded-full bg-[#0F766E] px-4 py-2 text-sm font-semibold text-white">{{ __('Open Movement Register') }}</a>
                            <a href="{{ route('admin.equipment.reports.lifecycle.index', ['equipment_id' => $equipment->id]) }}" class="inline-flex rounded-full border border-[#CBD5E1] px-4 py-2 text-sm font-semibold text-[#334155]">{{ __('Open Equipment Report') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12 lg:col-span-6 rounded-[28px] border border-[#E2E8F0] bg-white p-6 shadow-[0_16px_50px_rgba(15,23,42,0.06)]">
                <div class="flex items-start justify-between gap-4 flex-wrap">
                    <div>
                        <h3 class="text-lg font-bold text-[#0F1B2D]">{{ __('Meter Reading Workspace') }}</h3>
                        <p class="mt-1 text-sm text-[#64748B]">{{ __('Track mileage and hour meter changes with dedicated create and list actions.') }}</p>
                    </div>
                    <div class="flex items-center gap-3 flex-wrap">
                        @can('admin.equipment.meter-readings.store')
                            <a href="{{ route('admin.equipment.meter-readings.create', ['equipment_id' => $equipment->id]) }}" class="inline-flex rounded-lg bg-blue-600 hover:bg-blue-700 px-3.5 py-1.5 text-xs font-semibold text-white shadow-xs">{{ __('Create') }}</a>
                        @endcan
                        @can('admin.equipment.meter-readings.index')
                            <a href="{{ route('admin.equipment.meter-readings.index', ['filter_equipment' => $equipment->id]) }}" class="inline-flex rounded-full border border-[#CBD5E1] px-4 py-2 text-sm font-semibold text-[#334155]">{{ __('List') }}</a>
                        @endcan
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl bg-[#FFF7ED] p-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#C2410C]/70">{{ __('Latest Reading') }}</p>
                        <p class="mt-3 text-sm font-semibold text-[#7C2D12]">{{ $latestMeterReading?->reading_at?->format('d M Y, h:i A') ?? '—' }}</p>
                    </div>
                    <div class="rounded-2xl bg-[#EFF6FF] p-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#1D4ED8]/70">{{ __('Readings Logged') }}</p>
                        <p class="mt-3 text-sm font-semibold text-[#1E3A8A]">{{ number_format($equipment->meterReadings->count()) }}</p>
                    </div>
                </div>
            </div>

            <div class="col-span-12 lg:col-span-6 rounded-[28px] border border-[#E2E8F0] bg-white p-6 shadow-[0_16px_50px_rgba(15,23,42,0.06)]">
                <div class="flex items-start justify-between gap-4 flex-wrap">
                    <div>
                        <h3 class="text-lg font-bold text-[#0F1B2D]">{{ __('Operational Status Updates') }}</h3>
                        <p class="mt-1 text-sm text-[#64748B]">{{ __('Maintain a professional audit trail for working status and equipment condition changes.') }}</p>
                    </div>
                    <div class="flex items-center gap-3 flex-wrap">
                        @can('admin.equipment.status-history.store')
                            <a href="{{ route('admin.equipment.status-history.create', ['equipment_id' => $equipment->id]) }}" class="inline-flex rounded-full bg-[#0F766E] px-4 py-2 text-sm font-semibold text-white">{{ __('Create') }}</a>
                        @endcan
                        @can('admin.equipment.status-history.index')
                            <a href="{{ route('admin.equipment.status-history.index', ['filter_equipment' => $equipment->id]) }}" class="inline-flex rounded-full border border-[#CBD5E1] px-4 py-2 text-sm font-semibold text-[#334155]">{{ __('List') }}</a>
                        @endcan
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl bg-[#F0FDFA] p-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0F766E]/70">{{ __('Latest Change') }}</p>
                        <p class="mt-3 text-sm font-semibold text-[#115E59]">{{ $latestStatusHistory?->changed_at?->format('d M Y, h:i A') ?? '—' }}</p>
                    </div>
                    <div class="rounded-2xl bg-[#F8FAFC] p-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#475467]/70">{{ __('Current Status') }}</p>
                        <p class="mt-3 text-sm font-semibold text-[#0F172A]">{{ $workingStatusLabel }} / {{ $conditionStatusLabel }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div id="equipment-reports" class="grid grid-cols-12 gap-6">
            <div class="col-span-12 lg:col-span-5 rounded-[28px] border border-[#E2E8F0] bg-white p-6 shadow-[0_16px_50px_rgba(15,23,42,0.06)]">
                <div>
                    <h2 class="text-xl font-bold tracking-[-0.03em] text-[#0F1B2D]">{{ __('Maintenance Plans') }}</h2>
                    <p class="mt-1 text-sm text-[#64748B]">{{ __('Plan preventive work clearly and keep the servicing rhythm visible for this equipment.') }}</p>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-[#E2E8F0] bg-[#FCFDFE] p-4">
                        <p class="text-xs uppercase tracking-[0.16em] text-[#8D9BAD]">{{ __('Configured Plans') }}</p>
                        <p class="mt-2 text-2xl font-bold text-[#0F172A]">{{ $equipment->maintenancePlans->count() }}</p>
                    </div>
                    <div class="rounded-2xl border border-[#E2E8F0] bg-[#FCFDFE] p-4">
                        <p class="text-xs uppercase tracking-[0.16em] text-[#8D9BAD]">{{ __('Latest Plan') }}</p>
                        <p class="mt-2 text-base font-semibold text-[#0F172A]">{{ $latestPlan?->plan_name ?? __('No plan yet') }}</p>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    @can('admin.equipment.maintenance-plans.store')
                        <a href="{{ route('admin.equipment.maintenance-plans.create', ['equipment_id' => $equipment->id]) }}" class="inline-flex rounded-lg bg-blue-600 hover:bg-blue-700 px-3.5 py-1.5 text-xs font-semibold text-white shadow-xs">{{ __('Create Maintenance Plan') }}</a>
                    @endcan
                    @can('admin.equipment.maintenance-plans.index')
                        <a href="{{ route('admin.equipment.maintenance-plans.index', ['filter_equipment' => $equipment->id]) }}" class="inline-flex rounded-full border border-[#CBD5E1] px-5 py-3 text-sm font-semibold text-[#475467]">{{ __('Open Plans List') }}</a>
                    @endcan
                </div>
            </div>

            <div class="col-span-12 lg:col-span-7 rounded-[28px] border border-[#E2E8F0] bg-white p-6 shadow-[0_16px_50px_rgba(15,23,42,0.06)]">
                <div class="flex items-start justify-between gap-4 flex-wrap">
                    <div>
                        <h2 class="text-xl font-bold tracking-[-0.03em] text-[#0F1B2D]">{{ __('Equipment Reports') }}</h2>
                        <p class="mt-1 text-sm text-[#64748B]">{{ __('Maintenance records, cost history, and direct access to the performance reporting workspace.') }}</p>
                    </div>
                    <div class="flex items-center gap-3 flex-wrap">
                        @can('admin.equipment.maintenance.store')
                            <a href="{{ route('admin.equipment.maintenance.create', ['equipment_id' => $equipment->id]) }}" class="inline-flex rounded-full bg-[#0F766E] px-4 py-2 text-sm font-semibold text-white">{{ __('Create Record') }}</a>
                        @endcan
                        @can('admin.equipment.maintenance.index')
                            <a href="{{ route('admin.equipment.maintenance.index', ['equipment_id' => $equipment->id]) }}" class="inline-flex rounded-full border border-[#CBD5E1] px-4 py-2 text-sm font-semibold text-[#334155]">{{ __('Open Report') }}</a>
                        @endcan
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div class="rounded-2xl bg-[#FFF7ED] p-4">
                        <p class="text-xs uppercase tracking-[0.16em] text-[#C2410C]/70">{{ __('Records Logged') }}</p>
                        <p class="mt-2 text-2xl font-bold text-[#9A3412]">{{ number_format($equipment->maintenanceRecords->count()) }}</p>
                    </div>
                    <div class="rounded-2xl bg-[#F0FDF4] p-4">
                        <p class="text-xs uppercase tracking-[0.16em] text-[#166534]/70">{{ __('Last Service') }}</p>
                        <p class="mt-2 text-sm font-semibold text-[#166534]">{{ $latestMaintenanceRecord?->service_date?->format('d M Y') ?? '—' }}</p>
                    </div>
                    <div class="rounded-2xl bg-[#EFF6FF] p-4">
                        <p class="text-xs uppercase tracking-[0.16em] text-[#1D4ED8]/70">{{ __('Latest Type') }}</p>
                        <p class="mt-2 text-sm font-semibold text-[#1E3A8A]">{{ $latestMaintenanceRecord ? str($latestMaintenanceRecord->maintenance_type)->replace('_', ' ')->title() : __('No record yet') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div id="equipment-attachments">
            @include('admin.attachments.panel', [
                'attachable' => $equipment,
                'multiple' => true,
                'siteId' => $equipment->assigned_site_id,
                'uploadRoute' => route('admin.equipment.attachments.store', $equipment),
                'destroyRouteFactory' => fn ($attachment) => route('admin.equipment.attachments.destroy', [$equipment, $attachment]),
                'uploadPermission' => 'admin.equipment.attachments.store',
                'destroyPermission' => 'admin.equipment.attachments.destroy',
            ])
        </div>
    </div>
@endsection
