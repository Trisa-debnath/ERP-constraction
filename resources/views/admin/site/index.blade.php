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
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ $showingArchived ? __('Archived Sites') : __('Sites') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">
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

        <div class="mb-5 flex items-center gap-3 flex-wrap">
            <a href="{{ route('admin.sites.index') }}"
                class="inline-flex items-center rounded-full border px-4 py-2 text-sm font-medium transition-all {{ ! $showingArchived ? 'border-[#FF6A00] bg-[#FFFBEB] text-[#B45309]' : 'border-[#E2E8F0] bg-white text-[#64748B] hover:border-[#CBD5E1]' }}">
                {{ __('Live Sites') }}
            </a>
            <a href="{{ route('admin.sites.index', ['archived' => 'yes']) }}"
                class="inline-flex items-center rounded-full border px-4 py-2 text-sm font-medium transition-all {{ $showingArchived ? 'border-[#C4B5FD] bg-[#F5F3FF] text-[#6D28D9]' : 'border-[#E2E8F0] bg-white text-[#64748B] hover:border-[#CBD5E1]' }}">
                {{ __('Archived Sites') }}
            </a>
        </div>

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative flex items-center">
                <input id="siteSearchInput" type="text" placeholder="{{ __('Search by code, name, or address…') }}" class="custom-input w-full sm:w-auto sm:min-w-[255px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="site_project_filter" :options="collect(['' => __('All Projects')])->merge($projects->pluck('project_name', 'id'))->toArray()" selected=""
                        inputId="site_project_filter" placeholder="{{ __('Project') }}" />
                </div>
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="site_status_filter" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected=""
                        inputId="site_status_filter" placeholder="{{ __('Status') }}" />
                </div>
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="site_active_filter" :options="['' => __('All Active States'), '1' => __('Active'), '0' => __('Inactive')]" selected=""
                        inputId="site_active_filter" placeholder="{{ __('Active') }}" />
                </div>
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="site_archived_filter" :options="['no' => __('Live Only'), 'yes' => __('Archived Only')]" :selected="$archivedFilter"
                        inputId="site_archived_filter" placeholder="{{ __('Archive') }}" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA]">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1200px]', 'id' => 'DataTable']) }}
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
