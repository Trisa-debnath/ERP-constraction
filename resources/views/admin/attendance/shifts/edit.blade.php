@extends('admin.layouts.master')

@section('title', __('Edit Attendance Shift'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Edit Attendance Shift') }}" />
@endpush

@section('content')
    @can('admin.attendance.shifts.update')
        <div class="page__body p-6">
            @include('admin.attendance.shifts.partials.form', [
                'action' => route('admin.attendance.shifts.update', $shift),
                'method' => 'PUT',
                'submitText' => __('Update Shift'),
            ])
        </div>
    @endcan
@endsection
