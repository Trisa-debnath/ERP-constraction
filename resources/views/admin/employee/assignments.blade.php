@extends('admin.layouts.master')

@section('title', __('Employee Site Assignments'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Employees'), 'url' => route('admin.employees.index')], ['label' => __('Employee Profile'), 'url' => route('admin.employees.show', $employee)]]" current="{{ __('Employee Site Assignments') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="mb-6">
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Employee Site Assignments') }}</h1>
            <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Phase 4 HR ownership: manage employee site assignment history separately from Projects & Sites operational access.') }}</p>
        </div>

        @include('admin.employee.partials.assignment-timeline-form', [
            'action' => route('admin.employees.assignments.update', $employee),
            'method' => 'PUT',
            'submitText' => __('Update Assignment Timeline'),
        ])
    </div>
@endsection
