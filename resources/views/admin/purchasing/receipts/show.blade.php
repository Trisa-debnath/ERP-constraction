@extends('admin.layouts.master')

@section('title', __('Goods Receipt Details'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Goods Receipt Details') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $receipt->receipt_number }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Reorder') }}: {{ $receipt->purchaseRequest?->reorder_number ?: '—' }}</p>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <a href="{{ route('admin.purchasing.receipts.print', $receipt) }}" target="_blank" class="h-11 px-5 rounded-full border border-[#E2E6EA] text-[#475467] inline-flex items-center">
                    {{ __('Print') }}
                </a>
                @if ($receipt->purchaseRequest)
                    <a href="{{ route('admin.purchasing.reorders.show', $receipt->purchaseRequest) }}" class="h-11 px-5 rounded-full border border-[#E2E6EA] text-[#475467] inline-flex items-center">
                        {{ __('Open Reorder') }}
                    </a>
                @endif
                @can('admin.purchasing.returns.store')
                    @php
                        $hasCompletedReturn = $receipt->returns()->where('status', \App\Enums\PurchaseReturnStatus::Completed->value)->exists();
                    @endphp
                    @if (! $hasCompletedReturn)
                        <a href="{{ route('admin.purchasing.returns.create', ['receipt_id' => $receipt->id]) }}" class="h-11 px-5 rounded-full bg-[#DC2626] text-white inline-flex items-center">
                            {{ __('Return to Supplier') }}
                        </a>
                    @else
                        <span class="h-11 px-5 rounded-full bg-gray-100 text-gray-500 inline-flex items-center cursor-not-allowed">
                            {{ __('Already Returned') }}
                        </span>
                    @endif
                @endcan
            </div>
        </div>

        <div class="grid grid-cols-12 gap-4">
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Site') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $receipt->site?->site_name }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Store') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $receipt->store?->store_name }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Supplier') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $receipt->supplier?->supplier_name ?: '—' }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Received By') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $receipt->receiver?->name }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="grid grid-cols-12 gap-4 text-sm">
                <div class="col-span-12 md:col-span-3">
                    <div class="text-[#8D9BAD] uppercase">{{ __('Supplier Ref') }}</div>
                    <div class="mt-2 text-[#0F172A]">{{ $receipt->supplier_reference ?: '—' }}</div>
                </div>
                <div class="col-span-12 md:col-span-3">
                    <div class="text-[#8D9BAD] uppercase">{{ __('Invoice') }}</div>
                    <div class="mt-2 text-[#0F172A]">{{ $receipt->supplier_invoice_number ?: '—' }}</div>
                </div>
                <div class="col-span-12 md:col-span-3">
                    <div class="text-[#8D9BAD] uppercase">{{ __('Received Date') }}</div>
                    <div class="mt-2 text-[#0F172A]">{{ $receipt->received_date?->format('d M Y') }}</div>
                </div>
                <div class="col-span-12 md:col-span-3">
                    <div class="text-[#8D9BAD] uppercase">{{ __('Idempotency Key') }}</div>
                    <div class="mt-2 text-[#0F172A] break-all">{{ $receipt->idempotency_key ?: '—' }}</div>
                </div>
            </div>
            @if ($receipt->remarks)
                <div class="mt-4 text-sm text-[#475467]">{{ $receipt->remarks }}</div>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1200px]">
                    <thead class="bg-[#F8FAFC]">
                        <tr class="text-left text-sm text-[#64748B]">
                            <th class="px-5 py-4">{{ __('Material') }}</th>
                            <th class="px-5 py-4">{{ __('Accepted') }}</th>
                            <th class="px-5 py-4">{{ __('Rejected') }}</th>
                            <th class="px-5 py-4">{{ __('Damaged') }}</th>
                            <th class="px-5 py-4">{{ __('Unit Cost') }}</th>
                            <th class="px-5 py-4">{{ __('Accepted Cost') }}</th>
                            <th class="px-5 py-4">{{ __('Notes') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($receipt->items as $item)
                            <tr class="border-t border-[#E2E6EA] text-sm text-[#0F172A]">
                                <td class="px-5 py-4">
                                    <div class="font-semibold">{{ $item->material?->material_name }}</div>
                                    <div class="text-[#8D9BAD]">{{ $item->material?->material_code }}</div>
                                </td>
                                <td class="px-5 py-4">{{ $item->accepted_quantity }}</td>
                                <td class="px-5 py-4">{{ $item->rejected_quantity }}</td>
                                <td class="px-5 py-4">{{ $item->damaged_quantity }}</td>
                                <td class="px-5 py-4">{{ number_format((float) $item->actual_unit_cost, 4) }}</td>
                                <td class="px-5 py-4">{{ number_format((float) $item->total_cost, 4) }}</td>
                                <td class="px-5 py-4">{{ $item->remarks ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @include('admin.attachments.panel', [
            'attachable' => $receipt,
            'multiple' => true,
            'siteId' => $receipt->site_id,
            'uploadRoute' => route('admin.purchase-receipts.attachments.store', $receipt),
            'uploadPermission' => 'admin.purchase-receipts.attachments.store',
            'destroyPermission' => 'admin.purchase-receipts.attachments.destroy',
            'destroyRouteFactory' => fn ($attachment) => route('admin.purchase-receipts.attachments.destroy', [$receipt, $attachment]),
        ])

        @include('admin.printable-documents.panel', [
            'source' => $receipt,
            'sourceType' => $printableSourceType,
            'templates' => collect($printableTemplates)->map(fn ($template) => [
                'label' => $template['label'],
                'route' => route('admin.purchasing.receipts.print', $receipt),
            ])->all(),
        ])
    </div>
@endsection
