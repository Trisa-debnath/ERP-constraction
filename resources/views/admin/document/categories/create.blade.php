@extends('admin.layouts.master')

@section('title', __('Create Document Category'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Document Categories'), 'url' => route('admin.documents.categories.index')]]" current="{{ __('Create Document Category') }}" />
@endpush

@section('content')
    @can('admin.documents.categories.store')
        <div class="page__body p-6">
            @include('admin.document.categories.partials.form', [
                'category' => $category,
                'action' => route('admin.documents.categories.store'),
                'method' => 'POST',
                'submitLabel' => __('Save Category'),
                'statuses' => $statuses,
            ])
        </div>
    @endcan
@endsection
