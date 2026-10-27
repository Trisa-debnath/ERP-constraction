@extends('admin.layouts.master')

@section('title', __('Create Material Category'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Create Material Category') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Material Category') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Set up a reusable group for inventory items.') }}</p>
        </div>

        @can('admin.inventory.categories.store')
            @include('admin.inventory.categories.partials.form', [
                'action' => route('admin.inventory.categories.store'),
                'submitText' => __('Save Category'),
            ])
        @endcan
    </div>
@endsection
