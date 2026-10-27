@extends('admin.layouts.master')

@section('title', __('Release Occupant'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Occupants'), 'url' => route('admin.occupancy.occupants.index')], ['label' => __('Occupant Profile'), 'url' => route('admin.occupancy.occupants.show', $occupant)]]" current="{{ __('Release Occupant') }}" />
@endpush

@section('content')
    @can('admin.occupancy.occupants.releases.store')
        <div class="page__body p-6 space-y-6">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Release Occupant') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Close the current occupancy allocation and preserve the history entry.') }}</p>
            </div>

            @include('admin.occupancy.occupants.partials.release-form', [
                'action' => route('admin.occupancy.occupants.releases.store', $occupant),
            ])
        </div>
    @endcan
@endsection
