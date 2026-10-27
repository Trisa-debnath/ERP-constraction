@extends('admin.layouts.master')

@section('title', __('Create Supplier'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Create Supplier') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Supplier') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Register a supplier for future purchasing and receipt workflows.') }}</p>
        </div>

        @can('admin.inventory.suppliers.store')
            @include('admin.inventory.suppliers.partials.form', [
                'action' => route('admin.inventory.suppliers.store'),
                'submitText' => __('Save Supplier'),
            ])
        @endcan
    </div>
@endsection
