@extends('admin.layouts.master')

@section('title', __('Edit Project'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Projects'), 'url' => route('admin.projects.index')]]" current="{{ __('Edit Project') }}" />
@endpush

@section('content')
    @can('admin.projects.update')
        <div class="page__body p-6">
            <div class="mb-6">
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Project') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Update project status, schedule, and budget details.') }}</p>
            </div>

            @include('admin.project.partials.form', [
                'action' => route('admin.projects.update', $project),
                'method' => 'PUT',
                'submitText' => __('Update Project'),
            ])
        </div>
    @endcan
@endsection
