@extends('admin.layouts.master')

@section('title', __('Register Occupant'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Occupants'), 'url' => route('admin.occupancy.occupants.index')]]" current="{{ __('Register Occupant') }}" />
@endpush

@section('content')
    @can('admin.occupancy.occupants.store')
        <div class="page__body p-6 space-y-6">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Register Occupant') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Create the occupant profile first, then allocate housing or room history separately.') }}</p>
            </div>

            @include('admin.occupancy.occupants.partials.form', [
                'action' => route('admin.occupancy.occupants.store'),
                'method' => 'POST',
            ])
        </div>
    @endcan
@endsection
