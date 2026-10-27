@extends('admin.layouts.master')

@section('title', __('Activity Logs'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Security'), 'url' => route('admin.dashboard.index')]]" current="{{ __('Activity Logs') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="mb-6">
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Activity Logs') }}</h1>
            <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Review recent security-relevant and administration actions.') }}</p>
        </div>

        <div class="dashboard-table-shell dashbord-table bg-white rounded-2xl border border-[#E2E6EA] overflow-hidden">
            <div class="overflow-x-auto">
                {{ $dataTable->table(['class' => 'w-full min-w-[1100px]', 'id' => 'ActivityLogTable']) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts() }}
@endpush
