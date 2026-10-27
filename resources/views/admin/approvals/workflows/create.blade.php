@extends('admin.layouts.master')

@section('title', __('Create Approval Workflow'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Create Approval Workflow') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Approval Workflow') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Set up a reusable multi-step approval path with strict sequencing.') }}</p>
        </div>

        @include('admin.approvals.workflows.partials.form', [
            'action' => route('admin.approvals.workflows.store'),
            'submitText' => __('Save Workflow'),
        ])
    </div>
@endsection
