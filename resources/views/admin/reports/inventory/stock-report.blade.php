@extends('admin.layouts.master')

@section('title', __('Stock Report'))

@push('breadcrumb')
    <x-breadcrumb :items="[
        ['label' => __('Inventory Reports'), 'url' => route('admin.reports.inventory.index')],
    ]" current="{{ __('Stock Report') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Stock Report') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Review stock flow, material consumption, transfer movement, and open alert exposure across accessible sites and stores.') }}</p>
            </div>
            <a href="{{ route('admin.reports.inventory.index') }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">
                {{ __('Back to Inventory Reports') }}
            </a>
        </div>

        <form method="GET" action="{{ route('admin.reports.inventory.stock') }}" class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="grid grid-cols-12 gap-6">
                <x-form.select2 name="site_id" label="{{ __('Site') }}" :options="$sites->pluck('site_name', 'id')->toArray()" :selected="$filters['site_id'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                <x-form.select2 name="store_id" label="{{ __('Store') }}" :options="$stores->pluck('store_name', 'id')->toArray()" :selected="$filters['store_id'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                <x-form.select2 name="material_id" label="{{ __('Material') }}" :options="$materials->mapWithKeys(fn ($material) => [$material->id => $material->material_name . ' (' . $material->material_code . ')'])->toArray()" :selected="$filters['material_id'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                <x-form.select2 name="transaction_type" label="{{ __('Transaction Type') }}" :options="\App\Enums\InventoryTransactionType::options()" :selected="$filters['transaction_type'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                <x-form.select2 name="transfer_status" label="{{ __('Transfer Status') }}" :options="\App\Enums\MaterialTransferStatus::options()" :selected="$filters['transfer_status'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                <x-form.input name="date_from" label="{{ __('Date From') }}" type="date" :value="$filters['date_from'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                <x-form.input name="date_to" label="{{ __('Date To') }}" type="date" :value="$filters['date_to'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
            </div>
            <div class="flex items-center justify-end gap-3 mt-4">
                <a href="{{ route('admin.reports.inventory.stock') }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Reset') }}</a>
                <button type="submit" class="h-9 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center justify-center text-xs">{{ __('Apply Filters') }}</button>
            </div>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4">
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-5"><p class="text-xs uppercase text-[#8D9BAD]">{{ __('Transactions') }}</p><p class="text-2xl font-bold text-[#0F172A] mt-2">{{ $report['summary']['transactions'] }}</p></div>
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-5"><p class="text-xs uppercase text-[#8D9BAD]">{{ __('Quantity In') }}</p><p class="text-2xl font-bold text-[#0F172A] mt-2">{{ number_format((float) $report['summary']['quantity_in'], 3) }}</p></div>
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-5"><p class="text-xs uppercase text-[#8D9BAD]">{{ __('Quantity Out') }}</p><p class="text-2xl font-bold text-[#0F172A] mt-2">{{ number_format((float) $report['summary']['quantity_out'], 3) }}</p></div>
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-5"><p class="text-xs uppercase text-[#8D9BAD]">{{ __('Low Stock Alerts') }}</p><p class="text-2xl font-bold text-[#0F172A] mt-2">{{ $report['summary']['low_stock_alerts'] }}</p></div>
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-5"><p class="text-xs uppercase text-[#8D9BAD]">{{ __('Transfers In Transit') }}</p><p class="text-2xl font-bold text-[#0F172A] mt-2">{{ $report['summary']['transfers_in_transit'] }}</p></div>
        </div>

        @include('admin.reports.partials.export-panel', [
            'reportType' => 'inventory',
            'filters' => $filters,
            'recentExports' => $recentExports,
        ])

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Top Material Consumption') }}</h2>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-sm">
                    <thead>
                        <tr class="text-left text-[#8D9BAD] border-b border-[#E2E6EA]">
                            @foreach (array_keys(($report['materialConsumption']->first() ?? [])) as $heading)
                                <th class="py-3 pr-4">{{ __(ucwords(str_replace('_', ' ', $heading))) }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($report['materialConsumption'] as $row)
                            <tr class="border-b border-[#F2F4F7]">
                                @foreach ($row as $value)
                                    <td class="py-4 pr-4 text-[#0F172A]">{{ $value }}</td>
                                @endforeach
                            </tr>
                        @empty
                            <tr><td class="py-6 text-center text-[#8D9BAD]" colspan="4">{{ __('No material consumption data found for the current filters.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Stock Status Snapshot') }}</h2>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1100px] text-sm">
                    <thead>
                        <tr class="text-left text-[#8D9BAD] border-b border-[#E2E6EA]">
                            <th class="py-3 pr-4">{{ __('Site') }}</th>
                            <th class="py-3 pr-4">{{ __('Store') }}</th>
                            <th class="py-3 pr-4">{{ __('Material') }}</th>
                            <th class="py-3 pr-4">{{ __('On Hand') }}</th>
                            <th class="py-3 pr-4">{{ __('Reserved') }}</th>
                            <th class="py-3 pr-4">{{ __('Reorder') }}</th>
                            <th class="py-3 pr-4">{{ __('Average Cost') }}</th>
                            <th class="py-3 pr-4">{{ __('Last Movement') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($report['stockStatus'] as $stock)
                            <tr class="border-b border-[#F2F4F7]">
                                <td class="py-4 pr-4 text-[#0F172A]">{{ $stock->site?->site_name ?? '—' }}</td>
                                <td class="py-4 pr-4 text-[#0F172A]">{{ $stock->store?->store_name ?? '—' }}</td>
                                <td class="py-4 pr-4 text-[#0F172A]">{{ $stock->material?->material_name ?? '—' }}</td>
                                <td class="py-4 pr-4 text-[#0F172A]">{{ $stock->quantity_on_hand }}</td>
                                <td class="py-4 pr-4 text-[#0F172A]">{{ $stock->quantity_reserved }}</td>
                                <td class="py-4 pr-4 text-[#0F172A]">{{ $stock->reorder_level }}</td>
                                <td class="py-4 pr-4 text-[#0F172A]">{{ $stock->average_cost }}</td>
                                <td class="py-4 pr-4 text-[#0F172A]">{{ $stock->last_transaction_at?->format('d M Y, h:i A') ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td class="py-6 text-center text-[#8D9BAD]" colspan="8">{{ __('No stock snapshot rows found for the current filters.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12 xl:col-span-7 bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Inventory Transactions') }}</h2>
                <div class="dashboard-table-shell overflow-hidden rounded-xl border border-[#E2E6EA]">
                    <div class="overflow-x-auto">
                        {{ $dataTable->table(['class' => 'w-full min-w-[1100px] text-sm', 'id' => 'InventoryReportTable']) }}
                    </div>
                </div>
            </div>

            <div class="col-span-12 xl:col-span-5 bg-white rounded-2xl border border-[#E2E6EA] p-6">
                <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Transfer Watchlist') }}</h2>
                <div class="space-y-3">
                    @forelse ($report['transfers'] as $transfer)
                        <div class="rounded-xl border border-[#E2E6EA] px-4 py-4">
                            <div class="font-semibold text-[#0F172A]">{{ $transfer->transfer_number }}</div>
                            <div class="text-sm text-[#8D9BAD] mt-1">{{ $transfer->sourceSite?->site_name ?? '—' }} -> {{ $transfer->destinationSite?->site_name ?? '—' }}</div>
                            <div class="text-sm text-[#475467] mt-2">{{ __('Status') }}: {{ str_replace('_', ' ', $transfer->status?->value ?? $transfer->status) }}</div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-[#D6DEE6] bg-[#FAFBFC] px-6 py-10 text-center text-[#8D9BAD]">
                            {{ __('No transfers found for the current filters.') }}
                        </div>
                    @endforelse
                </div>
                <div class="mt-4">{{ $report['transfers']->links() }}</div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
@endpush
