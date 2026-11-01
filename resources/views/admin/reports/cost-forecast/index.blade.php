@extends('admin.layouts.master')

@section('title', __('AI Cost Overrun Prediction & Material Waste'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Cost Overrun Prediction') }}" />
@endpush

@php
    $cardClasses = 'bg-white rounded-2xl border border-[#E2E6EA] p-5 shadow-sm';
    $thClasses = 'px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-[#64748B] bg-[#F8FAFC] border-b border-[#E2E6EA]';
    $tdClasses = 'px-4 py-3.5 text-sm border-b border-[#F1F5F9] text-[#334155]';
@endphp

@section('content')
    <div class="page__body p-6 space-y-6">
        {{-- Page Header --}}
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]">
                        <svg class="w-3.5 h-3.5 text-[#D97706]" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd" />
                        </svg>
                        {{ __('Intelligent Forecasting Engine') }}
                    </span>
                    <span class="text-xs text-[#94A3B8]">• ANSI/PMI 19-006 EVM Standard</span>
                </div>
                <h1 class="text-2xl font-bold text-[#0F172A] mt-2">{{ __('AI Cost Overrun Prediction & Material Waste') }}</h1>
                <p class="text-[#64748B] text-sm mt-1">
                    {{ __('Real-time Earned Value Management (EVM), budget excess forecasting, and material variance detection across sites.') }}
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.reports.cost-forecast.print', array_merge($filters, ['tab' => $activeTab])) }}" target="_blank"
                    class="h-10 px-5 rounded-full border border-[#E2E6EA] bg-white text-[#475467] hover:bg-[#F8FAFC] font-medium text-sm inline-flex items-center gap-2 transition">
                    <svg class="w-4 h-4 text-[#64748B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    {{ __('Print Report') }}
                </a>
            </div>
        </div>

        {{-- Feature Mode Tabs --}}
        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-2 shadow-sm">
            <div class="flex gap-2 flex-wrap">
                <a href="{{ route('admin.reports.cost-forecast.index', array_merge($filters, ['tab' => 'cost_forecast'])) }}"
                    class="px-5 py-2.5 rounded-xl text-sm font-semibold inline-flex items-center gap-2 transition {{ $activeTab === 'cost_forecast' ? 'bg-[#0F172A] text-white shadow-sm' : 'bg-[#F8FAFC] text-[#64748B] hover:bg-[#F1F5F9]' }}">
                    <svg class="w-4 h-4 {{ $activeTab === 'cost_forecast' ? 'text-amber-400' : 'text-[#94A3B8]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    {{ __('Cost Overrun Prediction (EVM)') }}
                    @if ($criticalCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-rose-500 text-white">{{ $criticalCount }} Alert</span>
                    @endif
                </a>
                <a href="{{ route('admin.reports.cost-forecast.index', array_merge($filters, ['tab' => 'material_waste'])) }}"
                    class="px-5 py-2.5 rounded-xl text-sm font-semibold inline-flex items-center gap-2 transition {{ $activeTab === 'material_waste' ? 'bg-[#0F172A] text-white shadow-sm' : 'bg-[#F8FAFC] text-[#64748B] hover:bg-[#F1F5F9]' }}">
                    <svg class="w-4 h-4 {{ $activeTab === 'material_waste' ? 'text-amber-400' : 'text-[#94A3B8]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    {{ __('Smart Material Waste & Shrinkage') }}
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-[#E2E8F0] text-[#475467]">{{ $materialWaste->count() }} Items</span>
                </a>
            </div>
        </div>

        {{-- Filters Section --}}
        <form method="GET" action="{{ route('admin.reports.cost-forecast.index') }}" class="bg-white rounded-2xl border border-[#E2E6EA] p-6 shadow-sm">
            <input type="hidden" name="tab" value="{{ $activeTab }}">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#475467] uppercase mb-1.5">{{ __('Project') }}</label>
                    <select name="project_id" class="w-full h-11 rounded-xl border border-[#CBD5E1] px-3.5 text-sm text-[#0F172A] bg-white focus:outline-none focus:ring-2 focus:ring-[#FF6A00]">
                        <option value="">{{ __('All Projects') }}</option>
                        @foreach ($filterOptions['projects'] as $p)
                            <option value="{{ $p->id }}" {{ ($filters['project_id'] ?? null) == $p->id ? 'selected' : '' }}>
                                {{ $p->project_name }} ({{ $p->project_code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#475467] uppercase mb-1.5">{{ __('Site') }}</label>
                    <select name="site_id" class="w-full h-11 rounded-xl border border-[#CBD5E1] px-3.5 text-sm text-[#0F172A] bg-white focus:outline-none focus:ring-2 focus:ring-[#FF6A00]">
                        <option value="">{{ __('All Sites') }}</option>
                        @foreach ($filterOptions['sites'] as $s)
                            <option value="{{ $s->id }}" {{ ($filters['site_id'] ?? null) == $s->id ? 'selected' : '' }}>
                                {{ $s->site_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#475467] uppercase mb-1.5">{{ __('Risk Classification') }}</label>
                    <select name="risk_level" class="w-full h-11 rounded-xl border border-[#CBD5E1] px-3.5 text-sm text-[#0F172A] bg-white focus:outline-none focus:ring-2 focus:ring-[#FF6A00]">
                        @foreach ($filterOptions['riskLevels'] as $val => $label)
                            <option value="{{ $val }}" {{ ($filters['risk_level'] ?? 'all') === $val ? 'selected' : '' }}>
                                {{ __($label) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#475467] uppercase mb-1.5">{{ __('Site Status') }}</label>
                    <select name="status" class="w-full h-11 rounded-xl border border-[#CBD5E1] px-3.5 text-sm text-[#0F172A] bg-white focus:outline-none focus:ring-2 focus:ring-[#FF6A00]">
                        <option value="">{{ __('All Statuses') }}</option>
                        @foreach ($filterOptions['statuses'] as $val => $label)
                            <option value="{{ $val }}" {{ ($filters['status'] ?? null) === $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex items-center justify-between gap-3 mt-4 pt-4 border-t border-[#F1F5F9] flex-wrap">
                <div class="text-xs text-[#94A3B8]">
                    {{ __('Showing active sites with real-time actual cost reconciliation.') }}
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.reports.cost-forecast.index', ['tab' => $activeTab]) }}"
                        class="h-10 px-5 rounded-full border border-[#CBD5E1] text-[#64748B] hover:bg-[#F8FAFC] font-medium text-sm inline-flex items-center transition">
                        {{ __('Reset') }}
                    </a>
                    <button type="submit"
                        class="h-10 px-6 rounded-full bg-[#0F172A] text-white hover:bg-[#1E293B] font-medium text-sm inline-flex items-center gap-1.5 shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        {{ __('Apply Filters') }}
                    </button>
                </div>
            </div>
        </form>

        {{-- KPI Summary Cards Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($summaryCards as $card)
                <div class="{{ $cardClasses }}">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#64748B]">{{ __($card['label']) }}</p>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $card['badge_color'] }}">
                            {{ $card['badge'] }}
                        </span>
                    </div>
                    <p class="text-2xl font-bold text-[#0F172A] tracking-tight">{{ $card['value'] }}</p>
                    <p class="text-xs text-[#94A3B8] mt-1.5">{{ __($card['description']) }}</p>
                </div>
            @endforeach
        </div>

        @if ($activeTab === 'cost_forecast')
            {{-- Early Warning Banner --}}
            @if ($criticalCount > 0)
                <div class="rounded-2xl border border-red-200 bg-red-50 p-5 flex items-start gap-4 shadow-sm">
                    <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center shrink-0 text-red-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-sm font-bold text-red-800">{{ __('Critical Budget Overrun Warning Detected') }}</h3>
                        <p class="text-xs text-red-700 leading-relaxed">
                            {{ __(':count site(s) are displaying a Cost Performance Index (CPI) below 0.85 or projected budget excess. At current pace, project completion costs will exceed authorized budgets. Immediate audit on subcontractor claims and material store issuances is advised.', ['count' => $criticalCount]) }}
                        </p>
                    </div>
                </div>
            @else
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 flex items-start gap-4 shadow-sm">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center shrink-0 text-emerald-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-sm font-bold text-emerald-800">{{ __('Budget Performance Stable') }}</h3>
                        <p class="text-xs text-emerald-700 leading-relaxed">
                            {{ __('All active sites are operating within planned cost variance thresholds. No critical budget overruns projected across the current portfolio.') }}
                        </p>
                    </div>
                </div>
            @endif

            {{-- Main Cost Overrun Prediction Table --}}
            <div class="bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden shadow-sm">
                <div class="p-5 border-b border-[#E2E6EA] flex items-center justify-between flex-wrap gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-[#0F172A]">{{ __('Site-by-Site Cost Overrun Predictions') }}</h2>
                        <p class="text-xs text-[#64748B] mt-0.5">{{ __('Comparison of Budget (BAC), Incurred Expenses (AC), Earned Value (EV), and Final Cost Forecast (EAC).') }}</p>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-[#64748B]">
                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-emerald-500"></span> {{ __('On Track (CPI ≥ 1.0)') }}
                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-amber-500 ml-2"></span> {{ __('Warning (0.85 - 0.99)') }}
                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-red-500 ml-2"></span> {{ __('Critical (< 0.85)') }}
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1300px] text-left border-collapse">
                        <thead>
                            <tr>
                                <th class="{{ $thClasses }}">{{ __('Site & Project') }}</th>
                                <th class="{{ $thClasses }} text-right">{{ __('Budget (BAC)') }}</th>
                                <th class="{{ $thClasses }} text-center">{{ __('Work Progress') }}</th>
                                <th class="{{ $thClasses }} text-right">{{ __('Actual Cost (AC)') }}</th>
                                <th class="{{ $thClasses }} text-right">{{ __('Earned Value (EV)') }}</th>
                                <th class="{{ $thClasses }} text-center">{{ __('CPI / SPI') }}</th>
                                <th class="{{ $thClasses }} text-right">{{ __('Forecasted Cost (EAC)') }}</th>
                                <th class="{{ $thClasses }} text-right">{{ __('Overrun / Savings') }}</th>
                                <th class="{{ $thClasses }} text-center">{{ __('Risk Status') }}</th>
                                <th class="{{ $thClasses }} w-80">{{ __('AI Diagnostic & Recommendation') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F1F5F9]">
                            @forelse ($siteForecasts as $row)
                                <tr class="hover:bg-[#F8FAFC] transition">
                                    {{-- Site & Project --}}
                                    <td class="{{ $tdClasses }}">
                                        <div class="font-bold text-[#0F172A]">{{ $row['site_name'] }}</div>
                                        <div class="text-xs text-[#64748B] mt-0.5">{{ $row['site_code'] }} • {{ $row['project_name'] }}</div>
                                        <div class="text-[11px] text-[#94A3B8] mt-0.5">
                                            {{ __('Mgr:') }} <span class="text-[#475467] font-medium">{{ $row['site_manager'] }}</span>
                                        </div>
                                    </td>

                                    {{-- Budget (BAC) --}}
                                    <td class="{{ $tdClasses }} text-right">
                                        <div class="font-bold text-[#0F172A]">৳{{ number_format($row['bac'], 2) }}</div>
                                        <div class="text-[11px] text-[#94A3B8]">{{ ucfirst($row['status']) }}</div>
                                    </td>

                                    {{-- Work Progress --}}
                                    <td class="{{ $tdClasses }} text-center">
                                        <div class="inline-flex flex-col items-center">
                                            <div class="font-bold text-sm text-[#0F172A]">{{ number_format($row['actual_progress'], 1) }}%</div>
                                            <div class="w-24 bg-[#E2E8F0] h-1.5 rounded-full mt-1 overflow-hidden">
                                                <div class="h-full {{ $row['actual_progress'] >= $row['planned_progress'] ? 'bg-emerald-500' : 'bg-amber-500' }}"
                                                    style="width: {{ min(100, $row['actual_progress']) }}%"></div>
                                            </div>
                                            <div class="text-[10px] text-[#94A3B8] mt-1">
                                                {{ __('Planned:') }} {{ number_format($row['planned_progress'], 1) }}%
                                                @if ($row['delay_days'] > 0)
                                                    <span class="text-red-500 font-medium">(-{{ $row['delay_days'] }}d)</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Actual Cost (AC) with breakdown --}}
                                    <td class="{{ $tdClasses }} text-right">
                                        <div class="font-bold text-[#0F172A]">৳{{ number_format($row['actual_cost'], 2) }}</div>
                                        <div class="text-[11px] text-[#64748B] mt-1 flex flex-col items-end gap-0.5">
                                            <span>Mat: ৳{{ number_format($row['cost_breakdown']['material'], 0) }}</span>
                                            <span>Sub: ৳{{ number_format($row['cost_breakdown']['subcontractor'], 0) }}</span>
                                            <span>Labour: ৳{{ number_format($row['cost_breakdown']['casual_labour'] + $row['cost_breakdown']['permanent_labour'], 0) }}</span>
                                        </div>
                                    </td>

                                    {{-- Earned Value (EV) --}}
                                    <td class="{{ $tdClasses }} text-right">
                                        <div class="font-semibold text-[#0F172A]">৳{{ number_format($row['earned_value'], 2) }}</div>
                                        <div class="text-[11px] text-[#94A3B8] mt-0.5">
                                            {{ __('PV:') }} ৳{{ number_format($row['pv'], 0) }}
                                        </div>
                                    </td>

                                    {{-- CPI / SPI Indices --}}
                                    <td class="{{ $tdClasses }} text-center">
                                        <div class="inline-flex flex-col items-center gap-1">
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $row['cpi'] >= 1.0 ? 'bg-emerald-100 text-emerald-800' : ($row['cpi'] >= 0.85 ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">
                                                CPI: {{ number_format($row['cpi'], 2) }}
                                            </span>
                                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $row['spi'] >= 0.95 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                                SPI: {{ number_format($row['spi'], 2) }}
                                            </span>
                                        </div>
                                    </td>

                                    {{-- Forecasted Cost (EAC) --}}
                                    <td class="{{ $tdClasses }} text-right">
                                        <div class="font-bold text-[#0F172A]">৳{{ number_format($row['eac'], 2) }}</div>
                                        <div class="text-[11px] text-[#64748B] mt-0.5">
                                            {{ __('ETC:') }} ৳{{ number_format($row['etc'], 0) }}
                                        </div>
                                    </td>

                                    {{-- Overrun / Savings --}}
                                    <td class="{{ $tdClasses }} text-right">
                                        @if ($row['vac'] < 0)
                                            <div class="font-bold text-red-600 text-sm">
                                                +৳{{ number_format(abs($row['vac']), 2) }}
                                            </div>
                                            <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-800">
                                                {{ $row['overrun_percentage'] }}% OVERRUN
                                            </span>
                                        @elseif ($row['vac'] > 0 && $row['actual_progress'] > 0)
                                            <div class="font-bold text-emerald-600 text-sm">
                                                -৳{{ number_format($row['vac'], 2) }}
                                            </div>
                                            <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                                UNDER BUDGET
                                            </span>
                                        @else
                                            <div class="text-[#94A3B8] text-sm font-medium">৳0.00</div>
                                            <span class="text-[10px] text-[#94A3B8]">BASELINE</span>
                                        @endif
                                    </td>

                                    {{-- Risk Status --}}
                                    <td class="{{ $tdClasses }} text-center">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $row['risk_color'] }}">
                                            {{ $row['risk_badge'] }}
                                        </span>
                                    </td>

                                    {{-- AI Diagnostic & Recommendation --}}
                                    <td class="{{ $tdClasses }}">
                                        <div class="p-2.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-xs text-[#334155] leading-relaxed">
                                            <div class="flex items-center gap-1.5 font-bold text-[#0F172A] mb-1">
                                                <svg class="w-3.5 h-3.5 text-[#FF6A00]" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M10 2a8 8 0 100 16 8 8 0 000-16zm.75 11.25a.75.75 0 01-1.5 0v-4.5a.75.75 0 011.5 0v4.5zm0-6.75a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                                                </svg>
                                                {{ __('EVM Diagnostic') }}
                                            </div>
                                            {{ $row['ai_insight'] }}
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-6 py-10 text-center text-[#94A3B8]">
                                        {{ __('No sites matching current filter criteria.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            {{-- Material Waste & Shrinkage Section --}}
            <div class="bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden shadow-sm">
                <div class="p-5 border-b border-[#E2E6EA] flex items-center justify-between flex-wrap gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-[#0F172A]">{{ __('Smart Material Waste & Shrinkage Detection') }}</h2>
                        <p class="text-xs text-[#64748B] mt-0.5">{{ __('Identifies material quantities issued vs returned, physical inventory count shrinkage, and estimated financial impact.') }}</p>
                    </div>
                    <div class="text-xs text-[#64748B]">
                        {{ __('Formula: (Shrinkage Qty + Damaged Qty) × Average Purchase Cost') }}
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1200px] text-left border-collapse">
                        <thead>
                            <tr>
                                <th class="{{ $thClasses }}">{{ __('Material') }}</th>
                                <th class="{{ $thClasses }}">{{ __('Site & Store') }}</th>
                                <th class="{{ $thClasses }} text-right">{{ __('Stock On Hand') }}</th>
                                <th class="{{ $thClasses }} text-right">{{ __('Issued') }}</th>
                                <th class="{{ $thClasses }} text-right">{{ __('Returned') }}</th>
                                <th class="{{ $thClasses }} text-right">{{ __('Net Consumed') }}</th>
                                <th class="{{ $thClasses }} text-right">{{ __('Shrinkage / Discrepancy') }}</th>
                                <th class="{{ $thClasses }} text-right">{{ __('Avg Unit Cost') }}</th>
                                <th class="{{ $thClasses }} text-right">{{ __('Financial Loss') }}</th>
                                <th class="{{ $thClasses }} text-center">{{ __('Waste Status') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F1F5F9]">
                            @forelse ($materialWaste as $waste)
                                <tr class="hover:bg-[#F8FAFC] transition">
                                    <td class="{{ $tdClasses }}">
                                        <div class="font-bold text-[#0F172A]">{{ $waste['material_name'] }}</div>
                                        <div class="text-xs text-[#64748B]">{{ $waste['material_code'] }}</div>
                                    </td>
                                    <td class="{{ $tdClasses }}">
                                        <div class="font-medium text-[#0F172A]">{{ $waste['site_name'] }}</div>
                                        <div class="text-xs text-[#64748B]">{{ $waste['store_name'] }}</div>
                                    </td>
                                    <td class="{{ $tdClasses }} text-right font-medium">
                                        {{ number_format($waste['quantity_on_hand'], 2) }} {{ $waste['unit'] }}
                                    </td>
                                    <td class="{{ $tdClasses }} text-right">
                                        {{ number_format($waste['issued_qty'], 2) }} {{ $waste['unit'] }}
                                    </td>
                                    <td class="{{ $tdClasses }} text-right text-emerald-600">
                                        {{ number_format($waste['returned_qty'], 2) }} {{ $waste['unit'] }}
                                    </td>
                                    <td class="{{ $tdClasses }} text-right font-semibold">
                                        {{ number_format($waste['net_consumed_qty'], 2) }} {{ $waste['unit'] }}
                                    </td>
                                    <td class="{{ $tdClasses }} text-right">
                                        @if ($waste['total_loss_qty'] > 0)
                                            <span class="font-bold text-rose-600">
                                                -{{ number_format($waste['total_loss_qty'], 2) }} {{ $waste['unit'] }}
                                            </span>
                                            <div class="text-[10px] text-[#94A3B8]">
                                                ({{ $waste['loss_ratio_percent'] }}% loss)
                                            </div>
                                        @else
                                            <span class="text-[#94A3B8]">—</span>
                                        @endif
                                    </td>
                                    <td class="{{ $tdClasses }} text-right">
                                        ৳{{ number_format($waste['average_cost'], 2) }}
                                    </td>
                                    <td class="{{ $tdClasses }} text-right">
                                        @if ($waste['financial_loss'] > 0)
                                            <span class="font-bold text-rose-600">
                                                ৳{{ number_format($waste['financial_loss'], 2) }}
                                            </span>
                                        @else
                                            <span class="text-[#94A3B8]">৳0.00</span>
                                        @endif
                                    </td>
                                    <td class="{{ $tdClasses }} text-center">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold border {{ $waste['status_color'] }}">
                                            {{ $waste['status_label'] }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-6 py-10 text-center text-[#94A3B8]">
                                        {{ __('No material waste or inventory transactions found.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- Methodology & Explanation Card --}}
        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 shadow-sm">
            <h3 class="text-sm font-bold text-[#0F172A] uppercase tracking-wider mb-3">{{ __('How the Prediction & Waste Detection Engine Operates') }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs text-[#64748B] leading-relaxed">
                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0]">
                    <div class="font-bold text-[#0F172A] mb-1.5 flex items-center gap-1.5">
                        <span class="w-5 h-5 rounded-full bg-[#E2E8F0] flex items-center justify-center text-[10px] font-bold">1</span>
                        {{ __('Earned Value Cost Index (CPI)') }}
                    </div>
                    <p>{{ __('Calculated as EV / AC. A CPI of 1.0 means budget spending perfectly aligns with work achieved. A CPI < 1.0 triggers an automated cost overrun warning.') }}</p>
                </div>
                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0]">
                    <div class="font-bold text-[#0F172A] mb-1.5 flex items-center gap-1.5">
                        <span class="w-5 h-5 rounded-full bg-[#E2E8F0] flex items-center justify-center text-[10px] font-bold">2</span>
                        {{ __('Final Cost Forecast (EAC)') }}
                    </div>
                    <p>{{ __('Estimate at Completion projects total expenditure at project finish line based on current burn efficiency: EAC = BAC / CPI. Variance (VAC) flags the exact excess amount.') }}</p>
                </div>
                <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0]">
                    <div class="font-bold text-[#0F172A] mb-1.5 flex items-center gap-1.5">
                        <span class="w-5 h-5 rounded-full bg-[#E2E8F0] flex items-center justify-center text-[10px] font-bold">3</span>
                        {{ __('Financial Loss on Material Waste') }}
                    </div>
                    <p>{{ __('Discrepancies between physical counts and system balances (shrinkage) plus transit damages are multiplied by store moving average costs to calculate verified financial loss.') }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
