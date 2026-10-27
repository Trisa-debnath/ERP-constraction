@extends('admin.layouts.master')

@section('title', __('Create Allocation'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Occupancy Allocations'), 'url' => route('admin.occupancy.allocations.index')]]" current="{{ __('Create Allocation') }}" />
@endpush

@section('content')
    @can('admin.occupancy.allocations.store')
        <div class="page__body p-6 space-y-6">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Allocation') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Select an occupant, then open a new site or room allocation record.') }}</p>
            </div>

            @include('admin.occupancy.occupants.partials.allocation-form', [
                'action' => route('admin.occupancy.allocations.store'),
                'mode' => 'allocate',
                'showOccupantSelector' => true,
                'cancelUrl' => route('admin.occupancy.allocations.index'),
            ])
        </div>
    @endcan
@endsection
