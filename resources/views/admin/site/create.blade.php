@extends('admin.layouts.master')

@section('title', __('Create Site'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Sites'), 'url' => route('admin.sites.index')]]" current="{{ __('Create Site') }}" />
@endpush

@section('content')
    @can('admin.sites.store')
        <div class="page__body p-6">
            <div class="mb-6">
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Site') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Add a project site with access users and stores.') }}</p>
            </div>

            @include('admin.site.partials.form', [
                'action' => route('admin.sites.store'),
                'submitText' => __('Create Site'),
            ])
        </div>
    @endcan
@endsection
