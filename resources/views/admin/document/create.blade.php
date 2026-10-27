@extends('admin.layouts.master')

@section('title', __('Create Document'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Documents'), 'url' => route('admin.documents.index')]]" current="{{ __('Create Document') }}" />
@endpush

@section('content')
    @can('admin.documents.store')
        <div class="page__body p-6">
            @include('admin.document.partials.document-form', [
                'mode' => 'create',
                'action' => route('admin.documents.store'),
                'method' => 'POST',
                'submitLabel' => __('Create Document'),
                'sites' => $sites,
                'categories' => $categories,
                'visibilityOptions' => $visibilityOptions,
                'foldersBySite' => $foldersBySite,
                'selectedSiteId' => $selectedSiteId,
            ])
        </div>
    @endcan
@endsection
