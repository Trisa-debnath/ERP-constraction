@extends('admin.layouts.master')
@section('title', __('System Logs'))
@push('breadcrumb')
    <x-breadcrumb current="System Logs" />
@endpush

@section('content')
<div class="page__body p-4 lg:p-6">

    {{-- Header --}}
    <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('System Logs') }}</h1>
            <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Full trail of every authenticated write action') }}</p>
        </div>
    </div>

    {{-- Stats strip --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        @foreach ([
            ['POST',   'bg-[#D1FAE5]', 'text-[#065F46]', 'fa-plus-circle'],
            ['PUT',    'bg-[#DBEAFE]', 'text-[#1E40AF]', 'fa-pen'],
            ['PATCH',  'bg-[#EDE9FE]', 'text-[#5B21B6]', 'fa-pencil'],
            ['DELETE', 'bg-[#FEE2E2]', 'text-[#991B1B]', 'fa-trash'],
        ] as [$method, $bg, $text, $icon])
        <div class="bg-white rounded-2xl border border-[#E2E6EA] p-4 flex items-center gap-3">
            <div class="w-10 h-10 {{ $bg }} rounded-xl flex items-center justify-center shrink-0">
                <i class="fa-solid {{ $icon }} {{ $text }} text-sm"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold text-[#8D9BAD] uppercase">{{ $method }}</p>
                <h3 class="text-xl font-bold {{ $text }}">
                    {{ \App\Models\SystemLog::where('method', $method)->count() }}
                </h3>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Filters --}}
    <div class="table-filter-bar mb-4">
        <div class="table-search-box">
            <input id="searchInput" type="text" placeholder="{{ __('Search URL, route, IP…') }}"
                class="custom-input !m-0 pl-9">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-[#8D9BAD] text-xs"></i>
        </div>

        {{-- Method filter tabs --}}
        <div class="flex items-center gap-1 flex-wrap">
            @foreach(['', 'POST', 'PUT', 'PATCH', 'DELETE'] as $m)
            <button data-method="{{ $m }}"
                class="method-tab px-3 h-8 rounded-full text-[12px] font-semibold border transition
                       {{ $m === '' ? 'bg-[#FF6A00] text-white border-[#FF6A00]' : 'bg-white text-[#8D9BAD] border-[#E2E6EA] hover:border-[#FF6A00] hover:text-[#FF6A00]' }}">
                {{ $m ?: 'All' }}
            </button>
            @endforeach
        </div>

        {{-- Dropdown filters --}}
        <div class="table-filter-group table-filter-grid-mobile">
            <div class="table-filter-item">
                <select id="userTypeFilter"
                    class="w-full h-8 px-3 rounded-full border border-[#E2E6EA] text-[12px] font-semibold text-[#8D9BAD] bg-white outline-none focus:border-[#FF6A00]">
                    <option value="">{{ __('All User Types') }}</option>
                    <option value="admin">{{ __('Admin') }}</option>
                    <option value="customer">{{ __('Customer') }}</option>
                    <option value="driver">{{ __('Driver') }}</option>
                    <option value="restaurant">{{ __('Restaurant') }}</option>
                </select>
            </div>

            <div class="table-filter-item">
                <select id="statusFilter"
                    class="w-full h-8 px-3 rounded-full border border-[#E2E6EA] text-[12px] font-semibold text-[#8D9BAD] bg-white outline-none focus:border-[#FF6A00]">
                    <option value="">{{ __('All Statuses') }}</option>
                    <option value="200">{{ __('200 OK') }}</option>
                    <option value="201">{{ __('201 Created') }}</option>
                    <option value="302">{{ __('302 Redirect') }}</option>
                    <option value="422">{{ __('422 Validation') }}</option>
                    <option value="500">{{ __('500 Error') }}</option>
                </select>
            </div>
        </div>
    </div>

    {{-- DataTable --}}
    <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
        <div class="overflow-x-auto">
            {{ $dataTable->table(['class' => 'w-full min-w-[1000px]', 'id' => 'DataTable']) }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{ $dataTable->scripts() }}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const table = window.LaravelDataTables['DataTable'];

    // Search
    document.getElementById('searchInput').addEventListener('keyup', function () {
        window.currentSearch = this.value;
        table.ajax.reload();
    });

    // Method tabs
    document.querySelectorAll('.method-tab').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.method-tab').forEach(b => {
                b.classList.remove('bg-[#FF6A00]', 'text-white', 'border-[#FF6A00]');
                b.classList.add('bg-white', 'text-[#8D9BAD]', 'border-[#E2E6EA]');
            });
            this.classList.add('bg-[#FF6A00]', 'text-white', 'border-[#FF6A00]');
            this.classList.remove('bg-white', 'text-[#8D9BAD]', 'border-[#E2E6EA]');
            window.currentMethod = this.dataset.method;
            table.ajax.reload();
        });
    });

    // User type
    document.getElementById('userTypeFilter').addEventListener('change', function () {
        window.currentUserType = this.value;
        table.ajax.reload();
    });

    // Status
    document.getElementById('statusFilter').addEventListener('change', function () {
        window.currentStatus = this.value;
        table.ajax.reload();
    });
});
</script>
@endpush
