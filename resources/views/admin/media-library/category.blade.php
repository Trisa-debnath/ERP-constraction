@extends('admin.layouts.master')

@section('title', __('Media Library'))

@push('breadcrumb')
    <x-breadcrumb :items="[]" current="{{ __('Media Library') }}" />
@endpush

@section('content')
<div class="page__body space-y-6 p-6">

    <div class="grid grid-cols-12 gap-6">

        {{-- Left sidebar:Categories --}}
        <div class="col-span-12 lg:col-span-4 space-y-4">

            {{-- Categories --}}
            <div class="rounded-[20px] border border-[#E2E6EA] bg-white overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-[#F1F5F9]">
                    <h3 class="text-sm font-bold text-[#0F1B2D]"><i class="fa-solid fa-tags mr-2 text-[#FF6A00]"></i>{{ __('Categories') }}</h3>
                </div>
                <div class="p-3 space-y-1">
                    @foreach ($categories as $cat)
                        <div
                            class="flex items-center justify-between rounded-[10px] px-3 py-2 group {{ (string) $filters['category'] === (string) $cat->id ? 'bg-[#FFF7E8]' : 'hover:bg-[#F8FAFC]' }}">
                            <a
                                class="flex items-center gap-2 min-w-0 flex-1 text-sm font-medium {{ (string) $filters['category'] === (string) $cat->id ? 'text-[#B45309]' : 'text-[#475467]' }}">
                                <span
                                    class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $cat->system ? 'bg-[#FFF3D6] text-[#F59E0B]' : ((string) $filters['category'] === (string) $cat->id ? 'bg-[#FFEAD0] text-[#B45309]' : 'bg-[#F1F5F9] text-[#94A3B8]') }}">
                                    <i class="fa-solid fa-tag text-[10px]"></i>
                                </span>
                                <span class="truncate">{{ $cat->name }}
                                    @if ($cat->system)
                                        <span class="ml-1 text-[10px] text-[#94A3B8]">{{ __('system') }}</span>
                                    @endif
                                </span>
                            </a>
                            @if (!$cat->system)
                                <span class="flex items-center gap-2 ml-2 opacity-0 group-hover:opacity-100 transition">
                                    @can('admin.media-library.categories.update')
                                        <button type="button"
                                            onclick="editCategory({{ $cat->id }}, @js($cat->name), @js($cat->code), @js($cat->description))"
                                            class="text-[#475467] hover:text-[#FF6A00] text-xs"><i class="fa-regular fa-pen-to-square"></i></button>
                                    @endcan
                                    @can('admin.media-library.categories.destroy')
                                        <form id="delete-category-form-{{ $cat->id }}" action="{{ route('admin.media-library.categories.destroy', $cat) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="button"
                                                onclick="confirmDeleteCategory('delete-category-form-{{ $cat->id }}', @js($cat->name))"
                                                class="text-[#EF4444] hover:text-red-700 text-xs"><i class="fa-regular fa-trash-can"></i></button>
                                        </form>
                                    @endcan
                                </span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right side: Create / Edit Category form --}}
        <div class="col-span-12 lg:col-span-8 space-y-4">
            @canany(['admin.media-library.categories.store', 'admin.media-library.categories.update'])
            <div class="rounded-[20px] border border-[#E2E6EA] bg-white overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-[#F1F5F9]">
                    <h3 id="category-form-title" class="text-sm font-bold text-[#0F1B2D]"><i class="fa-solid fa-tag mr-2 text-[#FF6A00]"></i>{{ __('Create Category') }}</h3>
                    <button type="button" id="category-cancel-edit" onclick="resetCategoryForm()"
                        class="hidden items-center gap-1.5 rounded-full border border-[#E2E6EA] px-3 py-1.5 text-xs font-semibold text-[#475467] hover:border-red-200 hover:bg-red-50 hover:text-red-600 transition">
                        <i class="fa-solid fa-xmark text-[10px]"></i>{{ __('Cancel edit') }}</button>
                </div>
                <form id="category-form" action="{{ route('admin.media-library.categories.store') }}" method="POST" class="p-5 space-y-4">
                    @csrf
                    <input type="hidden" name="_method" id="category-method-field" value="">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Category Name') }} <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="category-name-field" required maxlength="150" placeholder="{{ __('e.g. Safety Documents') }}"
                            class="w-full rounded-[12px] border border-[#E2E6EA] bg-white px-4 py-2.5 text-sm focus:border-[#FF6A00] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Code') }} <span class="text-red-500">*</span></label>
                        <input type="text" name="code" id="category-code-field" required maxlength="80" placeholder="{{ __('e.g. safety-documents') }}"
                            class="w-full rounded-[12px] border border-[#E2E6EA] bg-white px-4 py-2.5 text-sm focus:border-[#FF6A00] focus:outline-none">
                        <p class="text-xs text-[#8D9BAD] mt-1">{{ __('Lowercase, hyphen-separated. Used as internal key.') }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-[#8D9BAD] mb-2">{{ __('Description') }}</label>
                        <textarea name="description" id="category-description-field" rows="3" maxlength="500"
                            class="w-full rounded-[12px] border border-[#E2E6EA] bg-white px-4 py-2.5 text-sm focus:border-[#FF6A00] focus:outline-none"></textarea>
                    </div>
                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button type="submit" id="category-submit-btn" class="rounded-full bg-[#FF6A00] px-5 py-2 text-sm font-semibold text-[#0F1B2D] hover:bg-[#F59E0B]">
                            {{ __('Create Category') }}
                        </button>
                    </div>
                </form>
            </div>
            @endcanany
        </div>

    </div>

</div>

<script>
    const categoryForm = document.getElementById('category-form');
    const categoryFormTitle = document.getElementById('category-form-title');
    const categorySubmitBtn = document.getElementById('category-submit-btn');
    const categoryCancelEdit = document.getElementById('category-cancel-edit');
    const categoryMethodField = document.getElementById('category-method-field');
    const categoryNameField = document.getElementById('category-name-field');
    const categoryCodeField = document.getElementById('category-code-field');
    const categoryDescriptionField = document.getElementById('category-description-field');
    const categoryCreateAction = @json(route('admin.media-library.categories.store'));
    const categoryUpdateActionTemplate = @json(route('admin.media-library.categories.update', ['mediaCategory' => '__ID__']));

    function editCategory(id, name, code, description) {
        categoryForm.action = categoryUpdateActionTemplate.replace('__ID__', id);
        categoryMethodField.value = 'PUT';
        categoryNameField.value = name || '';
        categoryCodeField.value = code || '';
        categoryDescriptionField.value = description || '';
        categoryFormTitle.innerHTML = '<i class="fa-solid fa-pen-to-square mr-2 text-[#FF6A00]"></i>{{ __('Edit Category') }}';
        categorySubmitBtn.textContent = @json(__('Update Category'));
        categoryCancelEdit.classList.remove('hidden');
        categoryCancelEdit.classList.add('flex');
        categoryNameField.focus();
    }

    function resetCategoryForm() {
        categoryForm.action = categoryCreateAction;
        categoryForm.reset();
        categoryMethodField.value = '';
        categoryFormTitle.innerHTML = '<i class="fa-solid fa-tag mr-2 text-[#FF6A00]"></i>{{ __('Create Category') }}';
        categorySubmitBtn.textContent = @json(__('Create Category'));
        categoryCancelEdit.classList.add('hidden');
        categoryCancelEdit.classList.remove('flex');
    }

    function confirmDeleteCategory(formId, name) {
        showConfirmDialog({
            title: @json(__('Delete Category?')),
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
