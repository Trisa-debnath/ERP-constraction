@extends('admin.layouts.master')

@section('title', __('Admin Employees'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Admin Employees') }}" />
@endpush

@section('content')
    <div class="page__body p-4 lg:p-6">

        {{-- Header --}}
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Admin Employees') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">
                    {{ $total }} {{ __('total') }} · {{ $active }} {{ __('active') }}
                </p>
            </div>
            <div class="flex gap-4 ml-auto flex-wrap">
                @can('admin.admin-employee.store')
                    <x-button.create text="{{ __('Add Employee') }}" :url="route('admin.admin-employee.create')" />
                @endcan
            </div>
        </div>

        {{-- Stat cards --}}
        <div class="grid grid-cols-12 gap-4 mb-6">
            <div class="col-span-12 md:col-span-6 lg:col-span-3">
                <div class="card border bg-white border-[#E2E6EA] p-4 rounded-[16px]">
                    <div class="mb-2 flex items-start justify-between">
                        <h5 class="text-[#8D9BAD] text-[14px] font-medium">{{ __('Total Employees') }}</h5>
                        <div class="w-[40px] h-[40px] sm:w-[55px] sm:h-[55px] rounded-[8px] flex items-center justify-center bg-[#FFFBEB]">
                            <i class="fa-solid fa-users-gear text-yellow-500 text-xl"></i>
                        </div>
                    </div>
                    <h3 class="text-xl lg:text-2xl font-bold text-[#0D1828]">{{ $total }}</h3>
                </div>
            </div>

            <div class="col-span-12 md:col-span-6 lg:col-span-3">
                <div class="card border bg-white border-[#E2E6EA] p-4 rounded-[16px]">
                    <div class="mb-2 flex items-start justify-between">
                        <h5 class="text-[#8D9BAD] text-[14px] font-medium">{{ __('Active') }}</h5>
                        <div class="w-[40px] h-[40px] sm:w-[55px] sm:h-[55px] rounded-[8px] flex items-center justify-center bg-[#ECFDF5]">
                            <i class="fa-solid fa-user-check text-green-500 text-xl"></i>
                        </div>
                    </div>
                    <h3 class="text-xl lg:text-2xl font-bold text-[#0D1828]">{{ $active }}</h3>
                </div>
            </div>

            <div class="col-span-12 md:col-span-6 lg:col-span-3">
                <div class="card border bg-white border-[#E2E6EA] p-4 rounded-[16px]">
                    <div class="mb-2 flex items-start justify-between">
                        <h5 class="text-[#8D9BAD] text-[14px] font-medium">{{ __('Inactive') }}</h5>
                        <div class="w-[40px] h-[40px] sm:w-[55px] sm:h-[55px] rounded-[8px] flex items-center justify-center bg-[#F8F7FF]">
                            <i class="fa-solid fa-user-slash text-purple-500 text-xl"></i>
                        </div>
                    </div>
                    <h3 class="text-xl lg:text-2xl font-bold text-[#0D1828]">{{ $total - $active }}</h3>
                </div>
            </div>

            <div class="col-span-12 md:col-span-6 lg:col-span-3">
                <div class="card border bg-white border-[#E2E6EA] p-4 rounded-[16px]">
                    <div class="mb-2 flex items-start justify-between">
                        <h5 class="text-[#8D9BAD] text-[14px] font-medium">{{ __('Roles Available') }}</h5>
                        <div class="w-[40px] h-[40px] sm:w-[55px] sm:h-[55px] rounded-[8px] flex items-center justify-center bg-[#EFF6FF]">
                            <i class="fa-solid fa-shield-halved text-blue-500 text-xl"></i>
                        </div>
                    </div>
                    <h3 class="text-xl lg:text-2xl font-bold text-[#0D1828]">{{ $roles->count() }}</h3>
                </div>
            </div>
        </div>

        {{-- Filters --}}
        <div class="mb-6 w-full">
            <div class="flex flex-col sm:flex-row w-full sm:items-center sm:justify-between gap-4">
                <div class="relative flex items-center">
                    <input id="empSearchInput" type="text" placeholder="{{ __('Search by name or email…') }}"
                           class="custom-input w-full sm:w-auto sm:min-w-[255px] !m-0">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 flex items-center justify-center">
                        <img src="{{ asset('admin/assets/img/icons/search.svg') }}" alt="" class="w-4 h-4">
                    </div>
                </div>

                <div class="flex items-center gap-3 flex-wrap">
                    <div class="w-full sm:w-[180px]">
                        <x-form.select2 name="role_filter" :selected="''" :options="collect(['' => __('All Roles')])->merge($roles->pluck('name', 'name')->mapWithKeys(fn($n) => [$n => ucfirst($n)]))->toArray()"
                            placeholder="{{ __('Filter by Role') }}" inputId="emp_role_select2" />
                    </div>
                    <div class="w-full sm:w-[180px]">
                        <x-form.select2 name="status_filter" :selected="''" :options="['' => __('All Status'), '1' => __('Active'), '0' => __('Inactive')]"
                            placeholder="{{ __('Filter by Status') }}" inputId="emp_status_select2" />
                    </div>
                </div>
            </div>
        </div>

        {{-- DataTable --}}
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
        window.empSearch = '';
        window.empRole   = '';
        window.empStatus = '';

        function confirmDeleteEmployee(btn) {
            const form = btn.closest('.emp-delete-form');
            const name = form.dataset.name || 'this employee';

            Swal.fire({
                title: '{{ __("Delete Employee?") }}',
                html: `Are you sure you want to delete <b>${name}</b>? This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#6B7280',
                confirmButtonText: '{{ __("Yes, delete") }}',
                cancelButtonText: '{{ __("Cancel") }}',
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['DataTable'];

            document.getElementById('empSearchInput').addEventListener('input', function () {
                window.empSearch = this.value;
                table.ajax.reload();
            });

            $('#emp_role_select2').on('change', function () {
                window.empRole = $(this).val();
                table.ajax.reload();
            });

            $('#emp_status_select2').on('change', function () {
                window.empStatus = $(this).val();
                table.ajax.reload();
            });
        });
    </script>
@endpush
