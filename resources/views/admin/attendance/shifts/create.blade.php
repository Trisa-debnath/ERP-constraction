@extends('admin.layouts.master')

@section('title', __('Create Attendance Shift'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Create Attendance Shift') }}" />
@endpush

@section('content')
    @can('admin.attendance.shifts.store')
        <div class="page__body p-6">
            @include('admin.attendance.shifts.partials.form', [
                'action' => route('admin.attendance.shifts.store'),
                'method' => 'POST',
                'submitText' => __('Save Shift'),
            ])
        </div>
    @endcan
@endsection
