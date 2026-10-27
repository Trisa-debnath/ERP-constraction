@extends('admin.layouts.master')

@section('title', __('Document Categories'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Document Categories') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Document Categories') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Maintain reusable document labels for repository search and classification.') }}</p>
            </div>
            @if (auth()->user()?->canManageDocumentCategories())
                <x-button.create text="{{ __('Add Category') }}" :url="route('admin.documents.categories.create')" />
            @endif
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative flex items-center">
                <input id="document_category_search" type="text" value="{{ $filters['search'] }}" placeholder="{{ __('Search by name, code, or description…') }}" class="custom-input w-full sm:w-auto sm:min-w-[300px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="document_category_status" inputId="document_category_status" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" :selected="$filters['status']" placeholder="{{ __('Filter by status') }}" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[860px]', 'id' => 'DocumentCategoryTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        window.documentCategoryFilters = @json($filters);

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['DocumentCategoryTable'];
            const searchInput = document.getElementById('document_category_search');
            const resetButton = document.getElementById('document_category_filter_reset');

            if (!table) {
                return;
            }

            searchInput?.addEventListener('input', function () {
                window.documentCategoryFilters.search = this.value;
                table.ajax.reload();
            });

            $('#document_category_status').on('change', function () {
                window.documentCategoryFilters.status = $(this).val();
                table.ajax.reload();
            });

            resetButton?.addEventListener('click', function () {
                window.documentCategoryFilters = {
                    search: '',
                    status: '',
                };

                if (searchInput) {
                    searchInput.value = '';
                }

                $('#document_category_status').val('').trigger('change');
                table.ajax.reload();
            });
        });
    </script>
    {{ $dataTable->scripts() }}
@endpush
