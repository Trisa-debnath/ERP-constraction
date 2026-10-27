@extends('admin.layouts.master')

@section('title', __('Edit Material'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Edit Material') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Material') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Update costing and thresholds while preserving ledger history.') }}</p>
        </div>

        @can('admin.inventory.materials.update')
            @include('admin.inventory.materials.partials.form', [
                'action' => route('admin.inventory.materials.update', $material),
                'method' => 'PUT',
                'submitText' => __('Update Material'),
            ])
        @endcan
    </div>
@endsection
