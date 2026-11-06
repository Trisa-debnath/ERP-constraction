@extends('admin.layouts.master')

@section('title', __('Record Goods Receipt'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Record Goods Receipt') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Record Goods Receipt') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Use an approved reorder request, capture delivery quality, and post only accepted stock into inventory.') }}</p>
        </div>

        <form method="GET" class="grid grid-cols-12 gap-4 bg-white rounded-2xl border border-[#E2E6EA] p-5">
            <x-form.select2 name="purchase_request_id" :label="__('Approved Reorder Request')" :options="['' => __('Select request')] + $approvedRequests" :selected="request('purchase_request_id')" col="col-span-12 md:col-span-8" />
            <div class="col-span-12 md:col-span-4 flex items-end justify-end">
                <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center text-sm">{{ __('Load Request') }}</button>
            </div>
        </form>

        @if ($selectedRequest)
            @can('admin.purchasing.receipts.store')
                <form action="{{ route('admin.purchasing.receipts.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="purchase_reorder_request_id" value="{{ $selectedRequest->id }}">
                    <input type="hidden" name="site_id" value="{{ $selectedRequest->site_id }}">
                    <input type="hidden" name="store_id" value="{{ $selectedRequest->store_id }}">
                    <input type="hidden" name="idempotency_key" value="{{ $idempotencyKey }}">

                    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                        <div class="grid grid-cols-12 gap-6">
                            <x-form.input name="reorder_number" :label="__('Reorder Number')" :value="$selectedRequest->reorder_number" col="col-span-12 md:col-span-3" disabled="true" />
                            <x-form.input name="site_name" :label="__('Site')" :value="$selectedRequest->site?->site_name" col="col-span-12 md:col-span-3" disabled="true" />
                            <x-form.input name="store_name" :label="__('Store')" :value="$selectedRequest->store?->store_name" col="col-span-12 md:col-span-3" disabled="true" />
                            <x-form.input name="received_date" :label="__('Received Date')" type="date" :value="old('received_date', now()->toDateString())" col="col-span-12 md:col-span-3" req="true" />
                            <x-form.select2 name="supplier_id" :label="__('Supplier')" :options="$suppliers" :selected="old('supplier_id', $selectedRequest->supplier_id)" col="col-span-12 md:col-span-4" />
                            <x-form.input name="supplier_reference" :label="__('Supplier Reference')" :value="old('supplier_reference')" col="col-span-12 md:col-span-4" />
                            <x-form.input name="supplier_invoice_number" :label="__('Invoice Number')" :value="old('supplier_invoice_number')" col="col-span-12 md:col-span-4" />
                            <x-form.textarea name="remarks" :label="__('Receipt Notes')" :value="old('remarks')" col="col-span-12" />
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-4">
                        <div>
                            <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Receipt Lines') }}</h2>
                            <p class="text-sm text-[#8D9BAD] mt-1">{{ __('Accepted quantity updates stock. Rejected and damaged quantities stay on the receipt for audit and completion tracking.') }}</p>
                        </div>

                        @foreach ($selectedRequest->items as $index => $item)
                            <div class="rounded-2xl border border-[#E2E6EA] p-4 grid grid-cols-12 gap-4">
                                <input type="hidden" name="items[{{ $index }}][purchase_reorder_item_id]" value="{{ $item->id }}">
                                <div class="col-span-12 md:col-span-3">
                                    <div class="text-xs uppercase text-[#8D9BAD]">{{ __('Material') }}</div>
                                    <div class="font-semibold text-[#0F172A] mt-2">{{ $item->material?->material_name }}</div>
                                    <div class="text-sm text-[#8D9BAD]">{{ $item->material?->material_code }}</div>
                                </div>
                                <div class="col-span-12 md:col-span-2">
                                    <div class="text-xs uppercase text-[#8D9BAD]">{{ __('Remaining Qty') }}</div>
                                    <div class="font-semibold text-[#0F172A] mt-2">{{ $item->remainingQuantity() }}</div>
                                </div>
                                <x-form.input name="items[{{ $index }}][accepted_quantity]" :label="__('Accepted')" :value="old('items.'.$index.'.accepted_quantity')" col="col-span-12 md:col-span-2" />
                                <x-form.input name="items[{{ $index }}][rejected_quantity]" :label="__('Rejected')" :value="old('items.'.$index.'.rejected_quantity')" col="col-span-12 md:col-span-1" />
                                <x-form.input name="items[{{ $index }}][damaged_quantity]" :label="__('Damaged')" :value="old('items.'.$index.'.damaged_quantity')" col="col-span-12 md:col-span-1" />
                                <x-form.input name="items[{{ $index }}][actual_unit_cost]" :label="__('Actual Unit Cost')" :value="old('items.'.$index.'.actual_unit_cost', $item->estimated_unit_cost ?? $item->material?->purchase_cost)" col="col-span-12 md:col-span-2" />
                                <x-form.input name="items[{{ $index }}][remarks]" :label="__('Line Notes')" :value="old('items.'.$index.'.remarks')" col="col-span-12 md:col-span-1" />
                            </div>
                        @endforeach
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.purchasing.receipts.index') }}" class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">
                            {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="h-12 px-7 rounded-full bg-[#059669] text-white inline-flex items-center">
                            {{ __('Post Receipt') }}
                        </button>
                    </div>
                </form>
            @endcan
        @endif
    </div>
@endsection
