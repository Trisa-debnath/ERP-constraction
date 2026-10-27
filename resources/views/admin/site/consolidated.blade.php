@extends('admin.layouts.master')

@section('title', __('Site Overview'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Sites'), 'url' => route('admin.sites.index')]]" current="{{ __('Site Overview') }}" />
@endpush

@php
    $card = 'bg-white rounded-2xl border border-[#E2E6EA] p-6';
    $th = 'text-left text-[#8D9BAD] border-b border-[#E2E6EA]';
@endphp

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $site->site_name }} — {{ __('Consolidated Overview') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ $site->site_code }} · {{ $site->project?->project_name }}</p>
            </div>
            <a href="{{ route('admin.sites.show', $site) }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#0f172a] hover:bg-[#F1F3F5] inline-flex items-center">{{ __('Back to Site') }}</a>
        </div>

        {{-- Summary counters --}}
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
            @foreach ([
                __('Materials') => $materials->count(),
                __('Equipment') => $equipment->count(),
                __('Low Stock') => $lowStockAlerts->count(),
                __('Material Reqs') => $materialRequests->count(),
                __('Purchase Reqs') => $purchaseRequests->count(),
                __('Contracts') => $contracts->count(),
                __('Labourers') => $labourers->count(),
            ] as $label => $count)
                <div class="{{ $card }} !p-4">
                    <div class="text-[#8D9BAD] text-xs">{{ $label }}</div>
                    <div class="text-2xl font-bold text-[#0f172a]">{{ $count }}</div>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Materials at site --}}
            <div class="{{ $card }}">
                <h2 class="text-lg font-bold text-[#0f172a] mb-4">{{ __('Materials at Site') }}</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead><tr class="{{ $th }}"><th class="py-2">{{ __('Material') }}</th><th class="py-2 text-right">{{ __('On Hand') }}</th><th class="py-2 text-right">{{ __('Reorder') }}</th></tr></thead>
                        <tbody>
                            @forelse ($materials as $stock)
                                <tr class="border-b border-[#F1F5F9]">
                                    <td class="py-2">{{ $stock->material?->material_name ?? '—' }}</td>
                                    <td class="py-2 text-right">{{ number_format((float) $stock->quantity_on_hand, 2) }}</td>
                                    <td class="py-2 text-right">{{ number_format((float) $stock->reorder_level, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-3 text-center text-[#8D9BAD]">{{ __('No stock records.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Equipment at site --}}
            <div class="{{ $card }}">
                <h2 class="text-lg font-bold text-[#0f172a] mb-4">{{ __('Equipment at Site') }}</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead><tr class="{{ $th }}"><th class="py-2">{{ __('Equipment') }}</th><th class="py-2">{{ __('Working Status') }}</th></tr></thead>
                        <tbody>
                            @forelse ($equipment as $eq)
                                <tr class="border-b border-[#F1F5F9]">
                                    <td class="py-2">{{ $eq->equipment_name }} <span class="text-[#8D9BAD]">({{ $eq->equipment_code }})</span></td>
                                    <td class="py-2">{{ ucwords(str_replace('_', ' ', $eq->working_status?->value ?? '—')) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="py-3 text-center text-[#8D9BAD]">{{ __('No equipment assigned.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Low stock alerts --}}
            <div class="{{ $card }}">
                <h2 class="text-lg font-bold text-[#0f172a] mb-4">{{ __('Low Stock Alerts') }}</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead><tr class="{{ $th }}"><th class="py-2">{{ __('Material') }}</th><th class="py-2">{{ __('Type') }}</th><th class="py-2">{{ __('Status') }}</th></tr></thead>
                        <tbody>
                            @forelse ($lowStockAlerts as $alert)
                                <tr class="border-b border-[#F1F5F9]">
                                    <td class="py-2">{{ $alert->material?->material_name ?? '—' }}</td>
                                    <td class="py-2">{{ ucwords(str_replace('_', ' ', $alert->type?->value ?? $alert->type ?? '—')) }}</td>
                                    <td class="py-2">{{ ucwords(str_replace('_', ' ', $alert->status?->value ?? $alert->status ?? '—')) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-3 text-center text-[#8D9BAD]">{{ __('No open alerts.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Open requests --}}
            <div class="{{ $card }}">
                <h2 class="text-lg font-bold text-[#0f172a] mb-4">{{ __('Open Requests') }}</h2>
                <div class="space-y-4">
                    <div>
                        <div class="text-[#8D9BAD] text-xs mb-1">{{ __('Material Requests') }}</div>
                        @forelse ($materialRequests as $req)
                            <div class="flex justify-between border-b border-[#F1F5F9] py-1 text-sm">
                                <span>{{ $req->issue_request_number }}</span>
                                <span class="text-[#8D9BAD]">{{ ucwords(str_replace('_', ' ', $req->status?->value ?? '—')) }}</span>
                            </div>
                        @empty
                            <div class="text-[#8D9BAD] text-sm">{{ __('None.') }}</div>
                        @endforelse
                    </div>
                    <div>
                        <div class="text-[#8D9BAD] text-xs mb-1">{{ __('Purchase Requests') }}</div>
                        @forelse ($purchaseRequests as $req)
                            <div class="flex justify-between border-b border-[#F1F5F9] py-1 text-sm">
                                <span>{{ $req->reorder_number }}</span>
                                <span class="text-[#8D9BAD]">{{ ucwords(str_replace('_', ' ', $req->status?->value ?? '—')) }}</span>
                            </div>
                        @empty
                            <div class="text-[#8D9BAD] text-sm">{{ __('None.') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Subcontractors --}}
            <div class="{{ $card }}">
                <h2 class="text-lg font-bold text-[#0f172a] mb-4">{{ __('Subcontractors') }}</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead><tr class="{{ $th }}"><th class="py-2">{{ __('Contract') }}</th><th class="py-2">{{ __('Subcontractor') }}</th><th class="py-2 text-right">{{ __('Value') }}</th></tr></thead>
                        <tbody>
                            @forelse ($contracts as $contract)
                                <tr class="border-b border-[#F1F5F9]">
                                    <td class="py-2">{{ $contract->contract_number }}</td>
                                    <td class="py-2">{{ $contract->subcontractor?->name }}</td>
                                    <td class="py-2 text-right">{{ number_format((float) $contract->contract_value, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-3 text-center text-[#8D9BAD]">{{ __('No contracts.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Labourers --}}
            <div class="{{ $card }}">
                <h2 class="text-lg font-bold text-[#0f172a] mb-4">{{ __('Casual Labour') }}</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead><tr class="{{ $th }}"><th class="py-2">{{ __('Labourer') }}</th><th class="py-2">{{ __('Skill') }}</th><th class="py-2 text-right">{{ __('Daily Rate') }}</th></tr></thead>
                        <tbody>
                            @forelse ($labourers as $labourer)
                                <tr class="border-b border-[#F1F5F9]">
                                    <td class="py-2">{{ $labourer->name }} <span class="text-[#8D9BAD]">({{ $labourer->labour_code }})</span></td>
                                    <td class="py-2">{{ ucwords($labourer->skill_type?->value ?? '—') }}</td>
                                    <td class="py-2 text-right">{{ number_format((float) $labourer->daily_rate, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-3 text-center text-[#8D9BAD]">{{ __('No labourers assigned.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
