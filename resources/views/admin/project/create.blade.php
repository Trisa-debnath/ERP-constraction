@extends('admin.layouts.master')

@section('title', __('Create Project'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Projects'), 'url' => route('admin.projects.index')]]" current="{{ __('Create Project') }}" />
@endpush

@section('content')
    @can('admin.projects.store')
        <div class="page__body p-6">
            <div class="mb-6">
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Create Project') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">{{ __('Add a new construction project record.') }}</p>
            </div>

            @include('admin.project.partials.form', [
                'project' => new \App\Models\Project(),
                'action' => route('admin.projects.store'),
                'submitText' => __('Create Project'),
            ])
        </div>
    @endcan
@endsection
