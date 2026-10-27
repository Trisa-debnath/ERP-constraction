@extends('admin.layouts.master')

@section('title', __('Edit Document Folder'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Document Folders'), 'url' => route('admin.documents.folders.index')], ['label' => $folder->name, 'url' => route('admin.documents.folders.edit', $folder)]]" current="{{ __('Edit Document Folder') }}" />
@endpush

@section('content')
    @can('admin.documents.folders.update')
        <div class="page__body p-6">
            <div class="grid grid-cols-12 gap-6">
                <div class="col-span-12 xl:col-span-8">
                    @include('admin.document.folders.partials.form', [
                        'folder' => $folder,
                        'action' => route('admin.documents.folders.update', $folder),
                        'method' => 'PUT',
                        'submitLabel' => __('Update Folder'),
                        'sites' => $sites,
                        'foldersBySite' => $foldersBySite,
                        'allowParentSelection' => false,
                    ])
                </div>

            <div class="col-span-12 xl:col-span-4">
                <div class="rounded-[28px] border border-[#E2E6EA] bg-white p-6 shadow-[0_20px_60px_rgba(15,23,42,0.05)]">
                    <h2 class="text-lg font-bold text-[#0F1B2D]">{{ __('Folder Snapshot') }}</h2>
                    <div class="mt-5 space-y-4 text-sm">
                        <div>
                            <p class="text-xs uppercase text-[#8D9BAD]">{{ __('Site') }}</p>
                            <p class="mt-1 text-[#0F1B2D]">{{ $folder->site?->site_name ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase text-[#8D9BAD]">{{ __('Parent') }}</p>
                            <p class="mt-1 text-[#0F1B2D]">{{ $folder->parent?->path ?? __('Top Level') }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase text-[#8D9BAD]">{{ __('Path') }}</p>
                            <p class="mt-1 break-all text-[#0F1B2D]">{{ $folder->path ?: __('Top Level') }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase text-[#8D9BAD]">{{ __('Created By') }}</p>
                            <p class="mt-1 text-[#0F1B2D]">{{ $folder->creator?->name ?? '—' }}</p>
                        </div>
                    </div>

                    @can('admin.documents.folders.destroy')
                        <form action="{{ route('admin.documents.folders.destroy', $folder) }}" method="POST" class="mt-6" onsubmit="return confirm('{{ __('Archive this folder? It must be empty first.') }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center rounded-full border border-[#FECACA] px-4 py-2.5 text-sm font-medium text-[#B91C1C] hover:bg-[#FEF2F2]">
                                {{ __('Archive Folder') }}
                            </button>
                        </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>
    @endcan
@endsection
