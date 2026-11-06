@extends('admin.layouts.master')

@section('title', __('Create Purchase Return'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Create Purchase Return') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Purchase Return') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Enter a goods receipt number to load items, select which materials to return, and specify quantities.') }}</p>
        </div>

        <form method="GET" class="grid grid-cols-12 gap-4 bg-white rounded-2xl border border-[#E2E6EA] p-5">
            <div class="col-span-12 md:col-span-8">
                <x-form.input name="receipt_number" :label="__('Goods Receipt Number')" :value="request('receipt_number')" placeholder="{{ __('Enter receipt number') }}" />
            </div>
            <div class="col-span-12 md:col-span-4 flex items-end justify-end">
                <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center text-sm">{{ __('Load Receipt') }}</button>
            </div>
        </form>

        @if (request('receipt_number'))
            <div id="receipt-loading" class="text-center py-10 text-[#8D9BAD]">{{ __('Loading receipt details…') }}</div>
            <div id="receipt-error" class="hidden text-center py-10 text-red-500"></div>
            <div id="receipt-form" class="hidden">
                @can('admin.purchasing.returns.store')
                    <form action="{{ route('admin.purchasing.returns.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <input type="hidden" name="purchase_receipt_id" id="hidden_purchase_receipt_id" value="">
                        <input type="hidden" name="site_id" id="hidden_site_id" value="">
                        <input type="hidden" name="store_id" id="hidden_store_id" value="">

                        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                            <div class="grid grid-cols-12 gap-6">
                                <div class="col-span-12 md:col-span-3">
                                    <label class="block text-sm font-medium text-[#8D9BAD]">{{ __('Receipt Number') }}</label>
                                    <div class="mt-2 font-semibold text-[#0F172A]" id="display-receipt-number"></div>
                                </div>
                                <div class="col-span-12 md:col-span-3">
                                    <label class="block text-sm font-medium text-[#8D9BAD]">{{ __('Site') }}</label>
                                    <div class="mt-2 font-semibold text-[#0F172A]" id="display-site-name"></div>
                                </div>
                                <div class="col-span-12 md:col-span-3">
                                    <label class="block text-sm font-medium text-[#8D9BAD]">{{ __('Store') }}</label>
                                    <div class="mt-2 font-semibold text-[#0F172A]" id="display-store-name"></div>
                                </div>
                                <div class="col-span-12 md:col-span-3">
                                    <label class="block text-sm font-medium text-[#8D9BAD]">{{ __('Supplier') }}</label>
                                    <div class="mt-2 font-semibold text-[#0F172A]" id="display-supplier-name"></div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 space-y-4">
                            <div>
                                <h2 class="text-lg font-semibold text-[#0f172a]">{{ __('Return Items') }}</h2>
                                <p class="text-sm text-[#8D9BAD] mt-1">{{ __('Check the materials you want to return and enter the return quantity. Return quantity cannot exceed the accepted quantity.') }}</p>
                            </div>

                            <div class="hidden md:grid grid-cols-12 gap-4 px-4 py-2 text-xs uppercase font-semibold text-[#8D9BAD] tracking-wider">
                                <div class="col-span-1 w-12"></div>
                                <div class="col-span-4">{{ __('Material') }}</div>
                                <div class="col-span-2">{{ __('Accepted Qty') }}</div>
                                <div class="col-span-2">{{ __('Return Qty') }}</div>
                                <div class="col-span-3">{{ __('Remarks') }}</div>
                            </div>

                            <div id="return-items-container" class="space-y-3"></div>

                            <div class="flex items-center justify-end gap-2 pt-3 border-t border-[#E2E6EA]">
                                <span class="text-sm text-[#8D9BAD]">{{ __('Total Return Quantity:') }}</span>
                                <span id="total-return-qty" class="text-lg font-bold text-[#0F172A]">0.000</span>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
                            <x-form.textarea name="remarks" :label="__('Return Remarks')" :value="old('remarks')" col="col-span-12" />
                        </div>

                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.purchasing.returns.create') }}" class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">
                                {{ __('Cancel') }}
                            </a>
                            <button type="submit" id="submit-btn" class="h-12 px-7 rounded-full bg-[#2563EB] text-white inline-flex items-center">
                                {{ __('Create Return') }}
                            </button>
                        </div>
                    </form>
                @endcan
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var receiptNumber = @json(request('receipt_number'));
            if (!receiptNumber) return;

            var loading = document.getElementById('receipt-loading');
            var errorEl = document.getElementById('receipt-error');
            var formEl = document.getElementById('receipt-form');
            var container = document.getElementById('return-items-container');
            var totalEl = document.getElementById('total-return-qty');
            var form = formEl.querySelector('form');

            fetch('{{ route("admin.purchasing.returns.lookup-receipt") }}?receipt_number=' + encodeURIComponent(receiptNumber), {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
            })
            .then(function (r) { return r.json().then(function (data) { return { ok: r.ok, data: data }; }); })
            .then(function (result) {
                var ok = result.ok, data = result.data;
                if (!ok || data.error) {
                    loading.classList.add('hidden');
                    errorEl.textContent = data.error || '{{ __("Failed to load receipt.") }}';
                    errorEl.classList.remove('hidden');
                    return;
                }

                loading.classList.add('hidden');
                formEl.classList.remove('hidden');

                document.getElementById('hidden_purchase_receipt_id').value = data.purchase_receipt_id;
                document.getElementById('hidden_site_id').value = data.site_id;
                document.getElementById('hidden_store_id').value = data.store_id;
                document.getElementById('display-receipt-number').textContent = data.receipt_number;
                document.getElementById('display-site-name').textContent = data.site_name;
                document.getElementById('display-store-name').textContent = data.store_name;
                document.getElementById('display-supplier-name').textContent = data.supplier_name || '—';

                container.innerHTML = '';

                data.items.forEach(function (item, index) {
                    var maxQty = parseFloat(item.accepted_quantity);
                    var row = document.createElement('div');
                    row.className = 'grid grid-cols-12 gap-4 rounded-2xl border border-[#E2E6EA] p-4 items-center';
                    row.dataset.acceptedQty = maxQty;

                    row.innerHTML =
                        '<div class="col-span-12 md:col-span-1 flex items-center justify-center">' +
                            '<input type="checkbox" class="return-checkbox h-5 w-5 rounded border-[#E2E6EA] text-[#2563EB] focus:ring-[#2563EB]">' +
                        '</div>' +
                        '<div class="col-span-12 md:col-span-4">' +
                            '<div class="text-xs uppercase text-[#8D9BAD]">{{ __("Material") }}</div>' +
                            '<div class="font-semibold text-[#0F172A] mt-2">' + (item.material_name || '') + '</div>' +
                            '<div class="text-sm text-[#8D9BAD]">' + (item.material_code || '') + ' · ' + (item.unit || '') + '</div>' +
                        '</div>' +
                        '<div class="col-span-6 md:col-span-2">' +
                            '<div class="text-xs uppercase text-[#8D9BAD]">{{ __("Accepted Qty") }}</div>' +
                            '<div class="font-semibold text-[#0F172A] mt-2">' + maxQty.toFixed(3) + '</div>' +
                        '</div>' +
                        '<div class="col-span-6 md:col-span-2">' +
                            '<label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __("Return Qty") }}</label>' +
                            '<input type="number" name="items[' + index + '][quantity_returned]" value="0.000" min="0" step="0.001" max="' + maxQty + '" ' +
                                'class="return-qty mt-2 w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-[#2563EB] focus:bg-white outline-none" disabled>' +
                            '<input type="hidden" name="items[' + index + '][purchase_receipt_item_id]" value="' + item.purchase_receipt_item_id + '">' +
                        '</div>' +
                        '<div class="col-span-12 md:col-span-3">' +
                            '<label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">{{ __("Remarks") }}</label>' +
                            '<input type="text" name="items[' + index + '][remarks]" value="" disabled ' +
                                'class="item-remarks mt-2 w-full rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] px-4 py-3 text-[#0F172A] focus:border-[#2563EB] focus:bg-white outline-none">' +
                        '</div>';

                    container.appendChild(row);
                });

                function updateTotal() {
                    var total = 0;
                    var checkboxes = container.querySelectorAll('.return-checkbox');
                    for (var i = 0; i < checkboxes.length; i++) {
                        if (checkboxes[i].checked) {
                            var qty = checkboxes[i].closest('.grid').querySelector('.return-qty');
                            total += parseFloat(qty.value) || 0;
                        }
                    }
                    totalEl.textContent = total.toFixed(3);
                }

                container.addEventListener('change', function (e) {
                    if (!e.target.classList.contains('return-checkbox')) return;
                    var row = e.target.closest('.grid');
                    var qtyInput = row.querySelector('.return-qty');
                    var remarksInput = row.querySelector('.item-remarks');

                    if (e.target.checked) {
                        qtyInput.disabled = false;
                        remarksInput.disabled = false;
                        qtyInput.focus();
                        qtyInput.select();
                    } else {
                        qtyInput.disabled = true;
                        qtyInput.value = '0.000';
                        remarksInput.disabled = true;
                        remarksInput.value = '';
                    }
                    updateTotal();
                });

                container.addEventListener('input', function (e) {
                    if (!e.target.classList.contains('return-qty')) return;
                    var row = e.target.closest('.grid');
                    var max = parseFloat(row.dataset.acceptedQty);
                    var val = parseFloat(e.target.value) || 0;
                    if (val > max) {
                        e.target.value = max.toFixed(3);
                    }
                    updateTotal();
                });

                form.addEventListener('submit', function (e) {
                    var checked = container.querySelectorAll('.return-checkbox:checked');

                    if (checked.length === 0) {
                        e.preventDefault();
                        Swal.fire('{{ __("Validation Error") }}', '{{ __("Please select at least one item to return.") }}', 'warning');
                        return;
                    }

                    for (var i = 0; i < checked.length; i++) {
                        var row = checked[i].closest('.grid');
                        var qty = parseFloat(row.querySelector('.return-qty').value) || 0;
                        if (qty <= 0) {
                            e.preventDefault();
                            Swal.fire('{{ __("Validation Error") }}', '{{ __("Return quantity must be greater than zero for all selected items.") }}', 'warning');
                            return;
                        }
                    }

                    var checkboxes = container.querySelectorAll('.return-checkbox');
                    for (var j = 0; j < checkboxes.length; j++) {
                        var row = checkboxes[j].closest('.grid');
                        if (!checkboxes[j].checked) {
                            var qtyInput = row.querySelector('.return-qty');
                            var remarksInput = row.querySelector('.item-remarks');
                            var hiddenInput = row.querySelector('input[type="hidden"]');
                            qtyInput.removeAttribute('name');
                            remarksInput.removeAttribute('name');
                            hiddenInput.removeAttribute('name');
                        }
                    }
                });
            })
            .catch(function () {
                loading.classList.add('hidden');
                errorEl.textContent = '{{ __("An error occurred while loading the receipt.") }}';
                errorEl.classList.remove('hidden');
            });
        });
    </script>
@endpush
