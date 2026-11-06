@extends('admin.layouts.master')

@section('title', __('Request Stock Adjustment'))

@php
    $formItems = old('items', [
        ['material_id' => '', 'counted_quantity' => '', 'reason' => ''],
    ]);
@endphp

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Request Stock Adjustment') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Request Stock Adjustment') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Count stock physically, submit the variance, and let the approval workflow post the ledger changes.') }}</p>
        </div>

        @can('admin.stock-adjustments.store')
            <form action="{{ route('admin.stock-adjustments.store') }}" method="POST" class="space-y-6">
                @csrf
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                    <div class="grid grid-cols-12 gap-6">
                        <x-form.select2 name="site_id" label="{{ __('Site') }}" :options="$sites" :selected="old('site_id')" req="true" />
                        <x-form.select2 name="store_id" label="{{ __('Store') }}" :options="$stores" :selected="old('store_id')" req="true" />
                        <x-form.input name="adjustment_date" label="{{ __('Adjustment Date') }}" type="date" :value="old('adjustment_date', now()->toDateString())" req="true" />
                        <x-form.input name="reason" label="{{ __('Reason') }}" :value="old('reason')" req="true" />
                        <x-form.textarea name="remarks" label="{{ __('Remarks') }}" :value="old('remarks')" col="col-span-12" />
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Counted Items') }}</h2>
                        <button type="button" data-add-adjustment-row
                            class="h-8.5 px-3.5 rounded-lg border border-blue-200 bg-blue-50/50 text-blue-600 hover:bg-blue-50 hover:border-blue-300 font-medium text-xs inline-flex items-center gap-1.5">{{ __('Add Row') }}</button>
                    </div>

                    <div class="space-y-4" data-adjustment-items data-next-index="{{ count($formItems) }}">
                        @foreach ($formItems as $index => $item)
                            <div class="grid grid-cols-12 gap-4 border border-[#E2E6EA] rounded-2xl p-4" data-adjustment-item>
                                <div class="col-span-12 md:col-span-5">
                                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Material') }}</label>
                                    <select class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none"
                                        name="items[{{ $index }}][material_id]">
                                        <option value="">{{ __('Select Material') }}</option>
                                        @foreach ($materials as $materialId => $materialLabel)
                                            <option value="{{ $materialId }}" @selected(($item['material_id'] ?? null) == $materialId)>{{ $materialLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-span-12 md:col-span-3">
                                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Counted Quantity') }}</label>
                                    <input type="text" class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5] text-[#4A5568] outline-none focus:border-blue-500 focus:bg-white transition-all"
                                        name="items[{{ $index }}][counted_quantity]" value="{{ $item['counted_quantity'] ?? '' }}">
                                </div>
                                <div class="col-span-12 md:col-span-3">
                                    <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Item Reason') }}</label>
                                    <input type="text" class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5] text-[#4A5568] outline-none focus:border-blue-500 focus:bg-white transition-all"
                                        name="items[{{ $index }}][reason]" value="{{ $item['reason'] ?? '' }}">
                                </div>
                                <div class="col-span-12 md:col-span-1 flex items-end justify-end">
                                    <button type="button" data-remove-adjustment-row class="h-11 px-3 rounded-full text-[#DC2626] border border-[#FECACA]">
                                        {{ __('Remove') }}
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <template id="stock-adjustment-item-template">
                        <div class="grid grid-cols-12 gap-4 border border-[#E2E6EA] rounded-2xl p-4" data-adjustment-item>
                            <div class="col-span-12 md:col-span-5">
                                <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Material') }}</label>
                                <select class="w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-blue-500 focus:bg-white outline-none" data-name="material_id">
                                    <option value="">{{ __('Select Material') }}</option>
                                    @foreach ($materials as $materialId => $materialLabel)
                                        <option value="{{ $materialId }}">{{ $materialLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-span-12 md:col-span-3">
                                <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Counted Quantity') }}</label>
                                <input type="text" class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5] text-[#4A5568] outline-none focus:border-blue-500 focus:bg-white transition-all"
                                    data-name="counted_quantity">
                            </div>
                            <div class="col-span-12 md:col-span-3">
                                <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em] mb-2">{{ __('Item Reason') }}</label>
                                <input type="text" class="w-full h-11 md:h-12 px-4 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5] text-[#4A5568] outline-none focus:border-blue-500 focus:bg-white transition-all"
                                    data-name="reason">
                            </div>
                            <div class="col-span-12 md:col-span-1 flex items-end justify-end">
                                <button type="button" data-remove-adjustment-row class="h-11 px-3 rounded-full text-[#DC2626] border border-[#FECACA]">
                                    {{ __('Remove') }}
                                </button>
                            </div>
                        </div>
                    </template>

                    <x-input-error :messages="$errors->get('items')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('admin.stock-adjustments.index') }}"
                        class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] hover:bg-[#F1F3F5] transition-all inline-flex items-center">
                        {{ __('Cancel') }}
                    </a>
                    <button type="submit"
                        class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-sm">
                        {{ __('Submit Adjustment') }}
                    </button>
                </div>
            </form>
        @endcan
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            const container = document.querySelector('[data-adjustment-items]');
            const addButton = document.querySelector('[data-add-adjustment-row]');
            const template = document.getElementById('stock-adjustment-item-template');

            if (!container || !addButton || !template) {
                return;
            }

            const assignNames = function(row, index) {
                row.querySelectorAll('[data-name]').forEach(function(field) {
                    field.name = `items[${index}][${field.dataset.name}]`;
                });
            };

            addButton.addEventListener('click', function() {
                const fragment = template.content.cloneNode(true);
                const row = fragment.querySelector('[data-adjustment-item]');
                const nextIndex = Number(container.dataset.nextIndex || 0);

                assignNames(row, nextIndex);
                container.dataset.nextIndex = String(nextIndex + 1);
                container.appendChild(fragment);
            });

            container.addEventListener('click', function(event) {
                const removeButton = event.target.closest('[data-remove-adjustment-row]');

                if (!removeButton) {
                    return;
                }

                removeButton.closest('[data-adjustment-item]')?.remove();
            });
        })();
    </script>
@endpush
