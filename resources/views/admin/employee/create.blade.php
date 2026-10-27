@extends('admin.layouts.master')

@section('title', __('Create Employee'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Employees'), 'url' => route('admin.employees.index')]]" current="{{ __('Create Employee') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="mb-6">
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Employee') }}</h1>
            <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Create an employee profile and optionally link a system user. Site assignment history is managed separately in HR.') }}</p>
        </div>

        @include('admin.employee.partials.form', [
            'action' => route('admin.employees.store'),
            'submitText' => __('Create Employee'),
        ])
    </div>
@endsection
