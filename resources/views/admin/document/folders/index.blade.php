@extends('admin.layouts.master')

@section('title', __('Document Folders'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Document Folders') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Document Folders') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Manage repository structure separately from the main document listing.') }}</p>
            </div>
            @can('admin.documents.folders.store')
                <x-button.create text="{{ __('Add Folder') }}" :url="route('admin.documents.folders.create', ['site_id' => request('site_id')])" />
            @endcan
        </div>

        <div class="table-filter-bar justify-between-wrap">
            <div class="table-search-box">
                <input id="document_folder_search" type="text" value="{{ $filters['search'] }}" placeholder="{{ __('Search by folder name or path…') }}" class="custom-input">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="table-filter-group">
                <div class="table-filter-item">
                    <x-form.select2 name="document_folder_site_id" inputId="document_folder_site_id" :options="collect(['' => __('All Accessible Sites')])->merge($sites->pluck('site_name', 'id')->toArray())->toArray()" :selected="$filters['site_id']" placeholder="{{ __('Filter by site') }}" col="" mb="mb-0" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[960px]', 'id' => 'DocumentFolderTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        window.documentFolderFilters = @json($filters);

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['DocumentFolderTable'];
            const searchInput = document.getElementById('document_folder_search');
            const resetButton = document.getElementById('document_folder_filter_reset');

            if (!table) {
                return;
            }

            searchInput?.addEventListener('input', function () {
                window.documentFolderFilters.search = this.value;
                table.ajax.reload();
            });

            $('#document_folder_site_id').on('change', function () {
                window.documentFolderFilters.site_id = $(this).val();
                table.ajax.reload();
            });

            resetButton?.addEventListener('click', function () {
                window.documentFolderFilters = {
                    search: '',
                    site_id: '',
                };

                if (searchInput) {
                    searchInput.value = '';
                }

                $('#document_folder_site_id').val('').trigger('change');
                table.ajax.reload();
            });
        });
    </script>
    {{ $dataTable->scripts() }}
@endpush
