@extends('admin.layouts.master')

@section('title', __('Subcontractor Details'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Subcontractor Details') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $subcontractor->name }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ $subcontractor->subcontractor_code }}</p>
            </div>
            @can('admin.subcontractors.subcontractors.update')
                <a href="{{ route('admin.subcontractors.subcontractors.edit', $subcontractor) }}"
                    class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
                    {{ __('Edit') }}
                </a>
            @endcan
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="grid grid-cols-2 md:grid-cols-3 gap-6 text-sm">
                <div><div class="text-[#8D9BAD]">{{ __('Type') }}</div><div class="font-semibold">{{ ucwords($subcontractor->type?->value ?? '—') }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Contact Person') }}</div><div class="font-semibold">{{ $subcontractor->contact_person ?: '—' }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Phone') }}</div><div class="font-semibold">{{ $subcontractor->phone ?: '—' }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Email') }}</div><div class="font-semibold">{{ $subcontractor->email ?: '—' }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('KRA PIN') }}</div><div class="font-semibold">{{ $subcontractor->kra_pin ?: '—' }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('ID / Passport No') }}</div><div class="font-semibold">{{ $subcontractor->id_passport_no ?: '—' }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('VAT Registered') }}</div><div class="font-semibold">{{ $subcontractor->is_vat_registered ? __('Yes') : __('No') }}</div></div>
                <div><div class="text-[#8D9BAD]">{{ __('Status') }}</div><div class="font-semibold">{{ ucwords($subcontractor->status?->value ?? '—') }}</div></div>
                <div class="col-span-2 md:col-span-3"><div class="text-[#8D9BAD]">{{ __('Address') }}</div><div class="font-semibold">{{ $subcontractor->address ?: '—' }}</div></div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-[#0f172a]">{{ __('Contracts') }}</h2>
                @can('admin.subcontractors.contracts.store')
                    <a href="{{ route('admin.subcontractors.contracts.create') }}" class="text-blue-600 font-medium">{{ __('+ Add Contract') }}</a>
                @endcan
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-[#8D9BAD] border-b border-[#E2E6EA]">
                            <th class="py-2">{{ __('Contract #') }}</th>
                            <th class="py-2">{{ __('Site') }}</th>
                            <th class="py-2">{{ __('Value') }}</th>
                            <th class="py-2">{{ __('End Date') }}</th>
                            <th class="py-2">{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($subcontractor->contracts as $contract)
                            <tr class="border-b border-[#F1F5F9]">
                                <td class="py-2">
                                    <a href="{{ route('admin.subcontractors.contracts.show', $contract) }}" class="text-[#0EA5E9] font-medium">{{ $contract->contract_number }}</a>
                                </td>
                                <td class="py-2">{{ $contract->site?->site_name ?: '—' }}</td>
                                <td class="py-2">{{ number_format((float) $contract->contract_value, 2) }}</td>
                                <td class="py-2">{{ optional($contract->end_date)->format('d M Y') ?: '—' }}</td>
                                <td class="py-2">{{ ucwords($contract->status?->value ?? '—') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-4 text-center text-[#8D9BAD]">{{ __('No contracts yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
