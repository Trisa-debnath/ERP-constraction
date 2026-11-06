@extends('admin.layouts.master')

@section('title', __($reportType->label()))

@push('breadcrumb')
    <x-breadcrumb :items="[
        ['label' => __('Inventory Reports'), 'url' => route('admin.reports.inventory.index')],
    ]" current="{{ __($reportType->label()) }}" />
@endpush

@php
    $options = $filterOptions;
    $filterFields = [
        ['name' => 'project_id', 'label' => __('Project'), 'options' => $options['projects']->pluck('project_name', 'id')->toArray()],
        ['name' => 'site_id', 'label' => __('Site'), 'options' => $options['sites']->pluck('site_name', 'id')->toArray()],
        ['name' => 'store_id', 'label' => __('Store'), 'options' => $options['stores']->pluck('store_name', 'id')->toArray()],
        ['name' => 'material_category_id', 'label' => __('Material Category'), 'options' => $options['materialCategories']->pluck('name', 'id')->toArray()],
        ['name' => 'material_id', 'label' => __('Material'), 'options' => $options['materials']->mapWithKeys(fn ($material) => [$material->id => $material->material_name . ' (' . $material->material_code . ')'])->toArray()],
        ['name' => 'supplier_id', 'label' => __('Supplier'), 'options' => $options['suppliers']->pluck('supplier_name', 'id')->toArray()],
        ['name' => 'source_project_id', 'label' => __('Source Project'), 'options' => $options['projects']->pluck('project_name', 'id')->toArray()],
        ['name' => 'source_site_id', 'label' => __('Source Site'), 'options' => $options['sites']->pluck('site_name', 'id')->toArray()],
        ['name' => 'source_store_id', 'label' => __('Source Store'), 'options' => $options['stores']->pluck('store_name', 'id')->toArray()],
        ['name' => 'destination_project_id', 'label' => __('Destination Project'), 'options' => $options['projects']->pluck('project_name', 'id')->toArray()],
        ['name' => 'destination_site_id', 'label' => __('Destination Site'), 'options' => $options['sites']->pluck('site_name', 'id')->toArray()],
        ['name' => 'destination_store_id', 'label' => __('Destination Store'), 'options' => $options['stores']->pluck('store_name', 'id')->toArray()],
    ];

    $fieldMap = [
        'stock' => ['project_id', 'site_id', 'store_id', 'material_category_id', 'material_id', 'stock_date'],
        'material_cost' => ['date_from', 'date_to', 'project_id', 'site_id', 'store_id', 'material_category_id', 'material_id'],
        'site_material_cost' => ['date_from', 'date_to', 'project_id', 'site_id'],
        'receipts' => ['date_from', 'date_to', 'project_id', 'site_id', 'store_id', 'supplier_id', 'material_id', 'status'],
        'issues' => ['date_from', 'date_to', 'project_id', 'site_id', 'store_id', 'material_id', 'status'],
        'transfers' => ['date_from', 'date_to', 'source_project_id', 'source_site_id', 'source_store_id', 'destination_project_id', 'destination_site_id', 'destination_store_id', 'material_id', 'status'],
        'consumption' => ['date_from', 'date_to', 'project_id', 'site_id', 'store_id', 'material_category_id', 'material_id'],
        'wastage' => ['date_from', 'date_to', 'project_id', 'site_id', 'store_id', 'material_id', 'status'],
        'adjustments' => ['date_from', 'date_to', 'project_id', 'site_id', 'store_id', 'material_id', 'adjustment_type', 'status'],
        'valuation' => ['project_id', 'site_id', 'store_id', 'material_category_id', 'material_id', 'valuation_date'],
        'material_ledger' => ['material_id', 'project_id', 'site_id', 'store_id', 'date_from', 'date_to'],
        'material_movement' => ['date_from', 'date_to', 'movement_type', 'project_id', 'site_id', 'store_id', 'material_id', 'status'],
    ];
