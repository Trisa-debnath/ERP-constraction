@extends('admin.layouts.master')

@section('title', __('Occupant Profile'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Occupants'), 'url' => route('admin.occupancy.occupants.index')]]" current="{{ __('Occupant Profile') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="bg-white rounded-3xl border border-[#E2E6EA] p-6 md:p-8">
            <div class="flex items-start justify-between gap-6 flex-wrap">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-[#8D9BAD]">{{ $occupant->occupant_code }}</p>
                    <h1 class="text-[22px] font-bold text-[#0f172a] mt-2">{{ $occupant->occupant_name }}</h1>
                    <p class="text-[#8D9BAD] mt-1">{{ $occupant->type?->value ? str($occupant->type->value)->replace('_', ' ')->title()->toString() : '—' }} · {{ $occupant->company_name ?: __('No company linked') }}</p>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                    @include('admin.occupancy.occupants.partials.occupancy-state', ['occupant' => $occupant])
                    @include('admin.occupancy.occupants.partials.record-status', ['occupant' => $occupant])
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 mt-6">
                <div class="rounded-2xl bg-[#F8FAFC] border border-[#E2E6EA] p-4"><p class="text-sm text-[#8D9BAD]">{{ __('Phone') }}</p><p class="text-[#0F172A] font-semibold mt-1">{{ $occupant->contact_number ?: '—' }}</p></div>
                <div class="rounded-2xl bg-[#F8FAFC] border border-[#E2E6EA] p-4"><p class="text-sm text-[#8D9BAD]">{{ __('Email') }}</p><p class="text-[#0F172A] font-semibold mt-1">{{ $occupant->email ?: '—' }}</p></div>
                <div class="rounded-2xl bg-[#F8FAFC] border border-[#E2E6EA] p-4"><p class="text-sm text-[#8D9BAD]">{{ __('Linked Employee') }}</p><p class="text-[#0F172A] font-semibold mt-1">{{ $occupant->linkedEmployee?->name ?: '—' }}</p></div>
                <div class="rounded-2xl bg-[#F8FAFC] border border-[#E2E6EA] p-4"><p class="text-sm text-[#8D9BAD]">{{ __('Linked Vendor') }}</p><p class="text-[#0F172A] font-semibold mt-1">{{ $occupant->linkedSupplier?->supplier_name ?: '—' }}</p></div>
            </div>

            <div class="flex items-center gap-3 mt-6 flex-wrap">
                @can('admin.occupancy.occupants.update')
                    <a href="{{ route('admin.occupancy.occupants.edit', $occupant) }}" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center justify-center gap-2 text-sm">{{ __('Edit Profile') }}</a>
                @endcan
                @can('admin.occupancy.occupants.allocations.store')
                    <a href="{{ route('admin.occupancy.allocations.create', ['occupant_id' => $occupant->id]) }}" class="h-11 px-6 rounded-full border border-[#0EA5E9] text-[#0EA5E9] inline-flex items-center">{{ __('New Allocation') }}</a>
                @endcan
                @can('admin.occupancy.allocations.index')
                    <a href="{{ route('admin.occupancy.allocations.index') }}" class="h-11 px-6 rounded-full border border-[#475467] text-[#475467] inline-flex items-center">{{ __('Allocation List') }}</a>
                @endcan
                @can('admin.occupancy.occupants.transfers.store')
                    <a href="{{ route('admin.occupancy.occupants.transfers.create', $occupant) }}" class="h-11 px-6 rounded-full border border-[#10B981] text-[#10B981] inline-flex items-center">{{ __('Transfer') }}</a>
                @endcan
                @can('admin.occupancy.occupants.releases.store')
                    <a href="{{ route('admin.occupancy.occupants.releases.create', $occupant) }}" class="h-11 px-6 rounded-full border border-[#EF4444] text-[#EF4444] inline-flex items-center">{{ __('Release') }}</a>
                @endcan
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-1 bg-white rounded-3xl border border-[#E2E6EA] p-6">
                <h2 class="text-lg font-semibold text-[#0F172A]">{{ __('Current Allocation') }}</h2>
                @if ($occupant->activeAllocation)
                    <div class="mt-4 space-y-3 text-sm">
                        <div><span class="text-[#8D9BAD]">{{ __('Site') }}:</span> <span class="text-[#0F172A] font-medium">{{ $occupant->activeAllocation->site?->site_name }}</span></div>
                        <div><span class="text-[#8D9BAD]">{{ __('Project') }}:</span> <span class="text-[#0F172A] font-medium">{{ $occupant->activeAllocation->site?->project?->project_name ?? '—' }}</span></div>
                        <div><span class="text-[#8D9BAD]">{{ __('Area / Room') }}:</span> <span class="text-[#0F172A] font-medium">{{ $occupant->activeAllocation->allocation_area ?: '—' }}</span></div>
                        <div><span class="text-[#8D9BAD]">{{ __('Allocated From') }}:</span> <span class="text-[#0F172A] font-medium">{{ $occupant->activeAllocation->allocated_from?->format('d M Y') }}</span></div>
                        <div><span class="text-[#8D9BAD]">{{ __('Expected Release') }}:</span> <span class="text-[#0F172A] font-medium">{{ $occupant->activeAllocation->expected_release_date?->format('d M Y') ?? '—' }}</span></div>
                    </div>
                @else
                    <p class="text-[#8D9BAD] mt-4">{{ __('No active allocation is currently open for this occupant.') }}</p>
                @endif
            </div>

            <div class="xl:col-span-2 bg-white rounded-3xl border border-[#E2E6EA] p-6">
                <h2 class="text-lg font-semibold text-[#0F172A]">{{ __('Allocation History') }}</h2>
                <div class="overflow-x-auto mt-4">
                    <table class="w-full min-w-[760px] text-sm">
                        <thead>
                            <tr class="text-left text-[#8D9BAD] border-b border-[#E2E6EA]">
                                <th class="py-3 pr-4">{{ __('Site') }}</th>
                                <th class="py-3 pr-4">{{ __('Area') }}</th>
                                <th class="py-3 pr-4">{{ __('From') }}</th>
                                <th class="py-3 pr-4">{{ __('Expected') }}</th>
                                <th class="py-3 pr-4">{{ __('Released') }}</th>
                                <th class="py-3 pr-4">{{ __('Status') }}</th>
                                <th class="py-3 pr-4">{{ __('Reason') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($occupant->allocations as $allocation)
                                <tr class="border-b border-[#F2F4F7]">
                                    <td class="py-4 pr-4 text-[#0F172A]">{{ $allocation->site?->site_name ?? '—' }}</td>
                                    <td class="py-4 pr-4 text-[#0F172A]">{{ $allocation->allocation_area ?: '—' }}</td>
                                    <td class="py-4 pr-4 text-[#0F172A]">{{ $allocation->allocated_from?->format('d M Y') ?? '—' }}</td>
                                    <td class="py-4 pr-4 text-[#0F172A]">{{ $allocation->expected_release_date?->format('d M Y') ?? '—' }}</td>
                                    <td class="py-4 pr-4 text-[#0F172A]">{{ $allocation->allocated_to?->format('d M Y') ?? '—' }}</td>
                                    <td class="py-4 pr-4 text-[#0F172A]">{{ $allocation->status?->value ? str($allocation->status->value)->title()->toString() : '—' }}</td>
                                    <td class="py-4 pr-4 text-[#0F172A] whitespace-pre-line">{{ $allocation->end_reason ?: $allocation->remarks ?: '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-6 text-center text-[#8D9BAD]">{{ __('No allocation history has been recorded yet.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
