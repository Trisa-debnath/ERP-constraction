@props([
    'name' => 'file',
    'inputId' => 'document_file',
    'label' => __('File upload'),
    'required' => false,
    'headline' => __('Drop a file here or browse from your device'),
    'description' => __('Supports JPG, PNG, PDF, DOC, DOCX, XLS, and XLSX up to 15 MB.'),
    'helper' => __('Private storage is used for every document version.'),
])

@php
    $dotName = str_replace(['[', ']'], ['.', ''], $name);
@endphp

<div
    data-document-dropzone
    data-input-id="{{ $inputId }}"
    class="space-y-3"
>
    <div class="flex items-center justify-between gap-3 flex-wrap">
        <label for="{{ $inputId }}" class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">
            {{ $label }}
            @if ($required)
                <span class="text-[#EF4444]">*</span>
            @endif
        </label>
        <span class="inline-flex items-center rounded-full border border-[#E8EEF5] bg-white/80 px-3 py-1 text-xs font-semibold uppercase tracking-[0.16em] text-[#64748B]">
            {{ __('Private storage') }}
        </span>
    </div>

    <input
        id="{{ $inputId }}"
        data-dropzone-input
        type="file"
        name="{{ $name }}"
        {{ $required ? 'required' : '' }}
        accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx"
        class="sr-only"
    >

    <label
        for="{{ $inputId }}"
        data-dropzone-surface
        class="group block cursor-pointer rounded-[28px] border-2 border-dashed border-[#D7E0EA] bg-white p-6 md:p-8 transition-all duration-200"
    >
        <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
            <div class="flex items-start gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#0F172A] text-white shadow-[0_12px_30px_rgba(15,23,42,0.18)]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0-4 4m4-4 4 4M4 16.5v1A2.5 2.5 0 0 0 6.5 20h11a2.5 2.5 0 0 0 2.5-2.5v-1" />
                    </svg>
                </div>
                <div class="space-y-2">
                    <p class="text-lg font-semibold text-[#0F172A]">{{ $headline }}</p>
                    <p class="max-w-2xl text-sm leading-6 text-[#64748B]">{{ $description }}</p>
                    <p class="text-xs uppercase tracking-[0.18em] text-[#94A3B8]">{{ $helper }}</p>
                </div>
            </div>

            <div class="inline-flex items-center rounded-full bg-[#FF6A00] px-4 py-2 text-sm font-semibold text-[#0F172A] transition group-hover:bg-[#F59E0B]">
                {{ __('Choose File') }}
            </div>
        </div>

        <div class="mt-6 rounded-2xl border border-[#EEF2F6] bg-[#F8FAFC] px-4 py-4">
            <div class="hidden items-center justify-between gap-3 flex-wrap" data-file-meta>
                <div>
                    <p class="font-semibold text-[#0F172A]" data-file-name></p>
                    <p class="mt-1 text-sm text-[#64748B]">
                        <span data-file-size></span>
                        <span class="mx-2">•</span>
                        <span data-file-extension></span>
                    </p>
                </div>
                <button type="button" data-clear-file class="inline-flex items-center rounded-full border border-[#FECACA] px-4 py-2 text-sm font-medium text-[#B91C1C] hover:bg-[#FEF2F2]">
                    {{ __('Remove') }}
                </button>
            </div>

            <div class="flex items-center justify-between gap-3 flex-wrap text-sm text-[#64748B]" data-file-placeholder>
                <span>{{ __('No file selected yet.') }}</span>
                <span>{{ __('Recommended for drawings, contracts, reports, and field records.') }}</span>
            </div>
        </div>
    </label>

    <x-input-error :messages="$errors->get($dotName)" class="mt-1" />
</div>

@once
    @push('scripts')
        <script>
            (function() {
                const draggingClasses = ['border-[#F59E0B]', 'bg-[#FFF7E8]', 'shadow-[0_20px_45px_rgba(245,158,11,0.12)]'];
                const defaultClasses = ['border-[#D7E0EA]', 'bg-white'];

                const formatSize = function(size) {
                    if (!size) {
                        return '0 KB';
                    }

                    const units = ['B', 'KB', 'MB', 'GB'];
                    let value = size;
                    let unitIndex = 0;

                    while (value >= 1024 && unitIndex < units.length - 1) {
                        value /= 1024;
                        unitIndex++;
                    }

                    return `${value.toFixed(value >= 10 || unitIndex === 0 ? 0 : 1)} ${units[unitIndex]}`;
                };

                const updateFileState = function(dropzone, file) {
                    const fileMeta = dropzone.querySelector('[data-file-meta]');
                    const placeholder = dropzone.querySelector('[data-file-placeholder]');
                    const fileName = dropzone.querySelector('[data-file-name]');
                    const fileSize = dropzone.querySelector('[data-file-size]');
                    const fileExtension = dropzone.querySelector('[data-file-extension]');

                    if (!file) {
                        fileMeta?.classList.add('hidden');
                        fileMeta?.classList.remove('flex');
                        placeholder?.classList.remove('hidden');
                        fileName.textContent = '';
                        fileSize.textContent = '';
                        fileExtension.textContent = '';
                        return;
                    }

                    fileName.textContent = file.name;
                    fileSize.textContent = formatSize(file.size);
                    fileExtension.textContent = (file.name.split('.').pop() || '').toUpperCase();
                    fileMeta?.classList.remove('hidden');
                    fileMeta?.classList.add('flex');
                    placeholder?.classList.add('hidden');
                };

                const setDragging = function(surface, dragging) {
                    surface.classList.remove(...(dragging ? defaultClasses : draggingClasses));
                    surface.classList.add(...(dragging ? draggingClasses : defaultClasses));
                };

                document.querySelectorAll('[data-document-dropzone]').forEach(function(dropzone) {
                    if (dropzone.dataset.bound === '1') {
                        return;
                    }

                    dropzone.dataset.bound = '1';

                    const input = dropzone.querySelector('[data-dropzone-input]');
                    const surface = dropzone.querySelector('[data-dropzone-surface]');
                    const clearButton = dropzone.querySelector('[data-clear-file]');

                    if (!input || !surface) {
                        return;
                    }

                    updateFileState(dropzone, input.files?.[0] || null);

                    input.addEventListener('change', function(event) {
                        updateFileState(dropzone, event.target.files?.[0] || null);
                    });

                    dropzone.addEventListener('dragover', function(event) {
                        event.preventDefault();
                        setDragging(surface, true);
                    });

                    dropzone.addEventListener('dragleave', function(event) {
                        event.preventDefault();
                        if (!dropzone.contains(event.relatedTarget)) {
                            setDragging(surface, false);
                        }
                    });

                    dropzone.addEventListener('drop', function(event) {
                        event.preventDefault();
                        setDragging(surface, false);

                        const file = event.dataTransfer?.files?.[0] || null;

                        if (!file) {
                            return;
                        }

                        const transfer = new DataTransfer();
                        transfer.items.add(file);
                        input.files = transfer.files;
                        updateFileState(dropzone, file);
                    });

                    clearButton?.addEventListener('click', function(event) {
                        event.preventDefault();
                        input.value = '';
                        updateFileState(dropzone, null);
                    });
                });
            })();
        </script>
    @endpush
@endonce
