@extends('admin.layouts.master')

@section('title', __('Media Library'))

@push('breadcrumb')
    <x-breadcrumb :items="[]" current="{{ __('Media Library') }}" />
@endpush

@section('content')
    <div class="page__body space-y-6 p-6">

        <div class="grid grid-cols-12 gap-6">

            {{-- Left sidebar: Folders  --}}
            <div class="col-span-12 lg:col-span-4 space-y-4">

                {{-- Folder Tree --}}
                <div class="rounded-[20px] border border-[#E2E6EA] bg-white overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-4 border-b border-[#F1F5F9]">
                        <h3 class="text-sm font-bold text-[#0F1B2D]"><i
                                class="fa-solid fa-folder-tree mr-2 text-[#FF6A00]"></i>{{ __('Folders') }}</h3>
                    </div>
                    <div class="p-3 space-y-1">
                        <a
                            class="flex items-center gap-2 rounded-[10px] px-3 py-2 text-sm font-medium transition {{ !$filters['folder'] ? 'bg-[#FFF7E8] text-[#B45309]' : 'text-[#475467] hover:bg-[#F8FAFC]' }}">
                            <span
                                class="flex h-6 w-6 items-center justify-center rounded-full {{ !$filters['folder'] ? 'bg-[#FFEAD0] text-[#B45309]' : 'bg-[#F1F5F9] text-[#94A3B8]' }}">
                                <i class="fa-solid fa-layer-group text-[10px]"></i>
                            </span>
                            {{ __('All Files') }}
                        </a>
                        @foreach ($folders as $folder)
                            <div>
                                <div
                                    class="flex items-center justify-between rounded-[10px] px-3 py-2 group text-sm font-medium transition {{ (string) $filters['folder'] === (string) $folder->id ? 'bg-[#FFF7E8] text-[#B45309]' : 'text-[#475467] hover:bg-[#F8FAFC]' }}">
                                    <span class="flex items-center gap-2 min-w-0 truncate">
                                        <span
                                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $folder->system ? 'bg-[#FFF3D6] text-[#F59E0B]' : ((string) $filters['folder'] === (string) $folder->id ? 'bg-[#FFEAD0] text-[#B45309]' : 'bg-[#F1F5F9] text-[#94A3B8]') }}">
                                            <i
                                                class="fa-solid {{ (string) $filters['folder'] === (string) $folder->id ? 'fa-folder-open' : 'fa-folder' }} text-[11px]"></i>
                                        </span>
                                        {{ $folder->name }}
                                    </span>
                                    @if (!$folder->system)
                                        <span class="flex items-center gap-2 ml-2 opacity-0 group-hover:opacity-100 transition">
                                            @can('admin.media-library.folders.update')
                                                <button type="button"
                                                    onclick="editFolder({{ $folder->id }}, @js($folder->name), @js($folder->description), {{ $folder->parent_id ?? 'null' }})"
                                                    class="text-[#475467] hover:text-[#FF6A00] text-xs"><i
                                                        class="fa-regular fa-pen-to-square"></i></button>
                                            @endcan
                                            @can('admin.media-library.folders.destroy')
                                                <form id="delete-folder-form-{{ $folder->id }}"
                                                    action="{{ route('admin.media-library.folders.destroy', $folder) }}"
                                                    method="POST" class="inline">
                                                    @csrf @method('DELETE')
                                                    <button type="button"
                                                        onclick="confirmDeleteFolder('delete-folder-form-{{ $folder->id }}', @js($folder->name))"
                                                        class="text-[#EF4444] hover:text-red-700 text-xs"><i
                                                            class="fa-regular fa-trash-can"></i></button>
                                                </form>
                                            @endcan
                                        </span>
                                    @endif
                                </div>
                                @foreach ($folder->children->where('deleted_at', null) as $child)
                                    <div
                                        class="relative flex items-center justify-between rounded-[10px] pl-9 pr-3 py-1.5 ml-4 border-l-2 border-[#F1F5F9] group text-xs font-medium transition {{ (string) $filters['folder'] === (string) $child->id ? 'bg-[#FFF7E8] text-[#B45309]' : 'text-[#8D9BAD] hover:bg-[#F8FAFC]' }}">
                                        <span
                                            class="absolute left-0 top-1/2 h-px w-4 -translate-y-1/2 bg-[#F1F5F9]"></span>
                                        <span class="flex items-center gap-2 min-w-0 truncate">
                                            <span
                                                class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full {{ $child->system ? 'bg-[#FFF3D6] text-[#F59E0B]' : ((string) $filters['folder'] === (string) $child->id ? 'bg-[#FFEAD0] text-[#B45309]' : 'bg-[#F1F5F9] text-[#94A3B8]') }}">
                                                <i
                                                    class="fa-solid {{ (string) $filters['folder'] === (string) $child->id ? 'fa-folder-open' : 'fa-folder' }} text-[9px]"></i>
                                            </span>
                                            {{ $child->name }}
                                        </span>
                                        @if (!$child->system)
                                            <span class="flex items-center gap-2 ml-2 opacity-0 group-hover:opacity-100 transition">
                                                @can('admin.media-library.folders.update')
                                                    <button type="button"
                                                        onclick="editFolder({{ $child->id }}, @js($child->name), @js($child->description), {{ $child->parent_id ?? 'null' }})"
                                                        class="text-[#475467] hover:text-[#FF6A00]"><i
                                                            class="fa-regular fa-pen-to-square"></i></button>
                                                @endcan
                                                @can('admin.media-library.folders.destroy')
                                                    <form id="delete-folder-form-{{ $child->id }}"
                                                        action="{{ route('admin.media-library.folders.destroy', $child) }}"
                                                        method="POST" class="inline">
                                                        @csrf @method('DELETE')
                                                        <button type="button"
                                                            onclick="confirmDeleteFolder('delete-folder-form-{{ $child->id }}', @js($child->name))"
                                                            class="text-[#EF4444] hover:text-red-700"><i
                                                                class="fa-regular fa-trash-can"></i></button>
                                                    </form>
                                                @endcan
                                            </span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Right side: Create / Edit Folder form --}}
            <div class="col-span-12 lg:col-span-8 space-y-4">
                @canany(['admin.media-library.folders.store', 'admin.media-library.folders.update'])
                <div class="rounded-[20px] border border-[#E2E6EA] bg-white overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-4 border-b border-[#F1F5F9]">
                        <h3 id="folder-form-title" class="text-sm font-bold text-[#0F1B2D]"><i
                                class="fa-solid fa-folder-plus mr-2 text-[#FF6A00]"></i>{{ __('Create Folder') }}</h3>
                        <button type="button" id="folder-cancel-edit" onclick="resetFolderForm()"
                            class="hidden items-center gap-1.5 rounded-full border border-[#E2E6EA] px-3 py-1.5 text-xs font-semibold text-[#475467] hover:border-red-200 hover:bg-red-50 hover:text-red-600 transition">
                            <i class="fa-solid fa-xmark text-[10px]"></i>{{ __('Cancel edit') }}</button>
                    </div>
                    <form id="folder-form" action="{{ route('admin.media-library.folders.store') }}" method="POST"
                        class="p-5 space-y-4">
                        @csrf
                        <input type="hidden" name="_method" id="folder-method-field" value="">
                        <div>
                            <label
                                class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Folder Name') }}
                                <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="folder-name-field" required maxlength="220"
                                placeholder="{{ __('e.g. Contracts') }}"
                                class="w-full rounded-[12px] border border-[#E2E6EA] bg-white px-4 py-2.5 text-sm focus:border-[#FF6A00] focus:outline-none">
                        </div>
                        <div>
                            <label
                                class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Parent Folder') }}</label>
                            <select name="parent_id" id="folder-parent-field"
                                class="w-full rounded-[12px] border border-[#E2E6EA] bg-white px-4 py-2.5 text-sm focus:border-[#FF6A00] focus:outline-none">
                                <option value="">{{ __('No parent (top level)') }}</option>
                                @foreach ($folders as $folder)
                                    <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label
                                class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Description') }}</label>
                            <textarea name="description" id="folder-description-field" rows="3" maxlength="500"
                                class="w-full rounded-[12px] border border-[#E2E6EA] bg-white px-4 py-2.5 text-sm focus:border-[#FF6A00] focus:outline-none"></textarea>
                        </div>
                        <div class="flex items-center justify-end gap-3 pt-2">
                            <button type="submit" id="folder-submit-btn"
                                class="rounded-full bg-[#FF6A00] px-5 py-2 text-sm font-semibold text-[#0F1B2D] hover:bg-[#F59E0B]">
                                {{ __('Create Folder') }}
                            </button>
                        </div>
                    </form>
                </div>
                @endcanany
            </div>

        </div>

    </div>

    <script>
        const folderForm = document.getElementById('folder-form');
        const folderFormTitle = document.getElementById('folder-form-title');
        const folderSubmitBtn = document.getElementById('folder-submit-btn');
        const folderCancelEdit = document.getElementById('folder-cancel-edit');
        const folderMethodField = document.getElementById('folder-method-field');
        const folderNameField = document.getElementById('folder-name-field');
        const folderDescriptionField = document.getElementById('folder-description-field');
        const folderParentField = document.getElementById('folder-parent-field');
        const folderCreateAction = @json(route('admin.media-library.folders.store'));
        const folderUpdateActionTemplate = @json(route('admin.media-library.folders.update', ['mediaFolder' => '__ID__']));

        function editFolder(id, name, description, parentId) {
            folderForm.action = folderUpdateActionTemplate.replace('__ID__', id);
            folderMethodField.value = 'PUT';
            folderNameField.value = name || '';
            folderDescriptionField.value = description || '';
            folderParentField.value = parentId ? String(parentId) : '';
            folderFormTitle.innerHTML = '<i class="fa-solid fa-pen-to-square mr-2 text-[#FF6A00]"></i>{{ __('Edit Folder') }}';
            folderSubmitBtn.textContent = @json(__('Update Folder'));
            folderCancelEdit.classList.remove('hidden');
            folderCancelEdit.classList.add('flex');
            folderNameField.focus();
        }

        function resetFolderForm() {
            folderForm.action = folderCreateAction;
            folderForm.reset();
            folderMethodField.value = '';
            folderFormTitle.innerHTML = '<i class="fa-solid fa-folder-plus mr-2 text-[#FF6A00]"></i>{{ __('Create Folder') }}';
            folderSubmitBtn.textContent = @json(__('Create Folder'));
            folderCancelEdit.classList.add('hidden');
            folderCancelEdit.classList.remove('flex');
        }

        function confirmDeleteFolder(formId, name) {
            showConfirmDialog({
                title: @json(__('Delete Folder?')),
                message: `{{ __('Are you sure you want to delete') }} <strong>${name}</strong>? {{ __('This action cannot be undone.') }}`,
                icon: 'warning',
                confirmText: @json(__('Yes, delete')),
                cancelText: @json(__('Cancel')),
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }
    </script>

@endsection
