@extends('admin.layouts.master')

@section('title', __('Site Manager Assignments'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Sites'), 'url' => route('admin.sites.index')]]" current="{{ __('Manager Assignments') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Site Manager Assignments') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Track which managers are or were assigned to each site.') }}</p>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                @can('admin.sites.assignments.store')
                    <button type="button" onclick="toggleModal('create-assignment-modal')"
                        class="inline-flex items-center gap-2 rounded-full border border-[#FF6A00] bg-[#FFFBEB] px-5 py-2.5 text-sm font-medium text-[#B45309] transition hover:bg-[#FF6A00] hover:text-white">
                        <i class="fa-solid fa-plus"></i>
                        {{ __('Create Assignment') }}
                    </button>
                @endcan
                <a href="{{ route('admin.sites.index') }}"
                    class="inline-flex items-center rounded-full border border-[#E2E8F0] bg-white px-4 py-2 text-sm font-medium text-[#475569] transition hover:border-[#CBD5E1]">
                    {{ __('Sites') }}
                </a>
                <a href="{{ route('admin.sites.overview') }}"
                    class="inline-flex items-center rounded-full border border-[#E2E8F0] bg-white px-4 py-2 text-sm font-medium text-[#475569] transition hover:border-[#CBD5E1]">
                    {{ __('Site Overview') }}
                </a>
            </div>
        </div>

        <div class="rounded-2xl border border-[#E2E6EA] bg-white p-6">
            <div class="grid grid-cols-12 gap-4">
                <div class="col-span-12 lg:col-span-4">
                    <label class="mb-2 block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">
                        {{ __('Search') }}
                    </label>
                    <input type="text" id="site_assignment_search" value="{{ $filters['search'] }}"
                        placeholder="{{ __('Site name, code, or manager name') }}"
                        class="custom-input !m-0 w-full">
                </div>
                <x-form.select2 name="site_assignment_project" label="{{ __('Project') }}" :options="collect(['' => __('All Projects')])->merge($projects->pluck('project_name', 'id'))->toArray()"
                    :selected="$filters['project']" inputId="site_assignment_project" col="col-span-12 md:col-span-6 lg:col-span-3" mb="mb-0"
                    placeholder="{{ __('Select project') }}" />
                <x-form.select2 name="site_assignment_manager" label="{{ __('Manager') }}" :options="collect(['' => __('All Managers')])->merge($managers->pluck('name', 'id'))->toArray()"
                    :selected="$filters['manager']" inputId="site_assignment_manager" col="col-span-12 md:col-span-6 lg:col-span-3" mb="mb-0"
                    placeholder="{{ __('Select manager') }}" />
                <x-form.select2 name="site_assignment_status" label="{{ __('Status') }}" :options="['' => __('All Statuses'), 'active' => __('Active'), 'ended' => __('Ended')]"
                    :selected="$filters['status']" inputId="site_assignment_status" col="col-span-12 md:col-span-6 lg:col-span-2" mb="mb-0"
                    placeholder="{{ __('Select status') }}" />
            </div>

            <div class="mt-4 flex items-center justify-end gap-3">
                <button type="button" id="site_assignment_reset"
                    class="inline-flex items-center rounded-full border border-[#E2E8F0] px-5 py-2.5 text-sm font-medium text-[#64748B] transition hover:bg-[#F8FAFC]">
                    {{ __('Reset') }}
                </button>
                <button type="button" id="site_assignment_apply"
                    class="inline-flex items-center rounded-full border border-[#FF6A00] bg-[#FFFBEB] px-5 py-2.5 text-sm font-medium text-[#B45309] transition hover:bg-[#FF6A00] hover:text-white">
                    {{ __('Apply Filters') }}
                </button>
            </div>
        </div>

        <div class="dashboard-table-shell site-assignment-table-shell rounded-2xl border border-[#E2E6EA] bg-white overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1100px]', 'id' => 'SiteAssignmentsTable']) }}
            </div>
        </div>
    </div>

    <div id="create-assignment-modal" class="modal_container" style="display: none;">
        <div class="modal_backdrop" onclick="toggleModal('create-assignment-modal')"></div>
        <div class="modal_content" style="width: 520px; max-width: 100%;">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-[#0F172A]">{{ __('Create Manager Assignment') }}</h3>
                <button type="button" onclick="toggleModal('create-assignment-modal')" class="text-[#94A3B8] hover:text-[#0F172A]">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            @can('admin.sites.assignments.store')
                <form method="POST" action="{{ route('admin.sites.assignments.store') }}">
                    @csrf
                    <div class="space-y-4">
                        <x-form.select2 name="site_id" label="{{ __('Site') }}" :options="$sites->pluck('site_name', 'id')->toArray()"
                            :selected="null" col="col-span-12" placeholder="{{ __('Select site') }}" req="true" />
                        <x-form.select2 name="manager_user_id" label="{{ __('Manager') }}" :options="$managers->pluck('name', 'id')->toArray()"
                            :selected="null" col="col-span-12" placeholder="{{ __('Select manager') }}" req="true" />
                        <x-form.date-picker name="assigned_from" label="{{ __('Assigned From') }}"
                            :value="now()->format('Y-m-d')" col="col-span-12" req="true" />
                        <x-form.date-picker name="assigned_to" label="{{ __('Assigned To (optional)') }}"
                            :value="null" col="col-span-12" />
                        <x-form.textarea name="remarks" label="{{ __('Remarks') }}" rows="3" col="col-span-12" />
                    </div>
                    <div class="mt-6 flex items-center justify-end gap-3">
                        <button type="button" onclick="toggleModal('create-assignment-modal')"
                            class="rounded-full border border-[#E2E8F0] px-5 py-2.5 text-sm font-medium text-[#64748B]">
                            {{ __('Cancel') }}
                        </button>
                        <button type="submit"
                            class="rounded-full border border-[#FF6A00] bg-[#FFFBEB] px-5 py-2.5 text-sm font-medium text-[#B45309] transition hover:bg-[#FF6A00] hover:text-white">
                            {{ __('Create Assignment') }}
                        </button>
                    </div>
                </form>
            @endcan
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.siteAssignmentFilters = {
            search: @json($filters['search']),
            project: @json($filters['project']),
            manager: @json($filters['manager']),
            status: @json($filters['status']),
        };

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['SiteAssignmentsTable'];
            const searchInput = document.getElementById('site_assignment_search');
            const applyButton = document.getElementById('site_assignment_apply');
            const resetButton = document.getElementById('site_assignment_reset');

            if (!table) {
                return;
            }

            applyButton?.addEventListener('click', function () {
                window.siteAssignmentFilters.search = searchInput?.value || '';
                window.siteAssignmentFilters.project = $('#site_assignment_project').val() || '';
                window.siteAssignmentFilters.manager = $('#site_assignment_manager').val() || '';
                window.siteAssignmentFilters.status = $('#site_assignment_status').val() || '';
                table.ajax.reload();
            });

            searchInput?.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    applyButton?.click();
                }
            });

            resetButton?.addEventListener('click', function () {
                window.siteAssignmentFilters = {
                    search: '',
                    project: '',
                    manager: '',
                    status: '',
                };

                if (searchInput) {
                    searchInput.value = '';
                }

                $('#site_assignment_project').val('').trigger('change');
                $('#site_assignment_manager').val('').trigger('change');
                $('#site_assignment_status').val('').trigger('change');
                table.ajax.reload();
            });
        });
    </script>
@endpush

@push('styles')
    <style>
        .site-assignment-table-shell .dataTables_wrapper .dataTables_filter,
        .site-assignment-table-shell .dataTables_wrapper .dataTables_length {
            display: none;
        }

        .site-assignment-table-shell table.dataTable thead th {
            background: #F8FAFC;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            border-bottom: 1px solid #E2E8F0;
        }

        .site-assignment-table-shell table.dataTable tbody td {
            padding-top: 16px;
            padding-bottom: 16px;
            vertical-align: top;
        }

        .site-assignment-table-shell .dt-bottom-row {
            background: #fff;
            border-top: 1px solid #E2E6EA;
        }

        .site-assignment-table-shell table.dataTable tbody tr:hover {
            background: #FCFCFD;
        }

        .site-assignment-table-shell table.dataTable tbody tr td.dataTables_empty {
            padding: 40px 16px;
            text-align: center;
            color: #64748B;
        }
    </style>
@endpush
