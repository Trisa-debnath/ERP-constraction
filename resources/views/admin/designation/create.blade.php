@extends('admin.layouts.master')

@section('title', __('Create Designation'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Designations'), 'url' => route('admin.designations.index')]]" current="{{ __('Create Designation') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="mb-6">
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Designation') }}</h1>
            <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Define a role title that can be used on employees and site assignment history.') }}</p>
        </div>

        @include('admin.designation.partials.form', [
            'action' => route('admin.designations.store'),
            'submitText' => __('Create Designation'),
        ])
    </div>
@endsection
