@extends('admin.layouts.master')

@section('title', __('Create Unit'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Create Unit') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Unit') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Define an inventory quantity unit with the right precision.') }}</p>
        </div>

        @can('admin.inventory.units.store')
            @include('admin.inventory.units.partials.form', [
                'action' => route('admin.inventory.units.store'),
                'submitText' => __('Save Unit'),
            ])
        @endcan
    </div>
@endsection
