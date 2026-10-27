@extends('admin.layouts.master')

@section('title', __('Create Maintenance Record'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Equipment Maintenance'), 'url' => route('admin.equipment.maintenance.index')]]" current="{{ __('Create Maintenance Record') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Maintenance Record') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Capture the planned service scope, cost baseline, and interval snapshot first. You can submit the draft for approval from the details page.') }}</p>
        </div>

        @include('admin.equipment.maintenance.partials.form', [
            'action' => route('admin.equipment.maintenance.store'),
            'submitLabel' => __('Save Maintenance Draft'),
        ])
    </div>
@endsection
