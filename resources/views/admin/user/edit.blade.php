@extends('admin.layouts.master')

@section('title', __('Edit User'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Users'), 'url' => route('admin.users.index')]]" current="{{ __('Edit User') }}" />
@endpush

@section('content')
    <div class="page__body p-6">
        <div class="mb-6">
            <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit User') }}</h1>
            <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Update profile details, status, and role assignment.') }}</p>
        </div>

        @include('admin.user.partials.form', [
            'action' => route('admin.users.update', $user),
            'method' => 'PUT',
            'submitText' => __('Update User'),
        ])
    </div>
@endsection
