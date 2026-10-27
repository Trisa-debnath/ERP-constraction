@extends('admin.layouts.master')

@section('title', __('Edit Labourer'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Edit Labourer') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Labourer') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ $labourer->name }}</p>
        </div>

        @can('admin.labour.labourers.update')
            @include('admin.labour.labourers.partials.form', [
                'action' => route('admin.labour.labourers.update', $labourer),
                'method' => 'PUT',
                'submitText' => __('Update Labourer'),
            ])
        @endcan
    </div>
@endsection
