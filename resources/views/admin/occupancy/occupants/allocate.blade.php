@extends('admin.layouts.master')

@section('title', __('Allocate Occupant'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Occupants'), 'url' => route('admin.occupancy.occupants.index')], ['label' => __('Occupant Profile'), 'url' => route('admin.occupancy.occupants.show', $occupant)]]" current="{{ __('Allocate Occupant') }}" />
@endpush

@section('content')
    @can('admin.occupancy.occupants.allocations.store')
        <div class="page__body p-6 space-y-6">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Allocate Occupant') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Open a new site or room allocation for this occupant.') }}</p>
            </div>

            @include('admin.occupancy.occupants.partials.allocation-form', [
                'action' => route('admin.occupancy.occupants.allocations.store', $occupant),
                'mode' => 'allocate',
            ])
        </div>
    @endcan
@endsection
