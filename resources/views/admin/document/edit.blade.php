@extends('admin.layouts.master')

@section('title', __('Edit Document'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Documents'), 'url' => route('admin.documents.index')], ['label' => $document->title, 'url' => route('admin.documents.show', $document)]]" current="{{ __('Edit Document') }}" />
@endpush

@section('content')
    @can('admin.documents.update')
        <div class="page__body p-6">
            @include('admin.document.partials.document-form', [
                'mode' => 'edit',
                'document' => $document,
                'action' => route('admin.documents.update', $document),
                'method' => 'PUT',
                'submitLabel' => __('Save Changes'),
                'sites' => $sites,
                'categories' => $categories,
                'visibilityOptions' => $visibilityOptions,
                'foldersBySite' => $foldersBySite,
                'selectedSiteId' => $selectedSiteId,
                'versionUploadAction' => route('admin.documents.versions.store', $document),
            ])
        </div>
    @endcan
@endsection
