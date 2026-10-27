@extends('admin.layouts.master')

@section('title', __('Create Subcontractor'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Create Subcontractor') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Subcontractor') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Register a subcontractor for contracts and payment certificates.') }}</p>
        </div>

        @can('admin.subcontractors.subcontractors.store')
            @include('admin.subcontractors.subcontractors.partials.form', [
                'action' => route('admin.subcontractors.subcontractors.store'),
                'submitText' => __('Save Subcontractor'),
            ])
        @endcan
    </div>
@endsection
