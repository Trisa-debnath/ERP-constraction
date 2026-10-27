@extends('admin.layouts.master')

@section('title', __('Purchase Returns'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Purchase Returns') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Purchase Returns') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Return purchased goods to suppliers and adjust site stock accordingly.') }}</p>
            </div>
            @can('admin.purchasing.returns.store')
                <x-button.create text="{{ __('Create Return') }}" :url="route('admin.purchasing.returns.create')" />
            @endcan
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative flex items-center">
                <input id="purchase_return_search" type="text" placeholder="{{ __('Search returns…') }}" class="custom-input w-full sm:w-auto sm:min-w-[255px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="purchase_return_site" inputId="purchase_return_site" :options="collect(['' => __('All Sites')])->merge($sites)->toArray()" selected="" placeholder="{{ __('Filter by site') }}" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1180px]', 'id' => 'PurchaseReturnsTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.purchaseReturnFilters = {
            site: @json(request('filter_site', '')),
            search: @json(request('filter_search', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['PurchaseReturnsTable'];
            const searchInput = document.getElementById('purchase_return_search');

            if (!table) {
                return;
            }

            $('#purchase_return_site').on('change', function () {
                window.purchaseReturnFilters.site = $(this).val();
                table.ajax.reload();
            });

            searchInput?.addEventListener('input', function () {
                window.purchaseReturnFilters.search = this.value;
                table.ajax.reload();
            });
        });
    </script>
@endpush
