@extends('admin.layouts.master')

@section('title', __('New Material Transfer'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('New Material Transfer') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="mb-6">
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('New Material Transfer') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Prepare an inter-site transfer request that will move through approval, dispatch, and receipt.') }}</p>
        </div>

        @can('admin.material-transfers.store')
            <form action="{{ route('admin.material-transfers.store') }}" method="POST" class="space-y-6">
                @csrf
                @include('admin.material-transfers.partials.form')
            </form>
        @endcan
    </div>
@endsection
