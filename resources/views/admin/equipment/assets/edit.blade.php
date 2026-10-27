@extends('admin.layouts.master')

@section('title', __('Edit Equipment'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Equipment Master'), 'url' => route('admin.equipment.assets.index')]]" current="{{ __('Edit Equipment') }}" />
@endpush

@section('content')
    <div class="page__body p-6 space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Equipment') }}</h1>
            <p class="text-[#8D9BAD] mt-1">{{ __('Update equipment details here. Site/store and working status stay locked to movement, status-history, and maintenance flows; meter edits are saved into history automatically.') }}</p>
        </div>

        @include('admin.equipment.assets.partials.form', [
            'action' => route('admin.equipment.assets.update', $equipment),
            'method' => 'PUT',
            'submitText' => __('Update Equipment'),
        ])
    </div>
@endsection
