@extends('admin.layouts.master')

@section('title', __('Create Approval Request'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Create Approval Request') }}" />
@endpush

@section('content')
    @can('admin.approvals.requests.store')
        <div class="page__body p-6 space-y-6">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Approval Request') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Draft a generic request and submit it into the reusable approval engine when ready.') }}</p>
            </div>

            @include('admin.approvals.requests.partials.form', [
                'action' => route('admin.approvals.requests.store'),
                'submitText' => __('Save Draft'),
            ])
        </div>
    @endcan
@endsection
