@extends('admin.layouts.master')

@section('title', __('Create Material'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Create Material') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Material') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Capture material master data once and reuse it across every stock workflow.') }}</p>
        </div>

        @can('admin.inventory.materials.store')
            @include('admin.inventory.materials.partials.form', [
                'action' => route('admin.inventory.materials.store'),
                'submitText' => __('Save Material'),
            ])
        @endcan
    </div>
@endsection
