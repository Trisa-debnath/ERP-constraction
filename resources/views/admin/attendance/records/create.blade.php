@extends('admin.layouts.master')

@section('title', __('Create Attendance Record'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Create Attendance Record') }}" />
@endpush

@section('content')
    @can('admin.attendance.records.store')
        <div class="page__body p-6">
            @include('admin.attendance.records.partials.form', [
                'action' => route('admin.attendance.records.store'),
                'method' => 'POST',
                'submitText' => __('Save Attendance'),
                'isEdit' => false,
            ])
        </div>
    @endcan
@endsection
