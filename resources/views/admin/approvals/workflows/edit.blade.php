@extends('admin.layouts.master')

@section('title', __('Edit Approval Workflow'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Edit Approval Workflow') }}" />
@endpush

@section('content')
    @can('admin.approvals.workflows.update')
        <div class="page__body p-6 space-y-6">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Approval Workflow') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Adjust step sequencing and approver resolution without skipping governance rules.') }}</p>
            </div>

            @include('admin.approvals.workflows.partials.form', [
                'action' => route('admin.approvals.workflows.update', $workflow),
                'method' => 'PUT',
                'submitText' => __('Update Workflow'),
            ])
        </div>
    @endcan
@endsection
