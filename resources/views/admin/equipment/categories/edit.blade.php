@extends('admin.layouts.master')

@section('title', __('Edit Equipment Category'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Equipment Categories'), 'url' => route('admin.equipment.categories.index')]]" current="{{ __('Edit Category') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Equipment Category') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Update category naming, descriptions, and archive-facing record status.') }}</p>
        </div>

        @include('admin.equipment.categories.partials.form', [
            'action' => route('admin.equipment.categories.update', $category),
            'method' => 'PUT',
            'submitText' => __('Update Category'),
        ])
    </div>
@endsection
