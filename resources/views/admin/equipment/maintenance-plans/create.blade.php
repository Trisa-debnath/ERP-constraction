@extends('admin.layouts.master')

@section('title', __('Create Maintenance Plan'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Maintenance Plans'), 'url' => route('admin.equipment.maintenance-plans.index')]]" current="{{ __('Create Maintenance Plan') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Maintenance Plan') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Set the trigger logic, due intervals, and reminder lead time for any accessible equipment.') }}</p>
        </div>

        @include('admin.equipment.maintenance-plans.partials.form', [
            'action' => route('admin.equipment.maintenance-plans.store'),
            'submitLabel' => __('Save Maintenance Plan'),
        ])
    </div>
@endsection
