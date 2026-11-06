@extends('admin.layouts.master')

@section('title', __('Projects'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Projects') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Projects') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Manage project master data, schedules, budgets, and archive state.') }}</p>
            </div>
            @can('admin.projects.store')
                <x-button.create text="{{ __('Add Project') }}" :url="route('admin.projects.create')" />
            @endcan
        </div>

        <div class="table-filter-bar justify-between-wrap">
            <div class="table-search-box">
                <input id="projectSearchInput" type="text" placeholder="{{ __('Search code or name…') }}" class="custom-input">
                <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-3.5 h-3.5 opacity-60">
                </div>
            </div>
            <div class="table-filter-group table-filter-grid-mobile">
                <div class="table-filter-item">
                    <x-form.select2 name="project_status_filter" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected=""
                        inputId="project_status_filter" placeholder="{{ __('Status') }}" col="" mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.select2 name="project_archived_filter" :options="['' => __('All Records'), 'no' => __('Active Only'), 'yes' => __('Archived Only')]" selected=""
                        inputId="project_archived_filter" placeholder="{{ __('Archive') }}" col="" mb="mb-0" />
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
        window.projectSearch = '';
        window.projectStatus = '';
        window.projectArchived = '';

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['DataTable'];

            document.getElementById('projectSearchInput').addEventListener('input', function () {
                window.projectSearch = this.value;
                table.ajax.reload();
            });

            $('#project_status_filter').on('change', function () {
                window.projectStatus = $(this).val();
                table.ajax.reload();
            });

            $('#project_archived_filter').on('change', function () {
                window.projectArchived = $(this).val();
                table.ajax.reload();
            });
        });
    </script>
@endpush
