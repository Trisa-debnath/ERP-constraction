@extends('admin.layouts.master')

@section('title', __('New Payment Certificate'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('New Payment Certificate') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('New Payment Certificate') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Certify work done and compute the net payable.') }}</p>
        </div>

        @can('admin.subcontractors.certificates.store')
            @include('admin.subcontractors.certificates.partials.form', [
                'action' => route('admin.subcontractors.certificates.store'),
                'submitText' => __('Save Certificate'),
            ])
        @endcan
    </div>
@endsection
