@extends('admin.layouts.master')

@section('title', __('Media Library'))

@push('breadcrumb')
    <x-breadcrumb :items="[]" current="{{ __('Media Library') }}" />
@endpush

@section('content')
<div class="page__body space-y-6 p-6">

    {{-- Header --}}
    <div class="rounded-[28px] border border-[#E2E6EA] bg-white p-6 lg:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full bg-blue-50 border border-blue-200 px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-blue-700">
                    <i class="fa-solid fa-photo-film"></i>
                    <span>{{ __('Centralized File Store') }}</span>
                </div>
                <h1 class="mt-3 text-2xl font-bold text-[#0F1B2D]">{{ __('Media Library') }}</h1>
                <p class="mt-1 text-sm text-[#8D9BAD]">{{ __('Upload files, manage folders and categories, and browse all module attachments.') }}</p>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="text-right">
                    <p id="totalFilesCount" class="text-2xl font-bold text-[#0F1B2D]">—</p>
                    <p class="text-xs text-[#8D9BAD] uppercase tracking-wide">{{ __('Total Files') }}</p>
                </div>
                @can('admin.media-library.store')
                <button
                    onclick="document.getElementById('upload-panel').classList.toggle('hidden')"
                    class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-blue-700 transition">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    {{ __('Upload File') }}
                </button>
                @endcan
            </div>
        </div>
    </div>

    {{-- Upload Panel (collapsible) --}}
    @can('admin.media-library.store')
    <div id="upload-panel" class="hidden rounded-[20px] border border-dashed border-blue-300 bg-blue-50/20 p-6">
        <h2 class="text-base font-bold text-[#0F1B2D] mb-4">{{ __('Upload New File') }}</h2>
        <form action="{{ route('admin.media-library.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-12 gap-4">
                <div class="col-span-12 md:col-span-6">
                    <label class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Files') }} <span class="text-red-500">*</span></label>
                    <input type="file" name="files[]" multiple required accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx"
                        class="w-full rounded-[14px] border border-[#E2E6EA] bg-white px-4 py-3 text-sm text-[#0D1828] file:mr-4 file:rounded-full file:border-0 file:bg-blue-600 file:hover:bg-blue-700 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white rounded-lg focus:border-blue-500 focus:outline-none @error('files') border-red-500 @enderror @error('files.*') border-red-500 @enderror">
                    <x-input-error :messages="$errors->get('files')" class="mt-1"/>
                    <x-input-error :messages="$errors->get('files.*')" class="mt-1"/>
                    <p class="text-xs text-[#8D9BAD] mt-1">{{ __('JPG, PNG, PDF, DOC, XLS — max 10 MB each') }}</p>
                </div>

                <div class="col-span-12 md:col-span-6">
                    <label class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Site') }} <span class="text-red-500">*</span></label>
                    <select name="site_id" required class="w-full rounded-[12px] border border-[#E2E6EA] bg-white px-4 py-2.5 text-sm text-[#0D1828] focus:border-blue-500 focus:outline-none @error('site_id') border-red-500 @enderror">
                        <option value="">{{ __('Select site') }}</option>
                        @foreach ($sites as $site)
                            <option value="{{ $site->id }}" {{ old('site_id') == $site->id ? 'selected' : '' }}>{{ $site->site_name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('site_id')" class="mt-1"/>
                </div>

                <div class="col-span-12 md:col-span-4">
                    <label class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Folder') }}</label>
                    <select name="folder_id" class="w-full rounded-[12px] border border-[#E2E6EA] bg-white px-4 py-2.5 text-sm text-[#0D1828] focus:border-blue-500 focus:outline-none">
                        <option value="">{{ __('No folder') }}</option>
                        @foreach ($folders as $folder)
                            <optgroup label="{{ $folder->name }}">
                                <option value="{{ $folder->id }}" {{ old('folder_id') == $folder->id ? 'selected' : '' }}>
                                    {{ $folder->name }}
                                </option>
                                @foreach ($folder->children->where('deleted_at', null) as $child)
                                    <option value="{{ $child->id }}" {{ old('folder_id') == $child->id ? 'selected' : '' }}>
                                        &nbsp;&nbsp;— {{ $child->name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('folder_id')" class="mt-1"/>
                </div>

                <div class="col-span-12 md:col-span-4">
                    <label class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Category') }} <span class="text-red-500">*</span></label>
                    <select name="category_id" required class="w-full rounded-[12px] border border-[#E2E6EA] bg-white px-4 py-2.5 text-sm text-[#0D1828] focus:border-blue-500 focus:outline-none @error('category_id') border-red-500 @enderror">
                        <option value="">{{ __('Select category') }}</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (string) old('category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('category_id')" class="mt-1"/>
                </div>

                <div class="col-span-12 md:col-span-6">
                    <label class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Purpose') }} <span class="text-red-500">*</span></label>
                    <input type="text" name="purpose" value="{{ old('purpose') }}" required maxlength="120"
                        placeholder="{{ __('e.g. Site handover, invoice scan') }}"
                        class="w-full rounded-[12px] border border-[#E2E6EA] bg-white px-4 py-2.5 text-sm text-[#0D1828] focus:border-blue-500 focus:outline-none @error('purpose') border-red-500 @enderror">
                    <x-input-error :messages="$errors->get('purpose')" class="mt-1"/>
                </div>

                <div class="col-span-12 md:col-span-6">
                    <label class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Notes') }}</label>
                    <input type="text" name="notes" value="{{ old('notes') }}" maxlength="500"
                        placeholder="{{ __('Optional internal notes') }}"
                        class="w-full rounded-[12px] border border-[#E2E6EA] bg-white px-4 py-2.5 text-sm text-[#0D1828] focus:border-blue-500 focus:outline-none">
                </div>
            </div>
            <div class="mt-4 flex items-center justify-end gap-3">
                <button type="button" onclick="document.getElementById('upload-panel').classList.add('hidden')"
                    class="rounded-full border border-[#E2E6EA] px-5 py-2.5 text-sm font-semibold text-[#475467] hover:bg-[#F8FAFC] transition">
                    {{ __('Cancel') }}
                </button>
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-blue-700 transition">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    {{ __('Upload') }}
                </button>
            </div>
        </form>
    </div>
    @endcan

    <div class="grid grid-cols-12 gap-6">

        {{-- Left sidebar: Folders + Categories --}}
        <div class="col-span-12 lg:col-span-3 space-y-4">

            {{-- Folder Tree --}}
            <div class="rounded-[20px] border border-[#E2E6EA] bg-white overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-[#F1F5F9]">
                    <h3 class="text-sm font-bold text-[#0F1B2D]"><i class="fa-solid fa-folder-tree mr-2 text-blue-600"></i>{{ __('Folders') }}</h3>
                    @can('admin.media-library.folders.store')
                <button onclick="document.getElementById('add-folder-modal').classList.remove('hidden')"
                        class="text-xs text-blue-600 hover:underline font-semibold">+ {{ __('New') }}</button>
                @endcan
                </div>
                <div class="p-3 space-y-1">
                    <a href="{{ route('admin.media-library.index', array_filter(['site' => $filters['site'], 'category' => $filters['category'], 'search' => $filters['search']])) }}"
                        class="flex items-center gap-2 rounded-[10px] px-3 py-2 text-sm font-medium transition {{ !$filters['folder'] ? 'bg-blue-50 text-blue-700' : 'text-[#475467] hover:bg-[#F8FAFC]' }}">
                        <i class="fa-solid fa-layer-group text-xs"></i> {{ __('All Files') }}
                    </a>
                    @foreach ($folders as $folder)
                        @php
                            $children = $folder->children->where('deleted_at', null);
                            $hasChildren = $children->isNotEmpty();
                            $childActive = $hasChildren && $children->contains(fn ($c) => (string) $filters['folder'] === (string) $c->id);
                        @endphp
                        <div>
                            <div class="flex items-center justify-between rounded-[10px] px-1 py-0.5 text-sm font-medium transition {{ (string)$filters['folder'] === (string)$folder->id ? 'bg-blue-50 text-blue-700' : 'text-[#475467] hover:bg-[#F8FAFC]' }}">
                                @if ($hasChildren)
                                    <button type="button"
                                        onclick="document.getElementById('folder-children-{{ $folder->id }}').classList.toggle('hidden'); this.querySelector('i').classList.toggle('rotate-90')"
                                        class="flex items-center justify-center w-6 h-6 shrink-0 text-[#8D9BAD] hover:text-[#0F1B2D]">
                                        <i class="fa-solid fa-chevron-right text-[10px] transition-transform {{ $childActive ? 'rotate-90' : '' }}"></i>
                                    </button>
                                @else
                                    <span class="w-6 h-6 shrink-0"></span>
                                @endif
                                <a href="{{ route('admin.media-library.index', array_filter(['folder' => $folder->id, 'site' => $filters['site'], 'category' => $filters['category'], 'search' => $filters['search']])) }}"
                                    class="flex-1 min-w-0 flex items-center justify-between gap-2 px-2 py-2">
                                    <span class="flex items-center gap-2 min-w-0">
                                        <i class="fa-solid fa-folder text-xs {{ $folder->system ? 'text-[#F59E0B]' : 'text-[#94A3B8]' }}"></i>
                                        <span class="truncate">{{ $folder->name }}</span>
                                    </span>
                                </a>
                                @if (!$folder->system)
                                    @can('admin.media-library.folders.destroy')
                                    <form action="{{ route('admin.media-library.folders.destroy', $folder) }}" method="POST" class="inline shrink-0" onsubmit="return confirm('{{ __('Delete this folder?') }}')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-[#EF4444] hover:text-red-700 text-xs px-1"><i class="fa-regular fa-trash-can"></i></button>
                                    </form>
                                    @endcan
                                @endif
                            </div>
                            @if ($hasChildren)
                                <div id="folder-children-{{ $folder->id }}" class="{{ $childActive ? '' : 'hidden' }}">
                                    @foreach ($children as $child)
                                        <a href="{{ route('admin.media-library.index', array_filter(['folder' => $child->id, 'site' => $filters['site'], 'category' => $filters['category'], 'search' => $filters['search']])) }}"
                                            class="flex items-center justify-between rounded-[10px] pl-9 pr-3 py-1.5 text-xs font-medium transition {{ (string)$filters['folder'] === (string)$child->id ? 'bg-blue-50 text-blue-700' : 'text-[#8D9BAD] hover:bg-[#F8FAFC]' }}">
                                            <span class="flex items-center gap-2 min-w-0">
                                                <i class="fa-regular fa-folder text-[10px] {{ $child->system ? 'text-[#F59E0B]' : 'text-[#94A3B8]' }}"></i>
                                                <span class="truncate">{{ $child->name }}</span>
                                            </span>
                                            @if (!$child->system)
                                                @can('admin.media-library.folders.destroy')
                                                <form action="{{ route('admin.media-library.folders.destroy', $child) }}" method="POST" class="inline shrink-0" onsubmit="return confirm('{{ __('Delete this folder?') }}')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-[#EF4444] hover:text-red-700"><i class="fa-regular fa-trash-can"></i></button>
                                                </form>
                                                @endcan
                                            @endif
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Categories --}}
            <div class="rounded-[20px] border border-[#E2E6EA] bg-white overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-[#F1F5F9]">
                    <h3 class="text-sm font-bold text-[#0F1B2D]"><i class="fa-solid fa-tags mr-2 text-blue-600"></i>{{ __('Categories') }}</h3>
                    @can('admin.media-library.categories.store')
                    <button onclick="document.getElementById('add-category-modal').classList.remove('hidden')"
                        class="text-xs text-blue-600 hover:underline font-semibold">+ {{ __('New') }}</button>
                    @endcan
                </div>
                <div class="p-3 space-y-1">
                    @foreach ($categories as $cat)
                        <div class="flex items-center justify-between rounded-[10px] px-3 py-2 group hover:bg-[#F8FAFC]">
                            <a href="{{ route('admin.media-library.index', array_filter(['category' => $cat->id, 'site' => $filters['site'], 'folder' => $filters['folder'], 'search' => $filters['search']])) }}"
                                class="text-sm font-medium {{ (string) $filters['category'] === (string) $cat->id ? 'text-blue-700' : 'text-[#475467]' }} flex-1 min-w-0 truncate">
                                {{ $cat->name }}
                                @if ($cat->system)
                                    <span class="ml-1 text-[10px] text-[#94A3B8]">{{ __('system') }}</span>
                                @endif
                            </a>
                            @if (!$cat->system)
                                @can('admin.media-library.categories.destroy')
                                <form action="{{ route('admin.media-library.categories.destroy', $cat) }}" method="POST" class="ml-2 opacity-0 group-hover:opacity-100 transition" onsubmit="return confirm('{{ __('Delete this category?') }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-[#EF4444] hover:text-red-700 text-xs"><i class="fa-regular fa-trash-can"></i></button>
                                </form>
                                @endcan
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Main area: filters + file grid --}}
        <div class="col-span-12 lg:col-span-9 space-y-4">

            {{-- Filters --}}
            <form id="mediaFilterForm" method="GET" action="{{ route('admin.media-library.index') }}" class="rounded-[20px] border border-[#E2E6EA] bg-white p-5">
                @if ($filters['folder'])
                    <input type="hidden" name="folder" value="{{ $filters['folder'] }}">
                @endif
                <div class="grid grid-cols-12 gap-4">
                    <div class="col-span-12 md:col-span-4">
                        <label class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Site') }}</label>
                        <select name="site" class="w-full rounded-[12px] border border-[#E2E6EA] bg-white px-4 py-2.5 text-sm text-[#0D1828] focus:border-blue-500 focus:outline-none">
                            <option value="">{{ __('All Sites') }}</option>
                            @foreach ($sites as $site)
                                <option value="{{ $site->id }}" {{ (string) $filters['site'] === (string) $site->id ? 'selected' : '' }}>
                                    {{ $site->site_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-span-12 md:col-span-3">
                        <label class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Category') }}</label>
                        <select name="category" class="w-full rounded-[12px] border border-[#E2E6EA] bg-white px-4 py-2.5 text-sm text-[#0D1828] focus:border-blue-500 focus:outline-none">
                            <option value="">{{ __('All Categories') }}</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (string) $filters['category'] === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-span-12 md:col-span-4">
                        <label class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Search') }}</label>
                        <input type="text" name="search" value="{{ $filters['search'] }}"
                            placeholder="{{ __('File name or purpose…') }}"
                            class="w-full rounded-[12px] border border-[#E2E6EA] bg-white px-4 py-2.5 text-sm text-[#0D1828] focus:border-blue-500 focus:outline-none">
                    </div>

                    <div class="col-span-12 md:col-span-1 flex items-end">
                        <button type="submit" class="w-full inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 shadow-xs transition">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </div>

                @if ($filters['site'] || $filters['category'] || $filters['search'])
                    <div class="mt-3">
                        <a href="{{ route('admin.media-library.index', $filters['folder'] ? ['folder' => $filters['folder']] : []) }}" class="text-xs text-[#8D9BAD] hover:text-blue-600 underline">
                            {{ __('Clear filters') }}
                        </a>
                    </div>
                @endif
            </form>

            {{-- File Grid (DataTable, rendered as cards) --}}
            <div class="dashboard-table-shell rounded-[20px] border border-[#E2E6EA] bg-white p-5 overflow-hidden">
                {{ $dataTable->table(['id' => 'AttachmentTable', 'class' => 'dt-card-table']) }}
            </div>
        </div>
    </div>

</div>

{{-- Add Folder Modal --}}
<div id="add-folder-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 px-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-base font-bold text-[#0F1B2D]">{{ __('Create Folder') }}</h3>
            <button onclick="document.getElementById('add-folder-modal').classList.add('hidden')" class="text-[#8D9BAD] hover:text-[#0F1B2D]">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        <form action="{{ route('admin.media-library.folders.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Folder Name') }} <span class="text-red-500">*</span></label>
                <input type="text" name="name" required maxlength="220" placeholder="{{ __('e.g. Contracts') }}"
                    class="w-full rounded-[12px] border border-[#E2E6EA] bg-white px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Parent Folder') }}</label>
                <select name="parent_id" class="w-full rounded-[12px] border border-[#E2E6EA] bg-white px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
                    <option value="">{{ __('No parent (top level)') }}</option>
                    @foreach ($folders as $folder)
                        <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Description') }}</label>
                <textarea name="description" rows="2" maxlength="500"
                    class="w-full rounded-[12px] border border-[#E2E6EA] bg-white px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none"></textarea>
            </div>
            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="document.getElementById('add-folder-modal').classList.add('hidden')"
                    class="rounded-full border border-[#E2E6EA] px-5 py-2 text-sm font-semibold text-[#475467] hover:bg-[#F8FAFC]">
                    {{ __('Cancel') }}
                </button>
                <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-700 shadow-xs">
                    {{ __('Create Folder') }}
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Add Category Modal --}}
<div id="add-category-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 px-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-base font-bold text-[#0F1B2D]">{{ __('Create Category') }}</h3>
            <button onclick="document.getElementById('add-category-modal').classList.add('hidden')" class="text-[#8D9BAD] hover:text-[#0F1B2D]">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        <form action="{{ route('admin.media-library.categories.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Category Name') }} <span class="text-red-500">*</span></label>
                <input type="text" name="name" required maxlength="150" placeholder="{{ __('e.g. Safety Documents') }}"
                    class="w-full rounded-[12px] border border-[#E2E6EA] bg-white px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Code') }} <span class="text-red-500">*</span></label>
                <input type="text" name="code" required maxlength="80" placeholder="{{ __('e.g. safety-documents') }}"
                    class="w-full rounded-[12px] border border-[#E2E6EA] bg-white px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none">
                <p class="text-xs text-[#8D9BAD] mt-1">{{ __('Lowercase, hyphen-separated. Used as internal key.') }}</p>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Description') }}</label>
                <textarea name="description" rows="2" maxlength="500"
                    class="w-full rounded-[12px] border border-[#E2E6EA] bg-white px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none"></textarea>
            </div>
            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="button" onclick="document.getElementById('add-category-modal').classList.add('hidden')"
                    class="rounded-full border border-[#E2E6EA] px-5 py-2 text-sm font-semibold text-[#475467] hover:bg-[#F8FAFC]">
                    {{ __('Cancel') }}
                </button>
                <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-700 shadow-xs">
                    {{ __('Create Category') }}
                </button>
            </div>
        </form>
    </div>
</div>

@if(session('success') || old('_token'))
    <script>
        // Auto-open upload panel if there was a validation error on upload
        @if($errors->has('files') || $errors->has('files.*') || $errors->has('site_id') || $errors->has('category_id') || $errors->has('purpose'))
            document.getElementById('upload-panel').classList.remove('hidden');
        @endif
    </script>
@endif
@endsection

@push('styles')
    <style>
        #AttachmentTable.dt-card-table { border: 0; width: 100% !important; }
        #AttachmentTable.dt-card-table thead { display: none; }
        #AttachmentTable.dt-card-table tbody {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1rem;
        }
        #AttachmentTable.dt-card-table tbody tr { display: contents; }
        #AttachmentTable.dt-card-table tbody tr.odd,
        #AttachmentTable.dt-card-table tbody tr.even { background: transparent; }
        #AttachmentTable.dt-card-table tbody td {
            display: block;
            padding: 0;
            border: 0;
        }
        #AttachmentTable.dt-card-table tbody tr.dataTables_empty {
            grid-column: 1 / -1;
            padding: 4rem 1.5rem;
            text-align: center;
            color: #8D9BAD;
        }
        #AttachmentTable_wrapper .dt-bottom-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 1.25rem;
        }
        #AttachmentTable_wrapper .dt-info { font-size: 0.75rem; color: #8D9BAD; }
        #AttachmentTable_wrapper .dt-pagination .pagination { margin: 0; }
        #AttachmentTable_wrapper .dt-pagination .paginate_button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2rem;
            height: 2rem;
            margin-left: 0.25rem;
            border-radius: 9999px;
            border: 1px solid #E2E6EA;
            font-size: 0.75rem;
            color: #475467;
            cursor: pointer;
        }
        #AttachmentTable_wrapper .dt-pagination .paginate_button.current {
            background: #2563EB;
            border-color: #2563EB;
            color: #fff;
        }
        #AttachmentTable_wrapper .dt-pagination .paginate_button.disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }
        #AttachmentTable_processing { text-align: center; padding: 2rem 0; color: #8D9BAD; }
    </style>
@endpush

@push('scripts')
    <script>
        window.mediaFilters = {
            search:   @json($filters['search']),
            site:     @json($filters['site']),
            category: @json($filters['category']),
            folder:   @json($filters['folder']),
        };
    </script>
    {{ $dataTable->scripts() }}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const table = window.LaravelDataTables['AttachmentTable'];
            const filterForm = document.getElementById('mediaFilterForm');
            const totalEl = document.getElementById('totalFilesCount');

            if (table) {
                table.on('xhr', function () {
                    const json = table.ajax.json();
                    if (json && totalEl) {
                        totalEl.textContent = json.recordsTotal;
                    }
                });
            }

            if (table && filterForm) {
                filterForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const data = new FormData(filterForm);
                    window.mediaFilters = {
                        search:   data.get('search') || '',
                        site:     data.get('site') || '',
                        category: data.get('category') || '',
                        folder:   data.get('folder') || '',
                    };
                    table.ajax.reload();
                });
            }
        });
    </script>
@endpush
