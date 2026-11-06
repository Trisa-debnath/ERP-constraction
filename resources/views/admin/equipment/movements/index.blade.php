@php
    $titles = [
        'all' => __('Movements'),
        'dispatch' => __('Dispatch Records'),
        'arrival' => __('Arrival Records'),
    ];

    $descriptions = [
        'all' => __('Review the full equipment movement register across draft, approval, transit, and arrival stages.'),
        'dispatch' => __('Track outbound equipment dispatches, approvals, and source-site handover details.'),
        'arrival' => __('Track inbound equipment across transit and receipt, including arrival condition snapshots and discrepancy follow-up.'),
    ];
@endphp

@extends('admin.layouts.master')

@section('title', $titles[$recordView] ?? __('Movements'))

@push('breadcrumb')
    <x-breadcrumb current="{{ $titles[$recordView] ?? __('Movements') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        {{-- @include('admin.equipment.partials.navigation', ['recordView' => $recordView]) --}}

        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $titles[$recordView] ?? __('Movements') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ $descriptions[$recordView] ?? $descriptions['all'] }}</p>
        </div>

        @if ($recordView === 'dispatch')
            <div class="flex justify-end">
                <a href="{{ route('admin.equipment.dispatches.create') }}" class="h-11 px-5 rounded-full bg-[#0F766E] text-white inline-flex items-center">{{ __('Create Dispatch Record') }}</a>
            </div>
        @elseif ($recordView === 'arrival')
            <div class="flex justify-end">
                <a href="{{ route('admin.equipment.arrivals.create') }}" class="h-11 px-5 rounded-full bg-[#0F766E] text-white inline-flex items-center">{{ __('Create Arrival Record') }}</a>
            </div>
        @endif

        <form method="GET" action="{{ route('admin.equipment.movements.index') }}" class="grid grid-cols-12 gap-4 bg-white rounded-2xl border border-[#E2E6EA] p-5">
            <input type="hidden" name="record_view" value="{{ $recordView === 'all' ? '' : $recordView }}">
            <x-form.input name="search" label="{{ __('Search') }}" :value="request('search')" placeholder="Movement no, equipment name, code" col="col-span-12 md:col-span-6 lg:col-span-4" mb="mb-0" />
            <x-form.select2 name="equipment_id" label="{{ __('Equipment') }}" :options="collect(['' => __('All Equipment')])->merge($equipmentOptions)->toArray()" :selected="request('equipment_id')" col="col-span-12 md:col-span-6 lg:col-span-3" mb="mb-0" />
            <x-form.select2 name="site_id" label="{{ $recordView === 'arrival' ? __('Destination Site') : ($recordView === 'dispatch' ? __('Source Site') : __('Site')) }}" :options="collect(['' => __('All Sites')])->merge($sites)->toArray()" :selected="request('site_id')" col="col-span-12 md:col-span-6 lg:col-span-3" mb="mb-0" />
            <x-form.select2 name="status" label="{{ __('Status') }}" :options="collect(['' => __('All Statuses')])->merge($movementStatuses)->toArray()" :selected="request('status')" col="col-span-12 md:col-span-6 lg:col-span-2" mb="mb-0" />
            <div class="col-span-12 flex items-center justify-end gap-3 mt-2">
                <a href="{{ route('admin.equipment.movements.index', $recordView === 'all' ? [] : ['record_view' => $recordView]) }}" class="h-11 px-5 rounded-full border border-[#E2E6EA] inline-flex items-center text-[#8D9BAD]">{{ __('Reset') }}</a>
                <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center text-sm">{{ __('Filter') }}</button>
            </div>
        </form>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1680px] text-sm">
                    <thead class="bg-[#F8FAFC]">
                        <tr class="text-left text-[#64748B]">
                            <th class="px-5 py-4">{{ __('Equipment Name') }}</th>
                            <th class="px-5 py-4">{{ $recordView === 'arrival' ? __('Site Name') : __('Source Site') }}</th>
                            <th class="px-5 py-4">{{ $recordView === 'arrival' ? __('From Site') : __('Destination Site') }}</th>
                            <th class="px-5 py-4">{{ $recordView === 'arrival' ? __('Arrival Date') : __('Dispatch Date') }}</th>
                            <th class="px-5 py-4">{{ $recordView === 'arrival' ? __('Arrival Time') : __('Dispatch Time') }}</th>
                            <th class="px-5 py-4">{{ __('Mileage / Hour Meter Reading') }}</th>
                            <th class="px-5 py-4">{{ $recordView === 'arrival' ? __('Machine Condition on Arrival') : __('Machine Condition on Dispatch') }}</th>
                            <th class="px-5 py-4">{{ __('Working Status') }}</th>
                            <th class="px-5 py-4">{{ __('Movement Status') }}</th>
                            <th class="px-5 py-4">{{ $recordView === 'arrival' ? __('Received By') : __('Dispatched By') }}</th>
                            <th class="px-5 py-4">{{ __('Approved By') }}</th>
                            <th class="px-5 py-4 text-right">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($movements as $movement)
                            <tr class="border-t border-[#E2E6EA] text-[#0F172A]">
                                <td class="px-5 py-4">
                                    <div class="font-semibold">{{ $movement->equipment?->equipment_name ?? '—' }}</div>
                                    <div class="text-[#8D9BAD]">{{ $movement->equipment?->equipment_code ?? '—' }}</div>
                                    <div class="text-[#8D9BAD]">{{ $movement->movement_number }}</div>
                                </td>
                                <td class="px-5 py-4">
                                    {{ $recordView === 'arrival'
                                        ? ($movement->destinationSite?->site_name ?? __('Unassigned'))
                                        : ($movement->sourceSite?->site_name ?? __('Unassigned')) }}
                                </td>
                                <td class="px-5 py-4">
                                    {{ $recordView === 'arrival'
                                        ? ($movement->sourceSite?->site_name ?? __('Unassigned'))
                                        : ($movement->destinationSite?->site_name ?? __('Central pool / return')) }}
                                </td>
                                <td class="px-5 py-4">
                                    {{ $recordView === 'arrival'
                                        ? ($movement->received_at?->format('d M Y') ?? $movement->movement_date?->format('d M Y') ?? '—')
                                        : ($movement->movement_date?->format('d M Y') ?? '—') }}
                                </td>
                                <td class="px-5 py-4">
                                    {{ $recordView === 'arrival'
                                        ? ($movement->received_at?->format('h:i A') ?? ($movement->movement_time ? \Illuminate\Support\Carbon::parse($movement->movement_time)->format('h:i A') : '—'))
                                        : (\Illuminate\Support\Carbon::parse($movement->movement_time)->format('h:i A')) }}
                                </td>
                                <td class="px-5 py-4">
                                    <div>{{ __('Mileage') }}: {{ $recordView === 'arrival'
                                        ? ($movement->receipt_mileage_reading !== null
                                            ? number_format((float) $movement->receipt_mileage_reading, 2)
                                            : ($movement->mileage_reading !== null ? number_format((float) $movement->mileage_reading, 2) : '—'))
                                        : ($movement->mileage_reading !== null ? number_format((float) $movement->mileage_reading, 2) : '—') }}</div>
                                    <div class="text-[#8D9BAD]">{{ __('Hour Meter') }}: {{ $recordView === 'arrival'
                                        ? ($movement->receipt_hour_meter_reading !== null
                                            ? number_format((float) $movement->receipt_hour_meter_reading, 2)
                                            : ($movement->hour_meter_reading !== null ? number_format((float) $movement->hour_meter_reading, 2) : '—'))
                                        : ($movement->hour_meter_reading !== null ? number_format((float) $movement->hour_meter_reading, 2) : '—') }}</div>
                                </td>
                                <td class="px-5 py-4 capitalize">
                                    {{ $recordView === 'arrival'
                                        ? ($movement->receipt_condition
                                            ? str($movement->receipt_condition->value)->replace('_', ' ')->title()
                                            : ($movement->machine_condition ? str($movement->machine_condition->value)->replace('_', ' ')->title() : '—'))
                                        : ($movement->machine_condition ? str($movement->machine_condition->value)->replace('_', ' ')->title() : '—') }}
                                </td>
                                <td class="px-5 py-4 capitalize">
                                    {{ $recordView === 'arrival'
                                        ? ($movement->receipt_working_status
                                            ? str($movement->receipt_working_status->value)->replace('_', ' ')->title()
                                            : ($movement->working_status ? str($movement->working_status->value)->replace('_', ' ')->title() : '—'))
                                        : ($movement->working_status ? str($movement->working_status->value)->replace('_', ' ')->title() : '—') }}
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full bg-[#F8FAFC] px-3 py-1 text-xs font-medium text-[#475467] border border-[#E2E8F0] capitalize">
                                        {{ str($movement->status?->value ?? $movement->status)->replace('_', ' ') }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    {{ $recordView === 'arrival'
                                        ? ($movement->receiver?->name ?? '—')
                                        : ($movement->dispatcher?->name ?? $movement->creator?->name ?? '—') }}
                                </td>
                                <td class="px-5 py-4">
                                    {{ $movement->approver?->name ?? '—' }}
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('admin.equipment.movements.show', [$movement->equipment, $movement]) }}" class="text-[#0F766E] font-medium">{{ __('View Record') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="14" class="px-5 py-10 text-center text-[#8D9BAD]">{{ __('No movement records found.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-4 border-t border-[#E2E6EA]">
                {{ $movements->links() }}
            </div>
        </div>
    </div>
@endsection
