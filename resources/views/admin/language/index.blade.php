@extends('admin.layouts.master')

@section('title', __('Languages'))

@section('content')
    <!-- main page -->
    <div class="page__body p-6">

            <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Languages') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Manage your languages and translations') }}</p>
            </div>
            @can('admin.language.store')
                <x-button.create text="{{ __('Add Language') }}" :url="route('admin.language.create')" />
            @endcan
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="relative flex items-center">
                <input id="languageSearchInput" type="text" placeholder="{{ __('Search languages, title, name...') }}"
                    class="custom-input w-full sm:w-auto sm:min-w-[255px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table([
        'class' => 'w-full min-w-[900px]',
        'id' => 'DataTable',
    ]) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dt = window.LaravelDataTables && (window.LaravelDataTables['DataTable'] || window.LaravelDataTables['languageTable']);

            const searchInput = document.getElementById('languageSearchInput');
            if (dt && searchInput) {
                searchInput.addEventListener('input', function () {
                    dt.search(this.value).draw();
                });
            }

            document.addEventListener('click', function (event) {
                const link = event.target.closest('.js-set-default');
                if (!link) return;

                event.preventDefault();

                const url = link.getAttribute('href');
                const languageTitle = link.dataset.languageTitle || 'this language';

                showConfirmDialog({
                    title: 'Set Default Language',
                    message: `Are you sure you want to set <strong>"${languageTitle}"</strong> as default?`,
                    icon: 'question',
                    confirmText: 'Yes, set default',
                    cancelText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            });
        });
    </script>
@endpush
