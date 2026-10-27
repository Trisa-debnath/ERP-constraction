@extends('admin.layouts.master')

@section('title', __('Payment Certificate'))

@php
    $status = $certificate->status?->value ?? $certificate->status;
@endphp

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Payment Certificate') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $certificate->certificate_number }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ $certificate->contract?->contract_number }} — {{ $certificate->contract?->subcontractor?->name }}</p>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                @if (in_array($status, ['draft', 'rejected']) && auth()->user()?->can('admin.subcontractors.certificates.update'))
                    <a href="{{ route('admin.subcontractors.certificates.edit', $certificate) }}"
                        class="h-11 px-5 rounded-full border border-[#E2E6EA] text-[#0f172a] hover:bg-[#F1F3F5] inline-flex items-center">{{ __('Edit') }}</a>
                @endif
                @if ($status === 'draft')
                    <form action="{{ route('admin.subcontractors.certificates.submit', $certificate) }}" method="POST">@csrf @method('PATCH')
                        <button class="h-11 px-5 rounded-full border border-[#CA8A04] bg-[#FEFCE8] text-[#CA8A04] inline-flex items-center">{{ __('Submit') }}</button>
                    </form>
                @endif
                @if ($status === 'submitted' && auth()->user()?->can('admin.subcontractors.certificates.approve'))
                    <form action="{{ route('admin.subcontractors.certificates.approve', $certificate) }}" method="POST">@csrf @method('PATCH')
                        <button class="h-11 px-5 rounded-full border border-[#2563EB] bg-[#EFF6FF] text-[#2563EB] inline-flex items-center">{{ __('Approve') }}</button>
                    </form>
                    <form action="{{ route('admin.subcontractors.certificates.reject', $certificate) }}" method="POST">@csrf @method('PATCH')
                        <button class="h-11 px-5 rounded-full border border-[#DC2626] bg-[#FEF2F2] text-[#DC2626] inline-flex items-center">{{ __('Reject') }}</button>
                    </form>
                @endif
                @if ($status === 'approved' && auth()->user()?->can('admin.subcontractors.certificates.pay'))
                    <form action="{{ route('admin.subcontractors.certificates.pay', $certificate) }}" method="POST">@csrf @method('PATCH')
                        <button class="h-11 px-5 rounded-full border border-[#059669] bg-[#ECFDF5] text-[#059669] inline-flex items-center">{{ __('Mark Paid') }}</button>
                    </form>
                @endif
                @if (in_array($status, ['approved', 'paid']) && auth()->user()?->can('admin.subcontractors.certificates.print'))
                    <a href="{{ route('admin.subcontractors.certificates.print', $certificate) }}" target="_blank"
                        class="h-11 px-5 rounded-full border border-[#0f172a] text-[#0f172a] hover:bg-[#0f172a] hover:text-white inline-flex items-center">{{ __('Print') }}</a>
                @endif
                @if (in_array($status, ['approved', 'paid']) && $certificate->contract?->subcontractor?->is_vat_registered && auth()->user()?->can('admin.subcontractors.certificates.print-receipt'))
                    <a href="{{ route('admin.subcontractors.certificates.print-receipt', $certificate) }}" target="_blank"
                        class="h-11 px-5 rounded-full border border-[#7C3AED] text-[#7C3AED] hover:bg-[#7C3AED] hover:text-white inline-flex items-center">{{ __('Tax Receipt') }}</a>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 lg:col-span-2">
                <h2 class="text-lg font-bold text-[#0f172a] mb-4">{{ __('Payment Breakdown') }}</h2>
                <table class="w-full text-sm">
                    <tbody>
                        <tr class="border-b border-[#F1F5F9]"><td class="py-2 text-[#8D9BAD]">{{ __('Contract Value') }}</td><td class="py-2 text-right font-semibold">{{ number_format((float) $certificate->contract?->contract_value, 2) }}</td></tr>
                        <tr class="border-b border-[#F1F5F9]"><td class="py-2 text-[#8D9BAD]">{{ __('Work Done % (cumulative)') }}</td><td class="py-2 text-right font-semibold">{{ number_format((float) $certificate->work_done_percent, 2) }}% <span class="text-[#8D9BAD]">({{ __('prev') }} {{ number_format((float) $certificate->previous_percent, 2) }}%)</span></td></tr>
                        <tr class="border-b border-[#F1F5F9]"><td class="py-2 text-[#8D9BAD]">{{ __('Work Value (this period)') }}</td><td class="py-2 text-right font-semibold">{{ number_format((float) $certificate->gross_work_value, 2) }}</td></tr>
                        <tr class="border-b border-[#F1F5F9]"><td class="py-2 text-[#8D9BAD]">{{ __('Less Retention') }} ({{ number_format((float) $certificate->retention_percent, 2) }}%)</td><td class="py-2 text-right text-[#DC2626]">− {{ number_format((float) $certificate->retention_amount, 2) }}</td></tr>
                        <tr class="border-b border-[#F1F5F9]"><td class="py-2 text-[#8D9BAD]">{{ __('Less Advance Recovery') }}</td><td class="py-2 text-right text-[#DC2626]">− {{ number_format((float) $certificate->advance_recovery, 2) }}</td></tr>
                        <tr class="border-b border-[#F1F5F9]"><td class="py-2 font-semibold">{{ __('Amount Before Tax') }}</td><td class="py-2 text-right font-semibold">{{ number_format((float) $certificate->amount_before_tax, 2) }}</td></tr>
                        <tr class="border-b border-[#F1F5F9]"><td class="py-2 text-[#8D9BAD]">{{ __('Less Withholding') }} ({{ number_format((float) $certificate->withholding_percent, 2) }}%)</td><td class="py-2 text-right text-[#DC2626]">− {{ number_format((float) $certificate->withholding_amount, 2) }}</td></tr>
                        <tr class="border-b border-[#F1F5F9]"><td class="py-2 text-[#8D9BAD]">{{ __('VAT (recorded)') }} ({{ number_format((float) $certificate->vat_percent, 2) }}%)</td><td class="py-2 text-right">{{ number_format((float) $certificate->vat_amount, 2) }}</td></tr>
                        <tr><td class="py-3 text-base font-bold">{{ __('Net Payable') }}</td><td class="py-3 text-right text-base font-bold text-[#059669]">{{ number_format((float) $certificate->net_payable, 2) }}</td></tr>
                    </tbody>
                </table>
                <p class="text-xs text-[#8D9BAD] mt-3">{{ __('Previous payments to date') }}: {{ number_format((float) $certificate->previous_payments, 2) }}</p>
            </div>

            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 text-sm space-y-4">
                <div><div class="text-[#8D9BAD]">{{ __('Status') }}</div><div class="font-semibold">{{ ucwords($status) }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Site') }}</div><div class="font-semibold">{{ $certificate->site?->site_name ?: '—' }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Period') }}</div><div class="font-semibold">{{ optional($certificate->period_from)->format('d M Y') ?: '—' }} → {{ optional($certificate->period_to)->format('d M Y') ?: '—' }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Approved By') }}</div><div class="font-semibold">{{ $certificate->approver?->name ?: '—' }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Remarks') }}</div><div class="font-semibold whitespace-pre-line">{{ $certificate->remarks ?: '—' }}</div></div>
            </div>
        </div>
    </div>
@endsection
