@extends('admin.layouts.master')

@section('title', __('Purchase Return Details'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Purchase Return Details') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $return->return_number }}</h1>
                <p class="text-[#8D9BAD] mt-1">
                    {{ __('Status') }}:
                    @php
                        $statusColor = match ($return->status?->value) {
                            'draft' => 'bg-gray-100 text-gray-700',
                            'pending_approval' => 'bg-amber-100 text-amber-700',
                            'completed' => 'bg-green-100 text-green-700',
                            'cancelled' => 'bg-red-100 text-red-700',
                            default => 'bg-gray-100 text-gray-700',
                        };
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColor }}">{{ $return->status?->label() }}</span>
                </p>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                @if ($return->status?->value === 'draft')
                    @can('admin.purchasing.returns.store')
                        <button type="button" data-action="submit-return"
                            class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center text-sm">
                            {{ __('Submit for Approval') }}
                        </button>
                        <form id="submit-return-form" action="{{ route('admin.purchasing.returns.submit', $return) }}" method="POST" class="hidden">
                            @csrf
                            @method('PATCH')
                        </form>
                    @endcan
                @endif

                @if ($return->status?->value === 'pending_approval')
                    @can('admin.purchasing.returns.approve')
                        <button type="button" data-action="approve-return"
                            class="h-11 px-5 rounded-full bg-[#16A34A] text-white inline-flex items-center">
                            {{ __('Approve & Complete Return') }}
                        </button>
                        <form id="approve-return-form" action="{{ route('admin.purchasing.returns.approve', $return) }}" method="POST" class="hidden">
                            @csrf
                            @method('PATCH')
                        </form>
                    @endcan
                    @can('admin.purchasing.returns.cancel')
                        <button type="button" data-action="cancel-return"
                            class="h-11 px-5 rounded-full border border-[#DC2626] text-[#DC2626] inline-flex items-center">
                            {{ __('Cancel') }}
                        </button>
                        <form id="cancel-return-form" action="{{ route('admin.purchasing.returns.cancel', $return) }}" method="POST" class="hidden">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="remarks" value="">
                        </form>
                    @endcan
                @endif
            </div>
        </div>

        <div class="grid grid-cols-12 gap-4">
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Site') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $return->site?->site_name }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Store') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $return->store?->store_name }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Supplier') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $return->supplier?->supplier_name ?: '—' }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Requested By') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $return->requester?->name }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="grid grid-cols-12 gap-4 text-sm">
                <div class="col-span-12 md:col-span-3">
                    <div class="text-[#8D9BAD] uppercase">{{ __('Receipt Number') }}</div>
                    <div class="mt-2 text-[#0F172A]">
                        @if ($return->receipt)
                            <a href="{{ route('admin.purchasing.receipts.show', $return->receipt) }}" class="text-[#F59E0B] hover:underline">{{ $return->receipt->receipt_number }}</a>
                        @else
                            —
                        @endif
                    </div>
                </div>
                <div class="col-span-12 md:col-span-3">
                    <div class="text-[#8D9BAD] uppercase">{{ __('Submitted') }}</div>
                    <div class="mt-2 text-[#0F172A]">{{ $return->submitted_at?->format('d M Y H:i') ?: '—' }}</div>
                </div>
                <div class="col-span-12 md:col-span-3">
                    <div class="text-[#8D9BAD] uppercase">{{ __('Approved By') }}</div>
                    <div class="mt-2 text-[#0F172A]">{{ $return->approver?->name ?: '—' }}</div>
                </div>
                <div class="col-span-12 md:col-span-3">
                    <div class="text-[#8D9BAD] uppercase">{{ __('Completed') }}</div>
                    <div class="mt-2 text-[#0F172A]">{{ $return->completed_at?->format('d M Y H:i') ?: '—' }}</div>
                </div>
            </div>
            @if ($return->remarks)
                <div class="mt-4 text-sm text-[#475467]">{{ $return->remarks }}</div>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1000px]">
                    <thead class="bg-[#F8FAFC]">
                        <tr class="text-left text-sm text-[#64748B]">
                            <th class="px-5 py-4">{{ __('Material') }}</th>
                            <th class="px-5 py-4">{{ __('Accepted Qty (Receipt)') }}</th>
                            <th class="px-5 py-4">{{ __('Return Quantity') }}</th>
                            <th class="px-5 py-4">{{ __('Notes') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($return->items as $item)
                            <tr class="border-t border-[#E2E6EA] text-sm text-[#0F172A]">
                                <td class="px-5 py-4">
                                    <div class="font-semibold">{{ $item->material?->material_name }}</div>
                                    <div class="text-[#8D9BAD]">{{ $item->material?->material_code }}</div>
                                </td>
                                <td class="px-5 py-4">{{ $item->receiptItem?->accepted_quantity ?? '—' }}</td>
                                <td class="px-5 py-4 font-semibold">{{ $item->quantity_returned }}</td>
                                <td class="px-5 py-4">{{ $item->remarks ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-[#8D9BAD]">{{ __('No items in this return.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-action]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var action = btn.dataset.action;

                    if (action === 'submit-return') {
                        Swal.fire({
                            title: '{{ __("Submit for Approval?") }}',
                            text: '{{ __("This return will be sent for approval.") }}',
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonColor: '#2563EB',
                            cancelButtonColor: '#6B7280',
                            confirmButtonText: '{{ __("Yes, Submit") }}',
                            cancelButtonText: '{{ __("Cancel") }}',
                        }).then(function (result) {
                            if (result.isConfirmed) {
                                document.getElementById('submit-return-form').submit();
                            }
                        });
                    }

                    if (action === 'approve-return') {
                        Swal.fire({
                            title: '{{ __("Approve this return?") }}',
                            text: '{{ __("Are you sure you want to approve this return? This will decrease site stock.") }}',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#16A34A',
                            cancelButtonColor: '#6B7280',
                            confirmButtonText: '{{ __("Yes, Approve") }}',
                            cancelButtonText: '{{ __("Cancel") }}',
                        }).then(function (result) {
                            if (result.isConfirmed) {
                                document.getElementById('approve-return-form').submit();
                            }
                        });
                    }

                    if (action === 'cancel-return') {
                        Swal.fire({
                            title: '{{ __("Cancel this return?") }}',
                            text: '{{ __("This action cannot be undone.") }}',
                            icon: 'error',
                            showCancelButton: true,
                            confirmButtonColor: '#DC2626',
                            cancelButtonColor: '#6B7280',
                            confirmButtonText: '{{ __("Yes, Cancel") }}',
                            cancelButtonText: '{{ __("Go Back") }}',
                        }).then(function (result) {
                            if (result.isConfirmed) {
                                document.getElementById('cancel-return-form').submit();
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
