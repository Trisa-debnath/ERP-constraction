@extends('admin.layouts.master')

@section('title', __('Document Details'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Documents'), 'url' => route('admin.documents.index')]]" current="{{ __('Document Details') }}" />
@endpush

@php
    $currentVersion = $document->currentVersion;
    $fileSizeKb = $currentVersion ? number_format(max(1, $currentVersion->file_size / 1024), 0) : null;
    $visibilityLabel = str($document->visibility->value)->replace('_', ' ')->title();
    $isPreviewable = $currentVersion && in_array($currentVersion->mime_type, [
        'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml',
        'application/pdf',
        'text/plain', 'text/csv', 'text/html',
    ]);
    $previewUrl = $currentVersion ? route('admin.documents.versions.download', $currentVersion) . '?inline=1' : null;
@endphp

@section('content')
    <div class="page__body space-y-6 p-6">
        {{-- Hero Header --}}
        <section class="overflow-hidden rounded-[32px] border border-[#E5EAF0] bg-[linear-gradient(135deg,#0F172A_0%,#1E293B_52%,#334155_100%)] p-6 text-white shadow-[0_24px_80px_rgba(15,23,42,0.12)] md:p-8">
            <div class="flex items-start justify-between gap-6 flex-wrap">
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="inline-flex items-center rounded-full bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-[#FDE68A]">
                            {{ $document->document_number }}
                        </span>
                        <span class="inline-flex items-center rounded-full bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-white/80">
                            {{ $document->site?->site_name ?? __('Unknown Site') }}
                        </span>
                        @if ($document->is_locked)
                            <span class="inline-flex items-center rounded-full border border-[#FCA5A5]/40 bg-[#7F1D1D]/20 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-[#FECACA]">
                                {{ __('Locked') }}
                            </span>
                        @endif
                        @if ($document->archived_at)
                            <span class="inline-flex items-center rounded-full border border-[#FDE68A]/40 bg-[#FFFBEB]/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-[#FDE68A]">
                                {{ __('Archived') }}
                            </span>
                        @endif
                    </div>
                    <h1 class="mt-5 text-2xl font-bold md:text-[32px] break-words">{{ $document->title }}</h1>
                    <p class="mt-3 text-sm leading-7 text-[#CBD5E1] md:text-base">
                        {{ $document->description ?: __('This document is tracked with immutable versions, secure access logging, and controlled repository placement.') }}
                    </p>
                    <div class="mt-5 flex items-center gap-2 flex-wrap text-sm">
                        <span class="inline-flex items-center rounded-full border border-white/10 bg-white/10 px-3 py-1.5 font-medium text-white/90">
                            {{ $document->folder?->path ?: __('Root Folder') }}
                        </span>
                        <span class="inline-flex items-center rounded-full border border-white/10 bg-white/10 px-3 py-1.5 font-medium text-white/90">
                            {{ $document->category?->name ?? __('Uncategorized') }}
                        </span>
                        <span class="inline-flex items-center rounded-full border border-white/10 bg-white/10 px-3 py-1.5 font-medium text-white/90">
                            {{ __('v:version', ['version' => $document->current_version_no]) }}
                        </span>
                    </div>
                </div>

                <div class="flex items-start gap-4 shrink-0">
                    @if ($currentVersion && auth()->user()?->can('admin.documents.versions.download'))
                        <a href="{{ route('admin.documents.versions.download', $currentVersion) }}"
                           class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-3 text-sm font-semibold text-[#0F172A] shadow-lg hover:bg-[#F8FAFC] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            {{ __('Download') }}
                        </a>
                        <a href="{{ $previewUrl }}" target="_blank"
                           class="inline-flex items-center gap-2 rounded-full border border-white/15 px-5 py-3 text-sm font-medium text-white hover:bg-white/10 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            {{ __('Preview') }}
                        </a>
                    @endif
                    @can('admin.documents.update')
                        <a href="{{ route('admin.documents.edit', $document) }}"
                           class="inline-flex items-center gap-2 rounded-full border border-white/15 px-5 py-3 text-sm font-medium text-white hover:bg-white/10 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            {{ __('Edit') }}
                        </a>
                    @endcan
                    @can('admin.documents.archive')
                        <form action="{{ route('admin.documents.archive', $document) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-full {{ $document->archived_at ? 'bg-[#F5F3FF] text-[#6D28D9]' : 'bg-[#FFFBEB] text-[#B45309]' }} px-5 py-3 text-sm font-medium transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                                </svg>
                                {{ $document->archived_at ? __('Restore') : __('Archive') }}
                            </button>
                        </form>
                    @endcan
                </div>
            </div>
        </section>

        {{-- Stats Cards --}}
        <section class="grid grid-cols-12 gap-4">
            <div class="col-span-12 md:col-span-6 xl:col-span-3 rounded-[24px] border border-[#E2E6EA] bg-white p-5 shadow-[0_16px_40px_rgba(15,23,42,0.04)]">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#8D9BAD]">{{ __('Current version') }}</p>
                        <p class="mt-3 text-3xl font-bold text-[#0F1B2D]">{{ __('v:version', ['version' => $document->current_version_no]) }}</p>
                        <p class="mt-2 text-sm text-[#64748B]">{{ $currentVersion?->uploaded_at?->format('d M Y, h:i A') ?? __('Awaiting first upload') }}</p>
                    </div>
                    <span class="rounded-xl bg-[#FFF7E8] p-2.5 text-[#B45309]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </span>
                </div>
            </div>
            <div class="col-span-12 md:col-span-6 xl:col-span-3 rounded-[24px] border border-[#E2E6EA] bg-white p-5 shadow-[0_16px_40px_rgba(15,23,42,0.04)]">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#8D9BAD]">{{ __('Version history') }}</p>
                        <p class="mt-3 text-3xl font-bold text-[#0F1B2D]">{{ number_format($document->versions_count) }}</p>
                        <p class="mt-2 text-sm text-[#64748B]">{{ __('Immutable revisions stored for audit and rollback reference.') }}</p>
                    </div>
                    <span class="rounded-xl bg-[#EFF6FF] p-2.5 text-[#2563EB]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                    </span>
                </div>
            </div>
            <div class="col-span-12 md:col-span-6 xl:col-span-3 rounded-[24px] border border-[#E2E6EA] bg-white p-5 shadow-[0_16px_40px_rgba(15,23,42,0.04)]">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#8D9BAD]">{{ __('Access log entries') }}</p>
                        <p class="mt-3 text-3xl font-bold text-[#0F1B2D]">{{ number_format($accessLogCount) }}</p>
                        <p class="mt-2 text-sm text-[#64748B]">{{ __('Secure downloads tracked with actor, IP, and browser details.') }}</p>
                    </div>
                    <span class="rounded-xl bg-[#F0FDF4] p-2.5 text-[#15803D]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </span>
                </div>
            </div>
            <div class="col-span-12 md:col-span-6 xl:col-span-3 rounded-[24px] border border-[#E2E6EA] bg-white p-5 shadow-[0_16px_40px_rgba(15,23,42,0.04)]">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#8D9BAD]">{{ __('Current file size') }}</p>
                        <p class="mt-3 text-3xl font-bold text-[#0F1B2D]">{{ $fileSizeKb ? $fileSizeKb.' KB' : '—' }}</p>
                        <p class="mt-2 text-sm text-[#64748B]">{{ $currentVersion?->mime_type ?? __('No active file metadata available.') }}</p>
                    </div>
                    <span class="rounded-xl bg-[#FEF2F2] p-2.5 text-[#DC2626]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </span>
                </div>
            </div>
        </section>

        {{-- File Preview --}}
        @if ($currentVersion && $isPreviewable)
            <section class="rounded-[28px] border border-[#E2E6EA] bg-white overflow-hidden">
                <div class="border-b border-[#E2E6EA] px-6 py-5 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-[#0F1B2D]">{{ __('File Preview') }}</h2>
                        <p class="mt-1 text-sm text-[#8D9BAD]">{{ $currentVersion->original_name }}</p>
                    </div>
                    <a href="{{ $previewUrl }}" target="_blank"
                       class="inline-flex items-center gap-2 rounded-full border border-[#E2E8F0] px-4 py-2 text-sm font-medium text-[#475467] hover:bg-[#F8FAFC]">
                        {{ __('Open in new tab') }}
                    </a>
                </div>
                <div class="bg-[#F8FAFC]">
                    @if (str_starts_with($currentVersion->mime_type, 'image/'))
                        <img src="{{ $previewUrl }}"
                             alt="{{ $currentVersion->original_name }}"
                             class="mx-auto max-h-[500px] w-auto object-contain p-4"
                             loading="lazy" />
                    @elseif ($currentVersion->mime_type === 'application/pdf')
                        <iframe src="{{ $previewUrl }}"
                                class="w-full h-[500px]"
                                frameborder="0"></iframe>
                    @else
                        <iframe src="{{ $previewUrl }}"
                                class="w-full h-[400px]"
                                frameborder="0"></iframe>
                    @endif
                </div>
            </section>
        @endif

        {{-- Main Content --}}
        <div class="grid grid-cols-12 gap-6">
            {{-- Left Column --}}
            <div class="col-span-12 xl:col-span-7 space-y-6">
                {{-- Repository Snapshot --}}
                <div class="rounded-[28px] border border-[#E2E6EA] bg-white p-6">
                    <div class="flex items-start justify-between gap-4 flex-wrap">
                        <div>
                            <h2 class="text-lg font-bold text-[#0F1B2D]">{{ __('Repository Snapshot') }}</h2>
                            <p class="mt-1 text-sm text-[#8D9BAD]">{{ __('Quick context for where this document lives, who touched it, and how it should be handled.') }}</p>
                        </div>
                        <span class="inline-flex items-center rounded-full bg-[#F8FAFC] px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-[#64748B]">
                            {{ $document->site?->project?->project_name ?? __('No project linked') }}
                        </span>
                    </div>

                    <div class="mt-5 grid grid-cols-12 gap-4 text-sm">
                        <div class="col-span-12 md:col-span-6 rounded-2xl border border-[#EEF2F6] bg-[#F8FAFC] p-4">
                            <p class="text-xs uppercase tracking-[0.16em] text-[#8D9BAD]">{{ __('Site') }}</p>
                            <p class="mt-2 font-semibold text-[#0F1B2D]">{{ $document->site?->site_name ?? '—' }}</p>
                            <p class="mt-1 text-[#64748B]">{{ $document->site?->site_code ?? __('No site code') }}</p>
                        </div>
                        <div class="col-span-12 md:col-span-6 rounded-2xl border border-[#EEF2F6] bg-[#F8FAFC] p-4">
                            <p class="text-xs uppercase tracking-[0.16em] text-[#8D9BAD]">{{ __('Folder path') }}</p>
                            <p class="mt-2 break-all font-semibold text-[#0F1B2D]">{{ $document->folder?->path ?: __('Root Folder') }}</p>
                            <p class="mt-1 text-[#64748B]">{{ $document->folder?->parent?->name ? __('Child of :name', ['name' => $document->folder->parent->name]) : __('Top-level placement') }}</p>
                        </div>
                        <div class="col-span-12 md:col-span-6 rounded-2xl border border-[#EEF2F6] bg-[#F8FAFC] p-4">
                            <p class="text-xs uppercase tracking-[0.16em] text-[#8D9BAD]">{{ __('Created by') }}</p>
                            <p class="mt-2 font-semibold text-[#0F1B2D]">{{ $document->creator?->name ?? __('System') }}</p>
                            <p class="mt-1 text-[#64748B]">{{ $document->created_at?->format('d M Y, h:i A') ?? '—' }}</p>
                        </div>
                        <div class="col-span-12 md:col-span-6 rounded-2xl border border-[#EEF2F6] bg-[#F8FAFC] p-4">
                            <p class="text-xs uppercase tracking-[0.16em] text-[#8D9BAD]">{{ __('Last updated') }}</p>
                            <p class="mt-2 font-semibold text-[#0F1B2D]">{{ $document->updater?->name ?? __('System') }}</p>
                            <p class="mt-1 text-[#64748B]">{{ $document->updated_at?->format('d M Y, h:i A') ?? '—' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Upload Replacement Version --}}
                @can('admin.documents.versions.store')
                    <div class="overflow-hidden rounded-[28px] border border-[#E2E6EA] bg-white">
                        <div class="border-b border-[#EEF2F6] px-6 py-5">
                            <h2 class="text-lg font-bold text-[#0F1B2D]">{{ __('Upload Replacement Version') }}</h2>
                            <p class="mt-1 text-sm text-[#8D9BAD]">{{ __('Every replacement creates a new immutable version and preserves older files for traceability.') }}</p>
                        </div>

                        <div class="p-6">
                            @if ($document->is_locked)
                                <div class="rounded-[24px] border border-[#FDE68A] bg-[#FFFBEB] px-5 py-5 text-sm text-[#B45309]">
                                    {{ __('This document is locked. Open the edit page if a new approved revision requires the lock to be removed first.') }}
                                </div>
                            @elseif ($document->archived_at)
                                <div class="rounded-[24px] border border-[#FDE68A] bg-[#FFFBEB] px-5 py-5 text-sm text-[#B45309]">
                                    {{ __('This document is archived. Restore the document if a new approved revision requires the archive to be removed first.') }}
                                </div>
                            @else
                                <form action="{{ route('admin.documents.versions.store', $document) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                                    @csrf

                                    @include('admin.document.partials.file-dropzone', [
                                        'name' => 'file',
                                        'inputId' => 'replacement_file',
                                        'label' => __('Replacement file'),
                                        'required' => true,
                                        'headline' => __('Drop the next revision here to create a new version'),
                                        'description' => __('The previous file remains available in history. Use change notes to explain what changed and why this version was issued.'),
                                        'helper' => __('Version upload is immutable and access-controlled'),
                                    ])

                                    <x-form.textarea name="change_notes" :label="__('Change Notes')" :value="old('change_notes')" :placeholder="__('Describe what changed in this version, what triggered the update, and any approval or issue reference.')" col="col-span-12" :rows="4" />

                                    <div class="flex justify-end">
                                        <button type="submit" class="inline-flex items-center rounded-full bg-[#FF6A00] px-6 py-3 text-sm font-semibold text-[#0F1B2D] shadow-[0_16px_35px_rgba(251,191,36,0.28)] hover:bg-[#F59E0B]">
                                            {{ __('Upload New Version') }}
                                        </button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    </div>
                @endcan

            </div>

            {{-- Right Column --}}
            <div class="col-span-12 xl:col-span-5 space-y-6">
                {{-- Current File Details --}}
                <div class="rounded-[28px] border border-[#E2E6EA] bg-white p-6">
                    <h2 class="text-lg font-bold text-[#0F1B2D]">{{ __('Current File Details') }}</h2>
                    <div class="mt-5 space-y-4 text-sm">
                        <div class="flex items-center justify-between rounded-2xl border border-[#EEF2F6] bg-[#F8FAFC] px-4 py-3">
                            <span class="text-[#8D9BAD]">{{ __('Category') }}</span>
                            <span class="font-medium text-[#0F1B2D]">{{ $document->category?->name ?? '—' }}</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl border border-[#EEF2F6] bg-[#F8FAFC] px-4 py-3">
                            <span class="text-[#8D9BAD]">{{ __('Visibility') }}</span>
                            <span class="font-medium text-[#0F1B2D]">{{ $visibilityLabel }}</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl border border-[#EEF2F6] bg-[#F8FAFC] px-4 py-3">
                            <span class="text-[#8D9BAD]">{{ __('Current Version') }}</span>
                            <span class="font-medium text-[#0F1B2D]">{{ __('v:version', ['version' => $document->current_version_no]) }}</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl border border-[#EEF2F6] bg-[#F8FAFC] px-4 py-3">
                            <span class="text-[#8D9BAD]">{{ __('Archive State') }}</span>
                            <span class="font-medium text-[#0F1B2D]">{{ $document->archived_at ? __('Archived') : __('Live') }}</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl border border-[#EEF2F6] bg-[#F8FAFC] px-4 py-3">
                            <span class="text-[#8D9BAD]">{{ __('Created By') }}</span>
                            <span class="font-medium text-[#0F1B2D]">{{ $document->creator?->name ?? __('System') }}</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl border border-[#EEF2F6] bg-[#F8FAFC] px-4 py-3">
                            <span class="text-[#8D9BAD]">{{ __('Last Updated By') }}</span>
                            <span class="font-medium text-[#0F1B2D]">{{ $document->updater?->name ?? __('System') }}</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl border border-[#EEF2F6] bg-[#F8FAFC] px-4 py-3">
                            <span class="text-[#8D9BAD]">{{ __('Filename') }}</span>
                            <span class="break-all font-medium text-[#0F1B2D] text-right max-w-[60%]">{{ $currentVersion?->original_name ?? '—' }}</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl border border-[#EEF2F6] bg-[#F8FAFC] px-4 py-3">
                            <span class="text-[#8D9BAD]">{{ __('Extension') }}</span>
                            <span class="font-medium text-[#0F1B2D]">{{ $currentVersion?->file_extension ? strtoupper($currentVersion->file_extension) : '—' }}</span>
                        </div>
                        @if ($currentVersion?->checksum_sha256)
                            <div class="rounded-2xl border border-[#EEF2F6] bg-[#F8FAFC] px-4 py-3">
                                <div class="flex items-start justify-between">
                                    <span class="text-[#8D9BAD] shrink-0">{{ __('Checksum') }}</span>
                                    <span class="break-all font-mono text-xs text-[#0F1B2D] text-right ml-4">{{ $currentVersion->checksum_sha256 }}</span>
                                </div>
                            </div>
                        @endif
                        <div class="flex items-center justify-between rounded-2xl border border-[#EEF2F6] bg-[#F8FAFC] px-4 py-3">
                            <span class="text-[#8D9BAD]">{{ __('Uploaded By') }}</span>
                            <span class="font-medium text-[#0F1B2D]">{{ $currentVersion?->uploader?->name ?? __('System') }}</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl border border-[#EEF2F6] bg-[#F8FAFC] px-4 py-3">
                            <span class="text-[#8D9BAD]">{{ __('File Size') }}</span>
                            <span class="font-medium text-[#0F1B2D]">{{ $currentVersion ? number_format($currentVersion->file_size / 1024, 1) . ' KB' : '—' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Description & Handling --}}
                <div class="rounded-[28px] border border-[#E2E6EA] bg-white p-6">
                    <h2 class="text-lg font-bold text-[#0F1B2D]">{{ __('Description & Handling') }}</h2>
                    <p class="mt-4 text-sm leading-7 text-[#475467]">
                        {{ $document->description ?: __('No additional description was provided for this record. Use metadata, version notes, and access logs to track operational context.') }}
                    </p>

                    <div class="mt-5 rounded-2xl border border-[#EEF2F6] bg-[#F8FAFC] p-4 text-sm text-[#64748B] flex items-start gap-3">
                        <svg class="w-5 h-5 shrink-0 mt-0.5 text-[#8D9BAD]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ __('This repository preserves every uploaded revision. Replacing a file never overwrites prior evidence, and every secure download remains visible in the access log.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabs: Version History & Access Logs --}}
        <div class="tab-wrapper overflow-hidden rounded-[28px] border border-[#E2E6EA] bg-white">
            <div class="border-b border-[#E2E6EA]">
                <div class="tab-btn flex" role="tablist">
                    @can('admin.documents.versions.table')
                        <button data-tab="tab-versions" class="custom__active px-6 py-4 text-sm font-semibold transition-colors border-b-2 border-[#0F172A] text-[#0F172A]" role="tab">
                            {{ __('Version History') }}
                        </button>
                    @endcan
                    @can('admin.documents.access-logs.table')
                        <button data-tab="tab-access-logs" class="px-6 py-4 text-sm font-semibold transition-colors text-[#8D9BAD] hover:text-[#475467]" role="tab">
                            {{ __('Access Logs') }}
                        </button>
                    @endcan
                </div>
            </div>

            @can('admin.documents.versions.table')
                <div id="tab-versions" class="tab-content overflow-x-auto">
                    {{ $versionsTable->table(['class' => 'w-full min-w-[900px]', 'id' => 'DocumentVersionsTable']) }}
                </div>
            @endcan

            @can('admin.documents.access-logs.table')
                <div id="tab-access-logs" class="tab-content overflow-x-auto hidden">
                    {{ $accessLogsTable->table(['class' => 'w-full min-w-[820px]', 'id' => 'DocumentAccessLogsTable']) }}
                </div>
            @endcan
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tabWrapper = document.querySelector('.tab-wrapper');
            if (!tabWrapper) return;

            const tabButtons = tabWrapper.querySelectorAll('.tab-btn button');
            tabButtons.forEach(btn => {
                btn.addEventListener('click', function () {
                    setTimeout(() => {
                        const versionsTable = window.LaravelDataTables?.['DocumentVersionsTable'];
                        const accessLogsTable = window.LaravelDataTables?.['DocumentAccessLogsTable'];
                        if (versionsTable) versionsTable.columns.adjust().responsive.recalc();
                        if (accessLogsTable) accessLogsTable.columns.adjust().responsive.recalc();
                    }, 100);
                });
            });
        });
    </script>
    {{ $versionsTableScripts }}
    {{ $accessLogsTableScripts }}
@endpush
