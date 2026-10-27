@props([
    'mode' => 'create',
    'document' => null,
    'action',
    'method' => 'POST',
    'submitLabel',
    'sites',
    'categories',
    'visibilityOptions',
    'foldersBySite',
    'selectedSiteId' => null,
    'versionUploadAction' => null,
])

@php
    $siteOptions = $sites->pluck('site_name', 'id')->toArray();
    $categoryOptions = $categories->pluck('name', 'id')->toArray();
    $currentSiteId = (string) old('site_id', $selectedSiteId ?? $document?->site_id);
    $currentFolderId = (string) old('folder_id', $document?->folder_id);
    $currentVisibility = old('visibility', $document?->visibility?->value ?? \App\Enums\AttachmentVisibility::SiteUsers->value);
    $isCreate = $mode === 'create';
    $formIdentifier = $isCreate ? 'create' : 'edit';
@endphp

<div class="grid grid-cols-12 gap-6">
    <div class="col-span-12 xl:col-span-8">
        <div class="overflow-hidden rounded-[30px] border border-[#E5EAF0] bg-white shadow-[0_24px_80px_rgba(15,23,42,0.06)]">
            <div class="border-b border-[#EEF2F6] bg-[linear-gradient(135deg,#0F172A_0%,#1E293B_45%,#334155_100%)] px-6 py-8 text-white md:px-8">
                <div class="flex items-start justify-between gap-4 flex-wrap">
                    <div class="max-w-2xl">
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-[#FDE68A]">
                            {{ $isCreate ? __('Version 1 setup') : __('Metadata and repository placement') }}
                        </p>
                        <h1 class="mt-3 text-2xl font-bold md:text-[30px]">
                            {{ $isCreate ? __('Create a site document with clean version history') : __('Refine document details without losing traceability') }}
                        </h1>
                        <p class="mt-3 text-sm leading-7 text-[#CBD5E1] md:text-base">
                            {{ $isCreate
                                ? __('Capture the site, folder, category, visibility, and first file in one focused flow designed for field teams and office admins.')
                                : __('Update how this document is classified and discovered while preserving the immutable file timeline and secure access history.') }}
                        </p>
                    </div>
                    <div class="grid gap-3 text-sm text-[#E2E8F0]">
                        <div class="rounded-2xl border border-white/10 bg-white/10 px-4 py-3 backdrop-blur">
                            <p class="text-xs uppercase tracking-[0.16em] text-[#FDE68A]">{{ __('Site context') }}</p>
                            <p class="mt-2 font-semibold text-white">{{ $sites->firstWhere('id', $selectedSiteId)?->site_name ?? __('Select a site below') }}</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/10 px-4 py-3 backdrop-blur">
                            <p class="text-xs uppercase tracking-[0.16em] text-[#FDE68A]">{{ __('Access model') }}</p>
                            <p class="mt-2 font-semibold text-white">{{ __('Private storage with secure downloads') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="p-6 md:p-8">
                @csrf
                @if (strtoupper($method) !== 'POST')
                    @method($method)
                @endif

                <div class="grid grid-cols-12 gap-4">
                    <x-form.select2 inputId="document_site_id" name="site_id" :label="__('Site')" :options="$siteOptions" :selected="$currentSiteId" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.select2 inputId="document_folder_id" name="folder_id" :label="__('Folder')" :options="['' => __('Root / No Folder')]" :selected="$currentFolderId" col="col-span-12 md:col-span-6" data-selected-folder="{{ $currentFolderId }}" />
                    <x-form.select2 name="category_id" :label="__('Category')" :options="$categoryOptions" :selected="old('category_id', $document?->category_id)" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.select2 name="visibility" :label="__('Visibility')" :options="$visibilityOptions" :selected="$currentVisibility" req="true" col="col-span-12 md:col-span-6" />
                    <x-form.input name="title" :label="__('Document Title')" :value="old('title', $document?->title)" req="true" :placeholder="__('e.g. Revised slab reinforcement drawing')" col="col-span-12" />
                    <x-form.textarea name="description" :label="__('Description')" :value="old('description', $document?->description)" :placeholder="__('Add retrieval keywords, purpose, and field context so the next team can find the right file faster.')" col="col-span-12" :rows="4" />
                    @if ($isCreate)
                        <x-form.textarea name="change_notes" :label="__('Initial Change Notes')" :value="old('change_notes')" :placeholder="__('Describe what this first issue contains, who requested it, or what milestone it supports.')" col="col-span-12" :rows="4" />
                        <div class="col-span-12">
                            @include('admin.document.partials.file-dropzone', [
                                'name' => 'file',
                                'inputId' => 'document_file',
                                'label' => __('Initial file'),
                                'required' => true,
                                'headline' => __('Upload the first controlled file for this document'),
                                'description' => __('Use the dropzone for drawings, reports, contracts, photos, spreadsheets, or technical submissions. This will become version 1 immediately.'),
                                'helper' => __('Allowed types: JPG, PNG, PDF, DOC, DOCX, XLS, XLSX • Max 15 MB'),
                            ])
                        </div>
                    @endif

                    <div class="col-span-12">
                        <label class="flex items-center justify-between gap-4 rounded-[24px] border border-[#E5EAF0] bg-[linear-gradient(135deg,#e89c2a7a_0%,#FFFFFF_100%)] px-5 py-4 cursor-pointer">
                            <div>
                                <p class="text-sm font-semibold text-[#0F172A]">{{ __('Lock future replacements') }}</p>
                                <p class="mt-1 text-sm leading-6 text-[#64748B]">
                                    {{ $isCreate
                                        ? __('Enable this for final contracts, issued records, or reference files that should not receive future replacement versions.')
                                        : __('When locked, the document remains searchable and downloadable, but no new versions can be uploaded until it is unlocked.') }}
                                </p>
                            </div>
                            <div class="relative inline-flex items-center">
                                <input type="hidden" name="is_locked" value="0">
                                <input type="checkbox" name="is_locked" value="1" class="peer sr-only" {{ old('is_locked', $document?->is_locked) ? 'checked' : '' }}>
                                <span class="h-7 w-12 rounded-full bg-[#CBD5E1] transition peer-checked:bg-[#FF6A00] after:absolute after:left-[2px] after:top-[2px] after:h-6 after:w-6 after:rounded-full after:bg-white after:shadow-sm after:transition-all peer-checked:after:translate-x-5"></span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="mt-8 flex items-center justify-between gap-4 flex-wrap">
                    <a href="{{ $document ? route('admin.documents.show', $document) : route('admin.documents.index') }}" class="inline-flex items-center rounded-full border border-[#E2E8F0] px-5 py-3 text-sm font-medium text-[#475467] hover:bg-[#F8FAFC]">
                        {{ __('Back') }}
                    </a>
                    <button type="submit" class="inline-flex items-center rounded-full bg-[#FF6A00] px-6 py-3 text-sm font-semibold text-[#0F1B2D] shadow-[0_16px_35px_rgba(251,191,36,0.28)] transition hover:bg-[#F59E0B]">
                        {{ $submitLabel }}
                    </button>
                </div>
            </form>
        </div>

        @if (! $isCreate && $document && auth()->user()?->can('admin.documents.versions.store'))
            <div class="mt-6 overflow-hidden rounded-[30px] border border-[#E5EAF0] bg-white shadow-[0_24px_80px_rgba(15,23,42,0.05)]">
                <div class="border-b border-[#EEF2F6] px-6 py-5 md:px-8">
                    <h2 class="text-lg font-bold text-[#0F1B2D]">{{ __('Upload Replacement Version') }}</h2>
                    <p class="mt-1 text-sm text-[#8D9BAD]">{{ __('Use this edit screen to upload the next version without leaving the metadata workflow.') }}</p>
                </div>

                <div class="p-6 md:p-8">
                    @if ($document->is_locked)
                        <div class="rounded-[24px] border border-[#FDE68A] bg-[#FFFBEB] px-5 py-5 text-sm text-[#B45309]">
                            {{ __('This document is locked. Turn off the lock above first if you need to upload a revised file.') }}
                        </div>
                    @else
                        <form action="{{ $versionUploadAction }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                            @csrf

                            @include('admin.document.partials.file-dropzone', [
                                'name' => 'file',
                                'inputId' => 'edit_replacement_file',
                                'label' => __('Replacement file'),
                                'required' => true,
                                'headline' => __('Upload the next revision directly from the edit page'),
                                'description' => __('The old version stays preserved in history. This upload creates a new immutable version with its own notes, timestamp, uploader, and checksum.'),
                                'helper' => __('Allowed types: JPG, PNG, PDF, DOC, DOCX, XLS, XLSX • Max 15 MB'),
                            ])

                            <x-form.textarea name="change_notes" :label="__('Change Notes')" :value="old('change_notes')" :placeholder="__('Explain what changed in this file revision and why it replaces the previous version.')" col="col-span-12" :rows="4" />

                            <div class="flex justify-end">
                                <button type="submit" class="inline-flex items-center rounded-full bg-[#0F172A] px-6 py-3 text-sm font-semibold text-white shadow-[0_16px_35px_rgba(15,23,42,0.16)] transition hover:bg-[#1E293B]">
                                    {{ __('Upload New Version') }}
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <div class="col-span-12 xl:col-span-4 space-y-6">
        <div class="rounded-[28px] border border-[#E5EAF0] bg-white p-6 shadow-[0_20px_60px_rgba(15,23,42,0.05)]">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B45309]">{{ __('Repository checklist') }}</p>
            <div class="mt-5 space-y-4 text-sm text-[#475467]">
                <div class="rounded-2xl bg-[#F8FAFC] px-4 py-4">
                    <p class="font-semibold text-[#0F172A]">{{ __('Use the right site and folder') }}</p>
                    <p class="mt-1 leading-6">{{ __('Folder choices refresh automatically from the selected site so retrieval stays clean for supervisors, QS teams, and admins.') }}</p>
                </div>
                <div class="rounded-2xl bg-[#F8FAFC] px-4 py-4">
                    <p class="font-semibold text-[#0F172A]">{{ __('Keep search context strong') }}</p>
                    <p class="mt-1 leading-6">{{ __('Good titles, categories, and descriptions make the repository more reliable than relying on filenames alone.') }}</p>
                </div>
                <div class="rounded-2xl bg-[#F8FAFC] px-4 py-4">
                    <p class="font-semibold text-[#0F172A]">{{ __('Protect version integrity') }}</p>
                    <p class="mt-1 leading-6">{{ __('File replacements never overwrite older versions. Each change remains traceable with uploader, timestamp, notes, and checksum.') }}</p>
                </div>
            </div>
        </div>

        @if ($document)
            <div class="rounded-[28px] border border-[#E5EAF0] bg-[linear-gradient(180deg,#FFFFFF_0%,#F8FAFC_100%)] p-6">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#64748B]">{{ __('Current snapshot') }}</p>
                <div class="mt-5 space-y-4 text-sm">
                    <div>
                        <p class="text-[#8D9BAD]">{{ __('Document number') }}</p>
                        <p class="mt-1 font-semibold text-[#0F172A]">{{ $document->document_number }}</p>
                    </div>
                    <div>
                        <p class="text-[#8D9BAD]">{{ __('Current version') }}</p>
                        <p class="mt-1 font-semibold text-[#0F172A]">{{ __('v:version', ['version' => $document->current_version_no]) }}</p>
                    </div>
                    <div>
                        <p class="text-[#8D9BAD]">{{ __('Current folder') }}</p>
                        <p class="mt-1 font-semibold text-[#0F172A]">{{ $document->folder?->path ?: __('Root Folder') }}</p>
                    </div>
                    <div>
                        <p class="text-[#8D9BAD]">{{ __('Status') }}</p>
                        <div class="mt-2 flex items-center gap-2 flex-wrap">
                            <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-medium {{ $document->archived_at ? 'border-[#E9D5FF] bg-[#FAF5FF] text-[#7C3AED]' : 'border-[#DCFCE7] bg-[#F0FDF4] text-[#15803D]' }}">
                                {{ $document->archived_at ? __('Archived') : __('Live') }}
                            </span>
                            @if ($document->is_locked)
                                <span class="inline-flex items-center rounded-full border border-[#FDE68A] bg-[#FFFBEB] px-3 py-1 text-xs font-medium text-[#B45309]">
                                    {{ __('Locked') }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

@push('scripts')
    <script>
        (function() {
            const formKey = '{{ $formIdentifier }}';

            function syncDocumentFolders() {
                const siteSelect = document.getElementById('document_site_id');
                const folderSelect = document.getElementById('document_folder_id');

                if (!siteSelect || !folderSelect || folderSelect.dataset.folderSyncReady === formKey) {
                    return;
                }

                folderSelect.dataset.folderSyncReady = formKey;

                const foldersBySite = @json($foldersBySite);
                const initialFolder = folderSelect.dataset.selectedFolder || '';

                const rebuildOptions = (preferredValue = '') => {
                    const siteId = siteSelect.value || '';
                    const folders = foldersBySite[siteId] || [];

                    folderSelect.innerHTML = '';

                    const rootOption = document.createElement('option');
                    rootOption.value = '';
                    rootOption.textContent = @json(__('Root / No Folder'));
                    folderSelect.appendChild(rootOption);

                    folders.forEach((folder) => {
                        const option = document.createElement('option');
                        option.value = folder.id;
                        option.textContent = folder.label;
                        folderSelect.appendChild(option);
                    });

                    const hasPreferred = folders.some((folder) => String(folder.id) === String(preferredValue));
                    const nextValue = hasPreferred ? String(preferredValue) : '';

                    folderSelect.value = nextValue;

                    if (typeof jQuery !== 'undefined' && jQuery.fn.select2) {
                        jQuery(folderSelect).trigger('change.select2');
                    }
                };

                siteSelect.addEventListener('change', function() {
                    rebuildOptions(folderSelect.value);
                });

                rebuildOptions(initialFolder);
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', syncDocumentFolders);
            } else {
                syncDocumentFolders();
            }

            window.addEventListener('pageshow', syncDocumentFolders);
        })();
    </script>
@endpush
