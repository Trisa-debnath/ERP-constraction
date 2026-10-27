@extends('admin.layouts.master')

@section('title', __('Stock Adjustment Details'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Stock Adjustment Details') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $adjustment->adjustment_number }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Status') }}: <span class="capitalize">{{ $adjustment->status?->value ?? $adjustment->status }}</span></p>
            </div>
            <div class="flex items-center gap-3">
                @if (($adjustment->status?->value ?? $adjustment->status) === 'pending')
                    @can('admin.stock-adjustments.approve')
                        <form action="{{ route('admin.stock-adjustments.approve', $adjustment) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="h-11 px-5 rounded-full bg-[#16A34A] text-white">{{ __('Approve') }}</button>
                        </form>
                    @endcan
                    @can('admin.stock-adjustments.reject')
                        <form action="{{ route('admin.stock-adjustments.reject', $adjustment) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="h-11 px-5 rounded-full bg-[#DC2626] text-white">{{ __('Reject') }}</button>
                        </form>
                    @endcan
                @endif
            </div>
        </div>

        <div class="grid grid-cols-12 gap-4">
            <div class="col-span-12 md:col-span-4 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Site') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $adjustment->site?->site_name }}</div>
            </div>
            <div class="col-span-12 md:col-span-4 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Store') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $adjustment->store?->store_name }}</div>
            </div>
            <div class="col-span-12 md:col-span-4 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Requested By') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $adjustment->requester?->name }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-2">
            <div class="text-sm text-[#8D9BAD]">{{ __('Reason') }}</div>
            <div class="text-[#0f172a] font-medium">{{ $adjustment->reason }}</div>
            @if ($adjustment->remarks)
                <div class="pt-2 text-sm text-[#64748B]">{{ $adjustment->remarks }}</div>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[980px]">
                    <thead class="bg-[#F8FAFC]">
                        <tr class="text-left text-sm text-[#64748B]">
                            <th class="px-5 py-4">{{ __('Material') }}</th>
                            <th class="px-5 py-4">{{ __('System Qty') }}</th>
                            <th class="px-5 py-4">{{ __('Counted Qty') }}</th>
                            <th class="px-5 py-4">{{ __('Difference') }}</th>
                            <th class="px-5 py-4">{{ __('Type') }}</th>
                            <th class="px-5 py-4">{{ __('Reason') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($adjustment->items as $item)
                            <tr class="border-t border-[#E2E6EA] text-sm text-[#0F172A]">
                                <td class="px-5 py-4">
                                    <div class="font-semibold">{{ $item->material?->material_name }}</div>
                                    <div class="text-[#8D9BAD]">{{ $item->material?->material_code }}</div>
                                </td>
                                <td class="px-5 py-4">{{ $item->system_quantity }}</td>
                                <td class="px-5 py-4">{{ $item->counted_quantity }}</td>
                                <td class="px-5 py-4">{{ $item->difference_quantity }}</td>
                                <td class="px-5 py-4 capitalize">{{ str_replace('_', ' ', $item->adjustment_type?->value ?? $item->adjustment_type) }}</td>
                                <td class="px-5 py-4">{{ $item->reason ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
