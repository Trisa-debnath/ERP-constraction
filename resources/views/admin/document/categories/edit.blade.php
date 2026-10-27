@extends('admin.layouts.master')

@section('title', __('Edit Document Category'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Document Categories'), 'url' => route('admin.documents.categories.index')], ['label' => $category->name, 'url' => route('admin.documents.categories.edit', $category)]]" current="{{ __('Edit Document Category') }}" />
@endpush

@section('content')
    @can('admin.documents.categories.update')
        <div class="page__body p-6">
            @include('admin.document.categories.partials.form', [
                'category' => $category,
                'action' => route('admin.documents.categories.update', $category),
                'method' => 'PUT',
                'submitLabel' => __('Update Category'),
                'statuses' => $statuses,
            ])
        </div>
    @endcan
@endsection
