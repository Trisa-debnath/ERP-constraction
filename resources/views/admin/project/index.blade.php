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

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="relative flex items-center">
                <input id="projectSearchInput" type="text" placeholder="{{ __('Search by code or name…') }}" class="custom-input w-full sm:w-auto sm:min-w-[255px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="project_status_filter" :options="collect(['' => __('All Statuses')])->merge($statuses)->toArray()" selected=""
                        inputId="project_status_filter" placeholder="{{ __('Filter by status') }}" />
                </div>
                <div class="w-full sm:w-[180px]">
                    <x-form.select2 name="project_archived_filter" :options="['' => __('All Records'), 'no' => __('Active Only'), 'yes' => __('Archived Only')]" selected=""
                        inputId="project_archived_filter" placeholder="{{ __('Archive filter') }}" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1100px]', 'id' => 'DataTable']) }}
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
