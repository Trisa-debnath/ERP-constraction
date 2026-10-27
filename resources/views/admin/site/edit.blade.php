@extends('admin.layouts.master')

@section('title', __('Edit Site'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Sites'), 'url' => route('admin.sites.index')]]" current="{{ __('Edit Site') }}" />
@endpush

@section('content')
    @can('admin.sites.update')
        <div class="page__body p-6">
            <div class="mb-6">
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Site') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Update site assignment, access, store, and status details.') }}</p>
            </div>

            @include('admin.site.partials.form', [
                'action' => route('admin.sites.update', $site),
                'method' => 'PUT',
                'submitText' => __('Update Site'),
            ])
        </div>
    @endcan
@endsection
