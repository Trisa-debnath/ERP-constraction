@extends('admin.layouts.master')

@section('title', __('Role Management'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('System'), 'url' => route('admin.dashboard.index')]]" current="{{ __('Roles & Permissions') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Roles & Permissions') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Manage access roles and permission assignments') }}</p>
            </div>

            @can('admin.roles.store')
                <x-button.create text="{{ __('Add Role') }}" :url="route('admin.roles.create')" />
            @endcan
        </div>

        <div class="mb-6 w-full">
            <div class="relative flex items-center">
                <input id="roleSearchInput" type="text" placeholder="{{ __('Search roles…') }}"
                    class="custom-input w-full sm:w-auto sm:min-w-[255px] !m-0">
                <div class="absolute left-4 top-1/2 -translate-y-1/2 flex items-center justify-center">
                    <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[900px]', 'id' => 'DataTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['DataTable'];
            const searchInput = document.getElementById('roleSearchInput');

            if (table && searchInput) {
                searchInput.addEventListener('input', function () {
                    table.search(this.value).draw();
                });
            }
        });
    </script>
@endpush
