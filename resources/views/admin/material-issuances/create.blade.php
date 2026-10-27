@extends('admin.layouts.master')

@section('title', __('New Material Issue Request'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('New Material Issue Request') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('New Material Issue Request') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Request site materials, route the quantities through manager approval and office confirmation, then deduct stock only when the materials are physically issued.') }}</p>
        </div>

        @can('admin.material-issuances.store')
            <form action="{{ route('admin.material-issuances.store') }}" method="POST" class="space-y-6">
                @csrf
                @include('admin.material-issuances.partials.form')
            </form>
        @endcan
    </div>
@endsection
