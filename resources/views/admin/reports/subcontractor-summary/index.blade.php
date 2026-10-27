@extends('admin.layouts.master')

@section('title', __('Subcontractor Summary Report'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Subcontractor Summary') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Subcontractor Summary Report') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Certified, paid, retained and withheld across all contracts.') }}</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach ([
                __('Contract Value') => $totals['contract_value'],
                __('Certified') => $totals['total_certified'],
                __('Paid') => $totals['total_paid'],
                __('Retention Held') => $totals['retention_held'],
                __('Withheld') => $totals['total_withheld'],
                __('Outstanding') => $totals['outstanding'],
            ] as $label => $value)
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-4">
                    <div class="text-[#8D9BAD] text-xs">{{ $label }}</div>
                    <div class="text-lg font-bold text-[#0f172a]">{{ number_format((float) $value, 2) }}</div>
                </div>
            @endforeach
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[1000px]">
                    <thead>
                        <tr class="text-left text-[#8D9BAD] border-b border-[#E2E6EA] bg-[#F8FAFC]">
                            <th class="px-4 py-3">{{ __('Contract') }}</th>
                            <th class="px-4 py-3">{{ __('Subcontractor') }}</th>
                            <th class="px-4 py-3">{{ __('Site') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('Certified') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('Paid') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('Retained') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('Outstanding') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            <tr class="border-b border-[#F1F5F9]">
                                <td class="px-4 py-3 font-semibold">{{ $row['contract']->contract_number }}</td>
                                <td class="px-4 py-3">{{ $row['contract']->subcontractor?->name }}</td>
                                <td class="px-4 py-3">{{ $row['contract']->site?->site_name }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format($row['statement']['total_certified'], 2) }}</td>
                                <td class="px-4 py-3 text-right text-[#059669]">{{ number_format($row['statement']['total_paid'], 2) }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format($row['statement']['retention_held'], 2) }}</td>
                                <td class="px-4 py-3 text-right font-semibold">{{ number_format($row['statement']['outstanding'], 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-6 text-center text-[#8D9BAD]">{{ __('No contracts found.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
