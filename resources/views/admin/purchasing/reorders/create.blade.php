@extends('admin.layouts.master')

@section('title', __('New Reorder Request'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('New Reorder Request') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('New Reorder Request') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Convert low-stock signals into a multi-line purchasing request and send it through authorization.') }}</p>
        </div>

        @can('admin.purchasing.reorders.store')
            <form action="{{ route('admin.purchasing.reorders.store') }}" method="POST" class="space-y-6">
                @csrf
                @include('admin.purchasing.reorders.partials.form')

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('admin.purchasing.reorders.index') }}" class="h-12 px-7 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">
                        {{ __('Cancel') }}
                    </a>
                    <button type="submit" class="h-10 px-5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs inline-flex items-center text-sm">
                        {{ __('Save Draft') }}
                    </button>
                </div>
            </form>
        @endcan
    </div>
@endsection
