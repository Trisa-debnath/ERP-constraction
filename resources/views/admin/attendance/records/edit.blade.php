@extends('admin.layouts.master')

@section('title', __('Edit Attendance Record'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Edit Attendance Record') }}" />
@endpush

@section('content')
    @can('admin.attendance.records.update')
        <div class="page__body p-6">
            @include('admin.attendance.records.partials.form', [
                'action' => route('admin.attendance.records.update', $record),
                'method' => 'PUT',
                'submitText' => __('Save Correction'),
                'isEdit' => true,
            ])
        </div>
    @endcan
@endsection
