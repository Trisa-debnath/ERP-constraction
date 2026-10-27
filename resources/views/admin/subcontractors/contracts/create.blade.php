@extends('admin.layouts.master')

@section('title', __('Create Contract'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Create Contract') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Contract') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Issue a work order to a subcontractor for a site.') }}</p>
        </div>

        @can('admin.subcontractors.contracts.store')
            @include('admin.subcontractors.contracts.partials.form', [
                'action' => route('admin.subcontractors.contracts.store'),
                'submitText' => __('Save Contract'),
            ])
        @endcan
    </div>
@endsection
