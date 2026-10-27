@extends('admin.layouts.master')

@section('title', __('Documents'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Documents') }}" />
@endpush

@php
    $siteOptions = $sites
        ->map(fn ($site) => ['id' => $site->id, 'text' => $site->site_name])
        ->values()
        ->all();
    $categoryOptions = $categories
        ->map(fn ($category) => ['id' => $category->id, 'text' => $category->name])
        ->values()
        ->all();
    $folderOptions = collect([
        ['id' => 'root', 'text' => __('Root Documents')],
    ]);

    foreach ($folders as $folder) {
        $level = substr_count((string) $folder->path, '/');
        $folderOptions->push([
            'id' => $folder->id,
            'text' => str_repeat('— ', $level).$folder->name,
        ]);
    }

    $creatorSelectOptions = $creatorOptions
        ->map(fn ($user) => ['id' => $user->id, 'text' => $user->name])
        ->values()
        ->all();
@endphp

@section('content')
    <div class="page__body space-y-6 p-6">
        <section class="overflow-hidden rounded-[32px] border border-[#E5EAF0] bg-[linear-gradient(135deg,#e89c2a7a_0%,#FFFFFF_42%,#F8FAFC_100%)] p-6 shadow-[0_24px_80px_rgba(15,23,42,0.06)] md:p-8">
            <div class="grid grid-cols-12 gap-6">
                <div class="col-span-12 xl:col-span-8">
                    <span class="inline-flex items-center rounded-full border border-[#FDE68A] bg-[#FFFBEB] px-4 py-2 text-sm font-semibold text-[#B45309]">
                        {{ __('Private version-controlled storage') }}
                    </span>
                    <h1 class="mt-5 text-2xl font-bold text-[#0F172A] md:text-[32px]">{{ __('Document Repository') }}</h1>
                    <p class="mt-3 max-w-3xl text-sm leading-7 text-[#475467] md:text-base">
                        {{ __('Organize site-wise files with searchable metadata, controlled folders, immutable version history, and secure download access for project teams.') }}
                    </p>

                    <div class="mt-6 flex items-center gap-3 flex-wrap">
                        @can('admin.documents.store')
                            <a href="{{ route('admin.documents.create', ['site' => $selectedSiteId]) }}" class="inline-flex items-center rounded-full bg-[#0F172A] px-5 py-3 text-sm font-semibold text-white shadow-[0_18px_35px_rgba(15,23,42,0.16)] hover:bg-[#1E293B]">
                                {{ __('Create Document') }}
                            </a>
                        @endcan
                        <a href="#repository-results" class="inline-flex items-center rounded-full border border-[#E2E8F0] px-5 py-3 text-sm font-medium text-[#475467] hover:bg-white">
                            {{ __('Browse Results') }}
                        </a>
                    </div>
                </div>

                <div class="col-span-12 xl:col-span-4">
                    <div class="grid gap-4">
                        <div class="rounded-[24px] bg-white/90 p-5 shadow-[0_18px_45px_rgba(15,23,42,0.05)]">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#8D9BAD]">{{ __('Visible documents') }}</p>
                            <p class="mt-3 text-3xl font-bold text-[#0F172A]">{{ number_format($documentCount) }}</p>
                            <p class="mt-2 text-sm text-[#64748B]">{{ __('Matches the currently loaded filter set.') }}</p>
                        </div>
                        <div class="rounded-[24px] bg-[#0F172A] p-5 text-white shadow-[0_18px_45px_rgba(15,23,42,0.14)]">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#FDE68A]">{{ __('Selected site') }}</p>
                            <p class="mt-3 text-xl font-bold">{{ $sites->firstWhere('id', $selectedSiteId)?->site_name ?? __('Choose a site below') }}</p>
                            <p class="mt-2 text-sm text-[#CBD5E1]">{{ __('Filters now reload the DataTable instantly, matching the site listing pattern.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="rounded-[28px] border border-[#E2E6EA] bg-white p-6 shadow-[0_20px_60px_rgba(15,23,42,0.04)]">
            <div class="grid grid-cols-12 gap-4">
                <x-form.input name="document_search" inputId="document_search" :label="__('Search')" :value="$filters['search']" :placeholder="__('Title, number, folder, filename, creator')" col="col-span-12 md:col-span-4" mb="mb-0" />
                <x-form.select2 name="document_site" inputId="document_site" :label="__('Site')" :options="$siteOptions" :selected="$filters['site']" :placeholder="__('All Accessible Sites')" col="col-span-12 md:col-span-4" mb="mb-0" />
                <x-form.select2 name="document_folder" inputId="document_folder" :label="__('Folder')" :options="$folderOptions->all()" :selected="$filters['folder']" :placeholder="__('All Folders')" col="col-span-12 md:col-span-4" mb="mb-0" />
                <x-form.select2 name="document_category" inputId="document_category" :label="__('Category')" :options="$categoryOptions" :selected="$filters['category']" :placeholder="__('All Categories')" col="col-span-12 md:col-span-6 lg:col-span-3" mb="mb-0" />
                <x-form.select2 name="document_creator" inputId="document_creator" :label="__('Created By')" :options="$creatorSelectOptions" :selected="$filters['creator']" :placeholder="__('All Creators')" col="col-span-12 md:col-span-6 lg:col-span-3" mb="mb-0" />
                <x-form.input name="document_date_from" inputId="document_date_from" type="date" :label="__('Date From')" :value="$filters['date_from']" col="col-span-12 md:col-span-4 lg:col-span-2" mb="mb-0" />
                <x-form.input name="document_date_to" inputId="document_date_to" type="date" :label="__('Date To')" :value="$filters['date_to']" col="col-span-12 md:col-span-4 lg:col-span-2" mb="mb-0" />
                <x-form.select2 name="document_archived" inputId="document_archived" :label="__('Archive State')" :options="['no' => __('Live Only'), 'yes' => __('Archived Only'), '' => __('All Records')]" :selected="$filters['archived']" col="col-span-12 md:col-span-4 lg:col-span-2" mb="mb-0" />
            </div>

            <div class="mt-4 flex items-center justify-end gap-3">
                <button type="button" id="document_filter_reset" class="inline-flex items-center rounded-full border border-[#E2E8F0] px-5 py-2.5 text-sm font-medium text-[#64748B] hover:bg-[#F8FAFC]">
                    {{ __('Reset') }}
                </button>
                <span class="inline-flex items-center rounded-full bg-[#FFF7E8] px-5 py-2.5 text-sm font-semibold text-[#B45309]">
                    {{ __('Live DataTable filters') }}
                </span>
            </div>
        </section>

        <div class="rounded-[24px] border border-[#EAF0F6] bg-[#F8FAFC] px-5 py-4 text-sm text-[#64748B]">
            {{ __('Use the search box, date fields, and filters to refresh the repository instantly without a full page reload.') }}
        </div>

        <div id="repository-results" class="dashboard-table-shell overflow-hidden rounded-[28px] border border-[#E2E6EA] bg-white">
            <div class="border-b border-[#E2E6EA] px-6 py-5 flex items-start justify-between gap-4 flex-wrap">
                <div>
                    <h2 class="text-lg font-bold text-[#0F1B2D]">{{ __('Repository Results') }}</h2>
                    <p class="mt-1 text-sm text-[#8D9BAD]">{{ __('Search by site, folder, category, title, filename, uploader, or upload date.') }}</p>
                </div>
                <div class="text-sm text-[#64748B]">
                    {{ __('Initial summary: :count documents', ['count' => $documentCount]) }}
                </div>
            </div>

            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[980px]', 'id' => 'DocumentTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        window.documentFilters = @json($filters);

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['DocumentTable'];

            if (!table) {
                return;
            }

            const applyAndReload = function (key, value) {
                window.documentFilters[key] = value;
                table.ajax.reload();
            };

            const searchInput = document.getElementById('document_search');
            const dateFromInput = document.getElementById('document_date_from');
            const dateToInput = document.getElementById('document_date_to');
            const resetButton = document.getElementById('document_filter_reset');

            searchInput?.addEventListener('input', function () {
                applyAndReload('search', this.value);
            });

            dateFromInput?.addEventListener('change', function () {
                applyAndReload('date_from', this.value);
            });

            dateToInput?.addEventListener('change', function () {
                applyAndReload('date_to', this.value);
            });

            $('#document_site').on('change', function () {
                applyAndReload('site', $(this).val());
            });

            $('#document_folder').on('change', function () {
                applyAndReload('folder', $(this).val());
            });

            $('#document_category').on('change', function () {
                applyAndReload('category', $(this).val());
            });

            $('#document_creator').on('change', function () {
                applyAndReload('creator', $(this).val());
            });

            $('#document_archived').on('change', function () {
                applyAndReload('archived', $(this).val());
            });

            resetButton?.addEventListener('click', function () {
                window.documentFilters = {
                    search: '',
                    site: '',
                    folder: '',
                    category: '',
                    creator: '',
                    date_from: '',
                    date_to: '',
                    archived: 'no',
                };

                if (searchInput) {
                    searchInput.value = '';
                }

                if (dateFromInput) {
                    dateFromInput.value = '';
                }

                if (dateToInput) {
                    dateToInput.value = '';
                }

                $('#document_site').val('').trigger('change');
                $('#document_folder').val('').trigger('change');
                $('#document_category').val('').trigger('change');
                $('#document_creator').val('').trigger('change');
                $('#document_archived').val('no').trigger('change');

                table.ajax.reload();
            });
        });
    </script>
    {{ $dataTable->scripts() }}
@endpush
