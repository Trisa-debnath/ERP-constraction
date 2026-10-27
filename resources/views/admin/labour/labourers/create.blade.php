@extends('admin.layouts.master')

@section('title', __('Create Labourer'))

@push('breadcrumb')
    <x-breadcrumb current="{{ __('Create Labourer') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Labourer') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Register a casual worker for weekly attendance and payroll.') }}</p>
        </div>

        @can('admin.labour.labourers.store')
            @include('admin.labour.labourers.partials.form', [
                'action' => route('admin.labour.labourers.store'),
                'submitText' => __('Save Labourer'),
            ])
        @endcan
    </div>
@endsection
