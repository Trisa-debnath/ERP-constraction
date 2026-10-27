@extends('admin.layouts.master')

@section('title', __('Create Department'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Departments'), 'url' => route('admin.departments.index')]]" current="{{ __('Create Department') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="mb-6">
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Department') }}</h1>
            <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Add a department for employee master data and reporting.') }}</p>
        </div>

        @include('admin.department.partials.form', [
            'action' => route('admin.departments.store'),
            'submitText' => __('Create Department'),
        ])
    </div>
@endsection
