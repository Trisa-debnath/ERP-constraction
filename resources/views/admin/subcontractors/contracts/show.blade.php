@extends('admin.layouts.master')

@section('title', __('Contract Details'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Contract Details') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $contract->contract_number }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ $contract->title }}</p>
            </div>
            @can('admin.subcontractors.contracts.update')
                <a href="{{ route('admin.subcontractors.contracts.edit', $contract) }}"
                    class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
                    {{ __('Edit') }}
                </a>
            @endcan
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="grid grid-cols-2 md:grid-cols-3 gap-6 text-sm">
                <div><div class="text-[#8D9BAD]">{{ __('Subcontractor') }}</div><div class="font-semibold">{{ $contract->subcontractor?->name ?: '—' }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Site') }}</div><div class="font-semibold">{{ $contract->site?->site_name ?: '—' }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Status') }}</div><div class="font-semibold">{{ ucwords($contract->status?->value ?? '—') }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Contract Value') }}</div><div class="font-semibold">{{ number_format((float) $contract->contract_value, 2) }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Advance Amount') }}</div><div class="font-semibold">{{ number_format((float) $contract->advance_amount, 2) }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Retention %') }}</div><div class="font-semibold">{{ (float) $contract->retention_percent }}%</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Withholding %') }}</div><div class="font-semibold">{{ (float) $contract->withholding_percent }}%</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Start Date') }}</div><div class="font-semibold">{{ optional($contract->start_date)->format('d M Y') ?: '—' }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('End Date') }}</div><div class="font-semibold">{{ optional($contract->end_date)->format('d M Y') ?: '—' }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Retention Release') }}</div><div class="font-semibold">{{ optional($contract->retention_release_date)->format('d M Y') ?: '—' }}</div></div>
                <div class="col-span-2 md:col-span-3"><div class="text-[#8D9BAD]">{{ __('Scope of Work') }}</div><div class="font-semibold whitespace-pre-line">{{ $contract->scope_description ?: '—' }}</div></div>
                <div class="col-span-2 md:col-span-3"><div class="text-[#8D9BAD]">{{ __('Remarks') }}</div><div class="font-semibold whitespace-pre-line">{{ $contract->remarks ?: '—' }}</div></div>
            </div>
        </div>
    </div>
@endsection
