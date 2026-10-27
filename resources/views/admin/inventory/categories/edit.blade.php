@extends('admin.layouts.master')

@section('title', __('Edit Material Category'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Edit Material Category') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Material Category') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Update category labels without disturbing stock history.') }}</p>
        </div>

        @can('admin.inventory.categories.update')
            @include('admin.inventory.categories.partials.form', [
                'action' => route('admin.inventory.categories.update', $category),
                'method' => 'PUT',
                'submitText' => __('Update Category'),
            ])
        @endcan
    </div>
@endsection
