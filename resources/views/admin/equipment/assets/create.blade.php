@extends('admin.layouts.master')

@section('title', __('Create Equipment'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Equipment Master'), 'url' => route('admin.equipment.assets.index')]]" current="{{ __('Create Equipment') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Equipment') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Register machinery, vehicles, tools, and site assets with site, meter, and ownership baselines.') }}</p>
        </div>

        @include('admin.equipment.assets.partials.form', [
            'action' => route('admin.equipment.assets.store'),
            'method' => 'POST',
            'submitText' => __('Save Equipment'),
        ])
    </div>
@endsection
