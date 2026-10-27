@extends('admin.layouts.master')

@section('title', __('Edit Approval Request'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Edit Approval Request') }}" />
@endpush

@section('content')
    @can('admin.approvals.requests.update')
        <div class="page__body p-6 space-y-6">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Approval Request') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Update a draft or returned request before sending it back through approval.') }}</p>
            </div>

            @include('admin.approvals.requests.partials.form', [
                'action' => route('admin.approvals.requests.update', $approvalRequest),
                'method' => 'PUT',
                'submitText' => __('Update Draft'),
            ])
        </div>
    @endcan
@endsection
