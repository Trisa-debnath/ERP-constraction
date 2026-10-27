@extends('admin.layouts.master')

@section('title', __('Notifications'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Dashboard'), 'url' => route('admin.dashboard.index')]]" current="{{ __('Notifications') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Notifications') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">
                    {{ __('Review approvals, alerts, reminders, and system messages in one place.') }}
                </p>
            </div>
            <div class="flex items-center gap-3">
                @can('admin.notification-preferences.index')
                    <a href="{{ route('admin.notification-preferences.index') }}"
                        class="inline-flex items-center rounded-full border border-[#E2E8F0] bg-white px-5 py-2.5 text-sm font-medium text-[#475467] hover:bg-[#F8FAFC]">
                        {{ __('Preferences') }}
                    </a>
                @endcan
                @can('admin.notifications.mark-all-read')
                    <form action="{{ route('admin.notifications.mark-all-read') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            class="inline-flex items-center rounded-full bg-[#0F172A] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1E293B]">
                            {{ __('Mark All Read') }}
                        </button>
                    </form>
                @endcan
            </div>
        </div>

        <div class="table-filter-bar">
            <div class="table-filter-group table-filter-grid-mobile">
                <div class="table-filter-item">
                    <x-form.select2 name="notif_site_filter"
                        :options="collect(['' => __('All Sites')])->merge($sites)->toArray()"
                        selected=""
                        inputId="notif_site_filter"
                        placeholder="{{ __('Site') }}"
                        col=""
                        mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.select2 name="notif_type_filter"
                        :options="collect(['' => __('All Types')])->merge($types)->toArray()"
                        selected=""
                        inputId="notif_type_filter"
                        placeholder="{{ __('Type') }}"
                        col=""
                        mb="mb-0" />
                </div>
                <div class="table-filter-item">
                    <x-form.select2 name="notif_read_filter"
                        :options="collect(['' => __('All Status')])->merge($readOptions)->toArray()"
                        selected=""
                        inputId="notif_read_filter"
                        placeholder="{{ __('Read State') }}"
                        col=""
                        mb="mb-0" />
                </div>
            </div>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[900px]', 'id' => 'NotificationDataTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
    <script>
        window.notifSiteId = '';
        window.notifType = '';
        window.notifRead = '';

        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['NotificationDataTable'];

            $('#notif_site_filter').on('change', function () {
                window.notifSiteId = $(this).val();
                table.ajax.reload();
            });

            $('#notif_type_filter').on('change', function () {
                window.notifType = $(this).val();
                table.ajax.reload();
            });

            $('#notif_read_filter').on('change', function () {
                window.notifRead = $(this).val();
                table.ajax.reload();
            });
        });
    </script>
@endpush
