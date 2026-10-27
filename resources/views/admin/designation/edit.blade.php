@extends('admin.layouts.master')

@section('title', __('Edit Designation'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Designations'), 'url' => route('admin.designations.index')]]" current="{{ __('Edit Designation') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="mb-6">
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Designation') }}</h1>
            <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Update designation details and archive old titles without losing history.') }}</p>
        </div>

        @include('admin.designation.partials.form', [
            'action' => route('admin.designations.update', $designation),
            'method' => 'PUT',
            'submitText' => __('Update Designation'),
        ])
    </div>
@endsection
