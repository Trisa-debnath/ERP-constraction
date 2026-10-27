@extends('admin.layouts.master')

@section('title', __('Labour Summary Report'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Labour Summary') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Labour Summary Report') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Weekly payroll totals across sites.') }}</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-4"><div class="text-[#8D9BAD] text-xs">{{ __('Payrolls') }}</div><div class="text-lg font-bold">{{ $totals['payrolls'] }}</div></div>
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-4"><div class="text-[#8D9BAD] text-xs">{{ __('Wage Lines') }}</div><div class="text-lg font-bold">{{ $totals['total_lines'] }}</div></div>
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-4"><div class="text-[#8D9BAD] text-xs">{{ __('Total Wage') }}</div><div class="text-lg font-bold text-[#059669]">{{ number_format($totals['total_amount'], 2) }}</div></div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[900px]">
                    <thead>
                        <tr class="text-left text-[#8D9BAD] border-b border-[#E2E6EA] bg-[#F8FAFC]">
                            <th class="px-4 py-3">{{ __('Payroll') }}</th>
                            <th class="px-4 py-3">{{ __('Site') }}</th>
                            <th class="px-4 py-3">{{ __('Week') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('Workers') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('Total Wage') }}</th>
                            <th class="px-4 py-3">{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($payrolls as $payroll)
                            <tr class="border-b border-[#F1F5F9]">
                                <td class="px-4 py-3 font-semibold">{{ $payroll->payroll_number }}</td>
                                <td class="px-4 py-3">{{ $payroll->site?->site_name }}</td>
                                <td class="px-4 py-3">{{ optional($payroll->week_start)->format('d M') }} → {{ optional($payroll->week_end)->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-right">{{ $payroll->lines_count }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format((float) $payroll->total_amount, 2) }}</td>
                                <td class="px-4 py-3">{{ ucwords($payroll->status?->value ?? '') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-6 text-center text-[#8D9BAD]">{{ __('No payrolls found.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
