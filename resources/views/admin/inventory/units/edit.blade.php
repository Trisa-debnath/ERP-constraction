@extends('admin.layouts.master')

@section('title', __('Edit Unit'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Edit Unit') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Unit') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Update quantity formatting rules safely.') }}</p>
        </div>

        @can('admin.inventory.units.update')
            @include('admin.inventory.units.partials.form', [
                'action' => route('admin.inventory.units.update', $unit),
                'method' => 'PUT',
                'submitText' => __('Update Unit'),
            ])
        @endcan
    </div>
@endsection
