@extends('admin.layouts.master')

@section('title', __('Edit Maintenance Record'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Equipment Maintenance'), 'url' => route('admin.equipment.maintenance.index')], ['label' => $maintenanceRecord->maintenance_number, 'url' => route('admin.equipment.maintenance.show', $maintenanceRecord)]]" current="{{ __('Edit Maintenance Record') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Maintenance Record') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Adjust the scheduled work scope, vendor details, and cost items while the record is still open. Approval is submitted from the details page.') }}</p>
        </div>

        @include('admin.equipment.maintenance.partials.form', [
            'action' => route('admin.equipment.maintenance.update', $maintenanceRecord),
            'method' => 'PUT',
            'submitLabel' => __('Update Maintenance Record'),
        ])
    </div>
@endsection
