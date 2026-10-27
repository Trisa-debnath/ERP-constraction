@extends('admin.layouts.master')

@section('title', __('Site Overview'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Sites'), 'url' => route('admin.sites.index')]]" current="{{ __('Site Overview') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div class="flex items-start justify-between gap-4 flex-wrap">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Site Overview') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Monitor operational readiness, staffing visibility, and site status from one screen.') }}</p>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <a href="{{ route('admin.sites.index') }}"
                    class="inline-flex items-center rounded-full border border-[#E2E8F0] bg-white px-4 py-2 text-sm font-medium text-[#475569] transition hover:border-[#CBD5E1]">
                    {{ __('Sites') }}
                </a>
                <a href="{{ route('admin.sites.assignments') }}"
                    class="inline-flex items-center rounded-full border border-[#E2E8F0] bg-white px-4 py-2 text-sm font-medium text-[#475569] transition hover:border-[#CBD5E1]">
                    {{ __('Site Assignments') }}
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.sites.overview') }}"
            class="rounded-3xl border border-[#E2E6EA] bg-white p-6">
            <div class="grid grid-cols-12 gap-4">
                <div class="col-span-12 lg:col-span-3">
                    <label class="mb-2 block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">
                        {{ __('Search') }}
                    </label>
                    <input type="text" name="search" value="{{ $filters['search'] }}"
                        placeholder="{{ __('Site code, name, or address') }}"
                        class="custom-input !m-0 w-full">
                </div>
                <x-form.select2 name="project" label="{{ __('Project') }}" :options="collect(['' => __('All Projects')])->merge($projects->pluck('project_name', 'id'))->toArray()"
                    :selected="$filters['project']" inputId="overview_project_filter" col="col-span-12 md:col-span-6 lg:col-span-2" mb="mb-0"
                    placeholder="{{ __('Project') }}" />
                <x-form.select2 name="status" label="{{ __('Status') }}" :options="collect(['' => __('All Statuses')])->merge(\App\Enums\ProjectStatus::options())->toArray()"
                    :selected="$filters['status']" inputId="overview_status_filter" col="col-span-12 md:col-span-6 lg:col-span-2" mb="mb-0"
                    placeholder="{{ __('Status') }}" />
                <x-form.select2 name="active" label="{{ __('Active State') }}" :options="['' => __('All States'), '1' => __('Active'), '0' => __('Inactive')]" :selected="$filters['active']"
                    inputId="overview_active_filter" col="col-span-12 md:col-span-6 lg:col-span-2" mb="mb-0"
                    placeholder="{{ __('Active state') }}" />
                <x-form.select2 name="archived" label="{{ __('Record Set') }}" :options="['no' => __('Live Sites'), 'yes' => __('Archived Sites')]" :selected="$filters['archived']"
                    inputId="overview_archived_filter" col="col-span-12 md:col-span-6 lg:col-span-3" mb="mb-0"
                    placeholder="{{ __('Record set') }}" />
            </div>

            <div class="mt-4 flex items-center justify-end gap-3">
                <a href="{{ route('admin.sites.overview') }}"
                    class="inline-flex items-center rounded-full border border-[#E2E8F0] px-5 py-2.5 text-sm font-medium text-[#64748B] transition hover:bg-[#F8FAFC]">
                    {{ __('Reset') }}
                </a>
                <button type="submit"
                    class="inline-flex items-center rounded-full border border-[#FF6A00] bg-[#FFFBEB] px-5 py-2.5 text-sm font-medium text-[#B45309] transition hover:bg-[#FF6A00] hover:text-white">
                    {{ __('Apply Filters') }}
                </button>
            </div>
        </form>

        <div class="grid grid-cols-12 gap-4">
            <div class="col-span-12 md:col-span-6 xl:col-span-2">
                <div class="rounded-3xl border border-[#E2E6EA] bg-white p-5 h-full">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#94A3B8]">{{ __('Visible Sites') }}</p>
                    <p class="mt-3 text-3xl font-bold text-[#0F172A]">{{ $summary['visible_sites'] }}</p>
                </div>
            </div>
            <div class="col-span-12 md:col-span-6 xl:col-span-2">
                <div class="rounded-3xl border border-[#BBF7D0] bg-[#F0FDF4] p-5 h-full">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#15803D]">{{ __('Active') }}</p>
                    <p class="mt-3 text-3xl font-bold text-[#166534]">{{ $summary['active_sites'] }}</p>
                </div>
            </div>
            <div class="col-span-12 md:col-span-6 xl:col-span-2">
                <div class="rounded-3xl border border-[#FECACA] bg-[#FEF2F2] p-5 h-full">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#B91C1C]">{{ __('Inactive') }}</p>
                    <p class="mt-3 text-3xl font-bold text-[#991B1B]">{{ $summary['inactive_sites'] }}</p>
                </div>
            </div>
            <div class="col-span-12 md:col-span-6 xl:col-span-2">
                <div class="rounded-3xl border border-[#DDD6FE] bg-[#F5F3FF] p-5 h-full">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#6D28D9]">{{ __('Archived') }}</p>
                    <p class="mt-3 text-3xl font-bold text-[#5B21B6]">{{ $summary['archived_sites'] }}</p>
                </div>
            </div>
            <div class="col-span-12 md:col-span-6 xl:col-span-2">
                <div class="rounded-3xl border border-[#E2E6EA] bg-white p-5 h-full">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#94A3B8]">{{ __('Stores') }}</p>
                    <p class="mt-3 text-3xl font-bold text-[#0F172A]">{{ $summary['stores'] }}</p>
                </div>
            </div>
            <div class="col-span-12 md:col-span-6 xl:col-span-2">
                <div class="rounded-3xl border border-[#E2E6EA] bg-white p-5 h-full">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#94A3B8]">{{ __('Access Users') }}</p>
                    <p class="mt-3 text-3xl font-bold text-[#0F172A]">{{ $summary['access_users'] }}</p>
                </div>
            </div>
        </div>

        <div id="siteOverviewCards" class="grid grid-cols-12 gap-5"></div>

        {{ $dataTable->table(['class' => 'hidden w-full', 'id' => 'SiteOverviewTable']) }}

        <div id="siteOverviewEmptyState" class="hidden">
            <div class="col-span-12">
                <div class="rounded-3xl border border-dashed border-[#CBD5E1] bg-white p-10 text-center">
                    <h3 class="text-lg font-semibold text-[#0F172A]">{{ __('No sites found') }}</h3>
                    <p class="mt-2 text-sm text-[#64748B]">{{ __('Adjust your overview filters or create a new site to populate this dashboard.') }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['SiteOverviewTable'];
            const cardsContainer = document.getElementById('siteOverviewCards');
            const emptyState = document.getElementById('siteOverviewEmptyState').innerHTML;

            const renderCards = function () {
                const rows = table.rows({
                    page: 'current'
                }).data().toArray();

                cardsContainer.innerHTML = rows.length
                    ? rows.map(row => row.card_html).join('')
                    : emptyState;
            };

            table.on('draw', renderCards);
            renderCards();
        });
    </script>
@endpush
