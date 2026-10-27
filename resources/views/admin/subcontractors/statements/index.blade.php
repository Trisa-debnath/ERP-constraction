@extends('admin.layouts.master')

@section('title', __('Subcontractor Statements'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Statements') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Subcontractor Statements') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Certified, paid, retained and withheld totals per contract.') }}</p>
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[1000px]">
                    <thead>
                        <tr class="text-left text-[#8D9BAD] border-b border-[#E2E6EA] bg-[#F8FAFC]">
                            <th class="px-4 py-3">{{ __('Contract') }}</th>
                            <th class="px-4 py-3">{{ __('Subcontractor') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('Contract Value') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('Certified') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('Paid') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('Retained') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('Withheld') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('Outstanding') }}</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            <tr class="border-b border-[#F1F5F9]">
                                <td class="px-4 py-3 font-semibold">{{ $row['contract']->contract_number }}</td>
                                <td class="px-4 py-3">{{ $row['contract']->subcontractor?->name }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format($row['statement']['contract_value'], 2) }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format($row['statement']['total_certified'], 2) }}</td>
                                <td class="px-4 py-3 text-right text-[#059669]">{{ number_format($row['statement']['total_paid'], 2) }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format($row['statement']['retention_held'], 2) }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format($row['statement']['total_withheld'], 2) }}</td>
                                <td class="px-4 py-3 text-right font-semibold">{{ number_format($row['statement']['outstanding'], 2) }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.subcontractors.statements.show', $row['contract']) }}" class="text-[#0EA5E9] font-medium">{{ __('View') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="px-4 py-6 text-center text-[#8D9BAD]">{{ __('No contracts found.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
