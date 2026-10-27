@extends('admin.layouts.master')

@section('title', __('Payment Certificates'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Payment Certificates') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Payment Certificates') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Interim payment certificates with retention, advance and withholding.') }}</p>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                @can('admin.subcontractors.certificates.export')
                    <a href="{{ route('admin.subcontractors.certificates.export', ['format' => 'csv']) }}"
                        class="h-11 px-5 rounded-full border border-[#E2E6EA] text-[#0f172a] hover:bg-[#F1F3F5] inline-flex items-center">{{ __('Export CSV') }}</a>
                    <a href="{{ route('admin.subcontractors.certificates.export', ['format' => 'xlsx']) }}"
                        class="h-11 px-5 rounded-full border border-[#E2E6EA] text-[#0f172a] hover:bg-[#F1F3F5] inline-flex items-center">{{ __('Export Excel') }}</a>
                @endcan
                @can('admin.subcontractors.certificates.store')
                    <x-button.create text="{{ __('New Certificate') }}" :url="route('admin.subcontractors.certificates.create')" />
                @endcan
            </div>
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative flex items-center">
                <input id="certificate_search" type="text" placeholder="{{ __('Search by certificate # or subcontractor…') }}" class="custom-input w-full sm:w-auto sm:min-w-[280px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="certificate_status" inputId="certificate_status" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected="" placeholder="{{ __('Filter by status') }}" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[980px]', 'id' => 'SubcontractorCertificatesTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.subcontractorCertificateFilters = {
            search: @json(request('filter_search', '')),
            status: @json(request('filter_status', '')),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['SubcontractorCertificatesTable'];

            if (!table) {
                return;
            }

            const searchInput = document.getElementById('certificate_search');

            searchInput?.addEventListener('input', function () {
                window.subcontractorCertificateFilters.search = this.value;
                table.ajax.reload();
            });

            $('#certificate_status').on('change', function () {
                window.subcontractorCertificateFilters.status = $(this).val();
                table.ajax.reload();
            });
        });
    </script>
@endpush
