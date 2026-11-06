@extends('admin.layouts.master')

@section('title', __('Purchase Reorder Details'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Purchase Reorder Details') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $purchaseRequest->reorder_number }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Status') }}: <span class="capitalize">{{ str_replace('_', ' ', $purchaseRequest->status?->value ?? $purchaseRequest->status) }}</span></p>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <a href="{{ route('admin.purchasing.reorders.print', $purchaseRequest) }}" target="_blank" class="h-11 px-5 rounded-full border border-[#E2E6EA] text-[#475467] inline-flex items-center">
                    {{ __('Print') }}
                </a>
                @if ($canEdit)
                    <a href="{{ route('admin.purchasing.reorders.edit', $purchaseRequest) }}" class="h-11 px-5 rounded-full border border-[#E2E6EA] text-[#475467] inline-flex items-center">
                        {{ __('Edit Draft') }}
                    </a>
                    @can('admin.purchasing.reorders.submit')
                        <form action="{{ route('admin.purchasing.reorders.submit', $purchaseRequest) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center text-sm">
                                {{ __('Submit for Authorization') }}
                            </button>
                        </form>
                    @endcan
                @endif
                @if (in_array($purchaseRequest->status?->value ?? $purchaseRequest->status, ['approved', 'purchased'], true))
                    @can('admin.purchasing.receipts.store')
                        <a href="{{ route('admin.purchasing.receipts.create', ['purchase_request_id' => $purchaseRequest->id]) }}" class="h-11 px-5 rounded-full bg-[#059669] text-white inline-flex items-center">
                            {{ __('Record Receipt') }}
                        </a>
                    @endcan
                @endif
            </div>
        </div>

        <div class="grid grid-cols-12 gap-4">
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Site') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $purchaseRequest->site?->site_name }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Store') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $purchaseRequest->store?->store_name }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Requested By') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $purchaseRequest->requester?->name }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Supplier') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $purchaseRequest->supplier?->supplier_name ?: '—' }}</div>
            </div>
            <div class="col-span-12 md:col-span-3 bg-white rounded-2xl border border-[#E2E6EA] p-5">
                <div class="text-sm text-[#8D9BAD]">{{ __('Authorized By') }}</div>
                <div class="text-lg font-semibold text-[#0f172a] mt-2">{{ $purchaseRequest->authorizer?->name ?: '—' }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-2">
            <div class="text-sm text-[#8D9BAD]">{{ __('Notes') }}</div>
            <div class="text-[#0f172a] font-medium">{{ $purchaseRequest->remarks ?: '—' }}</div>
            @if ($purchaseRequest->approvalRequests->first()?->currentStep)
                <div class="pt-2 text-sm text-[#64748B]">
                    {{ __('Current approval step') }}: {{ $purchaseRequest->approvalRequests->first()->currentStep->step_name }}
                </div>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1200px]">
                    <thead class="bg-[#F8FAFC]">
                        <tr class="text-left text-sm text-[#64748B]">
                            <th class="px-5 py-4">{{ __('Material') }}</th>
                            <th class="px-5 py-4">{{ __('Current Stock') }}</th>
                            <th class="px-5 py-4">{{ __('Reorder Level') }}</th>
                            <th class="px-5 py-4">{{ __('Requested') }}</th>
                            <th class="px-5 py-4">{{ __('Processed') }}</th>
                            <th class="px-5 py-4">{{ __('Remaining') }}</th>
                            <th class="px-5 py-4">{{ __('Supplier') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($purchaseRequest->items as $item)
                            <tr class="border-t border-[#E2E6EA] text-sm text-[#0F172A]">
                                <td class="px-5 py-4">
                                    <div class="font-semibold">{{ $item->material?->material_name }}</div>
                                    <div class="text-[#8D9BAD]">{{ $item->material?->material_code }}</div>
                                </td>
                                <td class="px-5 py-4">{{ $item->current_stock }}</td>
                                <td class="px-5 py-4">{{ $item->reorder_level }}</td>
                                <td class="px-5 py-4">{{ $item->approved_quantity ?: $item->requested_quantity }}</td>
                                <td class="px-5 py-4">{{ $item->processedQuantity() }}</td>
                                <td class="px-5 py-4">{{ $item->remainingQuantity() }}</td>
                                <td class="px-5 py-4">{{ $item->supplier?->supplier_name ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="flex items-center justify-between gap-4 flex-wrap">
                <div>
                    <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Receipts') }}</h2>
                    <p class="text-sm text-[#8D9BAD] mt-1">{{ __('Partial and final receipts posted against this reorder request.') }}</p>
                </div>
            </div>
            <div class="mt-4 space-y-3">
                @forelse ($purchaseRequest->receipts as $receipt)
                    <div class="rounded-2xl border border-[#E2E6EA] px-4 py-4 flex items-center justify-between gap-4 flex-wrap">
                        <div>
                            <div class="font-semibold text-[#0F172A]">{{ $receipt->receipt_number }}</div>
                            <div class="text-sm text-[#8D9BAD]">{{ $receipt->received_date?->format('d M Y') }} · {{ $receipt->supplier?->supplier_name ?: __('No supplier') }}</div>
                        </div>
                        <a href="{{ route('admin.purchasing.receipts.show', $receipt) }}" class="text-[#F59E0B] font-medium">{{ __('View Receipt') }}</a>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-[#D6DEE6] bg-[#FAFBFC] px-6 py-10 text-center text-[#8D9BAD]">
                        {{ __('No receipts have been recorded yet.') }}
                    </div>
                @endforelse
            </div>
        </div>

        @include('admin.printable-documents.panel', [
            'source' => $purchaseRequest,
            'sourceType' => $printableSourceType,
            'templates' => collect($printableTemplates)->map(fn ($template) => [
                'label' => $template['label'],
                'route' => route('admin.purchasing.reorders.print', $purchaseRequest),
            ])->all(),
        ])
    </div>
@endsection
