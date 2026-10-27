@extends('admin.layouts.master')

@section('title', __('Edit Subcontractor'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Edit Subcontractor') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Subcontractor') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Keep subcontractor records current.') }}</p>
        </div>

        @can('admin.subcontractors.subcontractors.update')
            @include('admin.subcontractors.subcontractors.partials.form', [
                'action' => route('admin.subcontractors.subcontractors.update', $subcontractor),
                'method' => 'PUT',
                'submitText' => __('Update Subcontractor'),
            ])
        @endcan
    </div>
@endsection
