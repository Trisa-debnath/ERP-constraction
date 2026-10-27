@extends('admin.layouts.master')

@section('title', __('Create Document Folder'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Document Folders'), 'url' => route('admin.documents.folders.index')]]" current="{{ __('Create Document Folder') }}" />
@endpush

@section('content')
    @can('admin.documents.folders.store')
        <div class="page__body p-6">
            @include('admin.document.folders.partials.form', [
                'folder' => null,
                'action' => route('admin.documents.folders.store'),
                'method' => 'POST',
                'submitLabel' => __('Save Folder'),
                'sites' => $sites,
                'foldersBySite' => $foldersBySite,
                'selectedSiteId' => $selectedSiteId,
                'selectedParentId' => request('parent_id'),
                'allowParentSelection' => true,
            ])
        </div>
    @endcan
@endsection
