@extends('admin.layouts.master')

@section('title', __('Contract Statement'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Contract Statement') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $contract->contract_number }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ $contract->subcontractor?->name }} · {{ $contract->site?->site_name }}</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach ([
                __('Contract Value') => $statement['contract_value'],
                __('Certified') => $statement['total_certified'],
                __('Net Certified') => $statement['total_net'],
                __('Paid') => $statement['total_paid'],
                __('Outstanding') => $statement['outstanding'],
                __('Retention Held') => $statement['retention_held'],
                __('Retention Released') => $statement['retention_released'],
                __('Withheld Tax') => $statement['total_withheld'],
                __('VAT Recorded') => $statement['total_vat'],
                __('Advance Total') => $statement['advance_total'],
                __('Advance Recovered') => $statement['advance_recovered'],
                __('Advance Outstanding') => $statement['advance_outstanding'],
            ] as $label => $value)
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-4">
                    <div class="text-[#8D9BAD] text-xs">{{ $label }}</div>
                    <div class="text-lg font-bold text-[#0f172a]">{{ number_format((float) $value, 2) }}</div>
                </div>
            @endforeach
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <h2 class="text-lg font-bold text-[#0f172a] mb-4">{{ __('Certificates') }}</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-[#8D9BAD] border-b border-[#E2E6EA]">
                            <th class="py-2">{{ __('Certificate') }}</th>
                            <th class="py-2 text-right">{{ __('Work %') }}</th>
                            <th class="py-2 text-right">{{ __('Net Payable') }}</th>
                            <th class="py-2">{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($contract->paymentCertificates as $certificate)
                            <tr class="border-b border-[#F1F5F9]">
                                <td class="py-2"><a href="{{ route('admin.subcontractors.certificates.show', $certificate) }}" class="text-[#0EA5E9] font-medium">{{ $certificate->certificate_number }}</a></td>
                                <td class="py-2 text-right">{{ number_format((float) $certificate->work_done_percent, 2) }}%</td>
                                <td class="py-2 text-right">{{ number_format((float) $certificate->net_payable, 2) }}</td>
                                <td class="py-2">{{ ucwords($certificate->status?->value ?? '') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-4 text-center text-[#8D9BAD]">{{ __('No certificates yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
