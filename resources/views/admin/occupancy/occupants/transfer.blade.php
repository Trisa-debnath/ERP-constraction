@extends('admin.layouts.master')

@section('title', __('Transfer Occupant'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Occupants'), 'url' => route('admin.occupancy.occupants.index')], ['label' => __('Occupant Profile'), 'url' => route('admin.occupancy.occupants.show', $occupant)]]" current="{{ __('Transfer Occupant') }}" />
@endpush

@section('content')
    @can('admin.occupancy.occupants.transfers.store')
        <div class="page__body p-6 space-y-6">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Transfer Occupant') }}</h1>
                <p class="text-[#8D9BAD] mt-1">{{ __('Close the current allocation and open the new one in a single atomic workflow.') }}</p>
            </div>

            @include('admin.occupancy.occupants.partials.allocation-form', [
                'action' => route('admin.occupancy.occupants.transfers.store', $occupant),
                'mode' => 'transfer',
            ])
        </div>
    @endcan
@endsection
