@extends('admin.layouts.master')

@section('title', __('Edit Material Transfer'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Edit Material Transfer') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="mb-6">
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Material Transfer') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Revise the draft transfer before resubmitting it for approval.') }}</p>
        </div>

        @can('admin.material-transfers.update')
            <form action="{{ route('admin.material-transfers.update', $transfer) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                @include('admin.material-transfers.partials.form')
            </form>
        @endcan
    </div>
@endsection
