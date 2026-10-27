@extends('admin.layouts.master')

@section('title', __('Edit Payment Certificate'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Edit Payment Certificate') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Payment Certificate') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ $certificate->certificate_number }}</p>
        </div>

        @can('admin.subcontractors.certificates.update')
            @include('admin.subcontractors.certificates.partials.form', [
                'action' => route('admin.subcontractors.certificates.update', $certificate),
                'method' => 'PUT',
                'submitText' => __('Update Certificate'),
            ])
        @endcan
    </div>
@endsection
