@extends('admin.layouts.master')

@section('title', __('Create Equipment Category'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Equipment Categories'), 'url' => route('admin.equipment.categories.index')]]" current="{{ __('Create Category') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Equipment Category') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Add a standardized equipment category from the approved construction SRS set.') }}</p>
        </div>

        @include('admin.equipment.categories.partials.form', [
            'action' => route('admin.equipment.categories.store'),
            'method' => 'POST',
            'submitText' => __('Save Category'),
        ])
    </div>
@endsection
