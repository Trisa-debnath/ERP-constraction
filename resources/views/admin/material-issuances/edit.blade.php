@extends('admin.layouts.master')

@section('title', __('Edit Material Issue Request'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Edit Material Issue Request') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Material Issue Request') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Adjust the request before you submit it again for site manager review.') }}</p>
        </div>

        @can('admin.material-issuances.update')
            <form action="{{ route('admin.material-issuances.update', $issueRequest) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                @include('admin.material-issuances.partials.form')
            </form>
        @endcan
    </div>
@endsection