@endphp

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __($reportType->label()) }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __($reportType->description()) }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.reports.inventory.index') }}" class="h-11 px-5 rounded-full border border-[#E2E6EA] text-[#475467] inline-flex items-center">{{ __('All Reports') }}</a>
                <a href="{{ route($reportType->printRouteName(), $filters) }}" target="_blank" class="h-11 px-5 rounded-full border border-[#E2E6EA] text-[#475467] inline-flex items-center">{{ __('Print') }}</a>
            </div>
        </div>

        <form method="GET" action="{{ route($reportType->routeName()) }}" class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="grid grid-cols-12 gap-6">
                @foreach ($fieldMap[$reportType->value] as $field)
                    @php $config = collect($filterFields)->firstWhere('name', $field); @endphp
                    @if ($config)
                        <x-form.select2 :name="$config['name']" :label="$config['label']" :options="$config['options']" :selected="$filters[$config['name']] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                    @elseif (in_array($field, ['date_from', 'date_to', 'stock_date', 'valuation_date'], true))
                        <x-form.input :name="$field" :label="__(str($field)->replace('_', ' ')->title()->toString())" type="date" :value="$filters[$field] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                    @elseif ($field === 'status')
                        @php
                            $statusOptions = match ($reportType->value) {
                                'issues' => $options['issueStatuses'],
                                'transfers' => $options['transferStatuses'],
                                'adjustments' => $options['adjustmentStatuses'],
                                default => ['pending' => 'Pending', 'approved' => 'Approved'],
                            };
                        @endphp
                        <x-form.select2 name="status" label="{{ __('Status') }}" :options="$statusOptions" :selected="$filters['status'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                    @elseif ($field === 'adjustment_type')
                        <x-form.select2 name="adjustment_type" label="{{ __('Adjustment Type') }}" :options="$options['adjustmentTypes']" :selected="$filters['adjustment_type'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                    @elseif ($field === 'movement_type')
                        <x-form.select2 name="movement_type" label="{{ __('Movement Type') }}" :options="$options['movementTypes']" :selected="$filters['movement_type'] ?? null" col="col-span-12 sm:col-span-6 lg:col-span-3" mb="mb-0" />
                    @endif
                @endforeach
            </div>
            <div class="flex items-center justify-end gap-3 mt-4">
                <a href="{{ route($reportType->routeName()) }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Reset') }}</a>
                <button type="submit" class="h-9 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center justify-center text-xs">{{ __('Apply Filters') }}</button>
            </div>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach ($summaryCards as $card)
                <div class="bg-white rounded-2xl border border-[#E2E6EA] p-5">
                    <p class="text-xs uppercase text-[#8D9BAD]">{{ __($card['label']) }}</p>
                    <p class="text-2xl font-bold text-[#0F172A] mt-2">{{ $card['value'] }}</p>
                </div>
            @endforeach
        </div>

        @include('admin.reports.partials.export-panel', [
            'reportType' => $reportType->exportKey(),
            'filters' => $filters,
            'recentExports' => $recentExports,
        ])

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="dashboard-table-shell overflow-hidden rounded-xl border border-[#E2E6EA]">
                <div class="overflow-x-auto">
                    {{ $dataTable->table(['class' => 'w-full min-w-[1200px] text-sm']) }}
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <h2 class="text-lg font-semibold text-[#0F172A] mb-4">{{ __('Totals') }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
                @forelse ($footerTotals as $label => $value)
                    <div class="rounded-2xl border border-[#EEF2F6] bg-[#FAFBFC] px-4 py-4">
                        <p class="text-xs uppercase text-[#8D9BAD]">{{ __($label) }}</p>
                        <p class="text-lg font-semibold text-[#0F172A] mt-2">{{ $value }}</p>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-[#D6DEE6] bg-[#FAFBFC] px-6 py-10 text-center text-[#8D9BAD] col-span-full">
                        {{ __('No totals available for the current filters.') }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
@endpush
