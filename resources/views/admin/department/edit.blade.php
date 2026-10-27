@extends('admin.layouts.master')

@section('title', __('Edit Department'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Departments'), 'url' => route('admin.departments.index')]]" current="{{ __('Edit Department') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="mb-6">
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Department') }}</h1>
            <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Update department details or archive old master data safely.') }}</p>
        </div>

        @include('admin.department.partials.form', [
            'action' => route('admin.departments.update', $department),
            'method' => 'PUT',
            'submitText' => __('Update Department'),
        ])
    </div>
@endsection
