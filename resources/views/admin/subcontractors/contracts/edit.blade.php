@extends('admin.layouts.master')

@section('title', __('Edit Contract'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Edit Contract') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Contract') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ $contract->contract_number }}</p>
        </div>

        @can('admin.subcontractors.contracts.update')
            @include('admin.subcontractors.contracts.partials.form', [
                'action' => route('admin.subcontractors.contracts.update', $contract),
                'method' => 'PUT',
                'submitText' => __('Update Contract'),
            ])
        @endcan
    </div>
@endsection
