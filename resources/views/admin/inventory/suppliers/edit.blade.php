@extends('admin.layouts.master')

@section('title', __('Edit Supplier'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Edit Supplier') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Supplier') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Keep supplier records current without affecting past ledger entries.') }}</p>
        </div>

        @can('admin.inventory.suppliers.update')
            @include('admin.inventory.suppliers.partials.form', [
                'action' => route('admin.inventory.suppliers.update', $supplier),
                'method' => 'PUT',
                'submitText' => __('Update Supplier'),
            ])
        @endcan
    </div>
@endsection
