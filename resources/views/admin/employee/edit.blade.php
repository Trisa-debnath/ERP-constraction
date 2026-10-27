@extends('admin.layouts.master')

@section('title', __('Edit Employee'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Employees'), 'url' => route('admin.employees.index')]]" current="{{ __('Edit Employee') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="mb-6">
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Employee') }}</h1>
            <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Update the employee profile and archive state. Site assignment history is managed from the dedicated HR assignment page.') }}</p>
        </div>

        @include('admin.employee.partials.form', [
            'action' => route('admin.employees.update', $employee),
            'method' => 'PUT',
            'submitText' => __('Update Employee'),
        ])
    </div>
@endsection
