@extends('admin.layouts.master')

@php
    $archivedFilter = request('archived', 'no');
    $showingArchived = $archivedFilter === 'yes';
@endphp

@section('title', $showingArchived ? __('Archived Sites') : __('Sites'))

@push('breadcrumb')
    <x-breadcrumb current="{{ $showingArchived ? __('Archived Sites') : __('Sites') }}" />
@endpush

@section('content')
    <div class="page__body p-4 sm:p-6 space-y-4">
        <div class="header flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="text-xl sm:text-[22px] font-bold text-slate-900">{{ $showingArchived ? __('Archived Sites') : __('Sites') }}</h1>
                <p class="text-slate-500 text-xs sm:text-sm mt-0.5">
                    {{ $showingArchived
                        ? __('Review archived sites and restore them when they are ready to return to operations.')
                        : __('Manage active sites, user access, and store readiness across projects.') }}
                </p>
            </div>
            @can('admin.sites.store')
                @unless ($showingArchived)
                    <x-button.create text="{{ __('Add Site') }}" :url="route('admin.sites.create')" />
                @endunless
            @endcan
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('admin.sites.index') }}"
                class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-1.5 text-xs font-semibold transition-all {{ ! $showingArchived ? 'border-blue-600 bg-blue-50 text-blue-700 shadow-xs' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:text-slate-900' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ ! $showingArchived ? 'bg-blue-600' : 'bg-slate-300' }}"></span>
                {{ __('Live Sites') }}
            </a>
            <a href="{{ route('admin.sites.index', ['archived' => 'yes']) }}"
                class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-1.5 text-xs font-semibold transition-all {{ $showingArchived ? 'border-amber-600 bg-amber-50 text-amber-800 shadow-xs' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:text-slate-900' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $showingArchived ? 'bg-amber-600' : 'bg-slate-300' }}"></span>
                {{ __('Archived Sites') }}
            </a>
        </div>

        <div class="table-filter-bar">
            <div class="table-search-box">
                <input id="siteSearchInput" type="text" placeholder="{{ __('Search code, name, address…') }}" class="custom-input">
                <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-3.5 h-3.5 opacity-60">
                </div>
            </div>
            <div class="table-filter-group table-filter-grid-mobile">
                <div class="table-filter-item">
                    <x-form.select2 name="site_project_filter" :options="collect(['' => __('All Projects')])->merge($projects->pluck('project_name', 'id'))->toArray()" selected=""
                        inputId="site_project_filter" placeholder="{{ __('Project') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.select2 name="site_status_filter" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected=""
                        inputId="site_status_filter" placeholder="{{ __('Status') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.select2 name="site_active_filter" :options="['' => __('All Active States'), '1' => __('Active'), '0' => __('Inactive')]" selected=""
                        inputId="site_active_filter" placeholder="{{ __('Active') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.select2 name="site_archived_filter" :options="['no' => __('Live Only'), 'yes' => __('Archived Only')]" :selected="$archivedFilter"
                        inputId="site_archived_filter" placeholder="{{ __('Archive') }}" col="" mb="mb-0" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[960px]', 'id' => 'DataTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.siteSearch = '';
        window.siteProject = '';
        window.siteStatus = '';
        window.siteActive = '';
        window.siteArchived = @json($archivedFilter);

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['DataTable'];

            document.getElementById('siteSearchInput').addEventListener('input', function () {
                window.siteSearch = this.value;
                table.ajax.reload();
            });

            $('#site_project_filter').on('change', function () {
                window.siteProject = $(this).val();
                table.ajax.reload();
            });

            $('#site_status_filter').on('change', function () {
                window.siteStatus = $(this).val();
                table.ajax.reload();
            });

            $('#site_active_filter').on('change', function () {
                window.siteActive = $(this).val();
                table.ajax.reload();
            });

            $('#site_archived_filter').on('change', function () {
                window.siteArchived = $(this).val();
                table.ajax.reload();
            });
        });
    </script>
@endpush
