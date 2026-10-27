@extends('admin.layouts.master')

@section('title', __('Edit Occupant'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Occupants'), 'url' => route('admin.occupancy.occupants.index')], ['label' => __('Occupant Profile'), 'url' => route('admin.occupancy.occupants.show', $occupant)]]" current="{{ __('Edit Occupant') }}" />
@endpush

@section('content')
    @can('admin.occupancy.occupants.update')
        <div class="page__body p-6 space-y-6">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Occupant') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Update registration details without removing the occupant allocation history.') }}</p>
            </div>

            @include('admin.occupancy.occupants.partials.form', [
                'action' => route('admin.occupancy.occupants.update', $occupant),
                'method' => 'PUT',
            ])
        </div>
    @endcan
@endsection
