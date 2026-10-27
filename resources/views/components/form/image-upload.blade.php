@props([
    'name',
    'id' => null,
    'title' => 'Upload Image',
    'subtitle' => 'PNG, JPG · 2MB max',
    'active' => false,
    'currentImage' => null,
    'removable' => true, // Allows removal of the image
    'col' => 'col-span-12 lg:col-span-6 xl:col-span-4',
    'iconActive' => asset('admin/assets/img/icons/upload-03.png'),
    'iconInactive' => asset('admin/assets/img/icons/upload-gray.png'),
])

@php
    $id = $id ?? str_replace(['[', ']'], ['_', ''], $name) . '_' . uniqid();
    $dotName = str_replace(['[', ']'], ['.', ''], $name);

    // Determine colors based on active state
    $bgClass = $active ? 'bg-[#FFFBEB]' : 'bg-[#F1F3F5]';
    $borderClass = $active ? 'border-[#FF6A00]' : 'border-[#C5CDD5]';
    $icon = $active ? $iconActive : $iconInactive;
@endphp

<div class="{{ $col }} space-y-2">
    {{-- Wrapper is now a div so we can put a <button> inside it (valid HTML) --}}
    <div class="yoola-img-upload-wrapper relative w-full h-[130px] md:h-[150px] {{ $bgClass }} border-2 border-dashed {{ $borderClass }} rounded-xl transition-all overflow-hidden group hover:border-[#FF6A00] hover:bg-[#FFFBEB] {{ $errors->has($dotName) ? '!border-red-500' : '' }}">

        {{-- The Label acts as the clickable dropzone --}}
        <label for="{{ $id }}" class="absolute inset-0 z-10 flex flex-col items-center justify-center w-full h-full cursor-pointer">

            {{-- Content Area --}}
            <div class="upload-content flex flex-col items-center justify-center py-5 w-full h-full transition-all duration-300 {{ $currentImage ? 'opacity-0 hover:opacity-100 hover:bg-black/50 hover:backdrop-blur-sm' : '' }}">
                <div class="mb-3 upload-icon-wrapper" data-original-icon="{{ $icon }}">
                    @if($currentImage)
                        <i class="fa-solid fa-camera text-3xl text-white"></i>
                    @else
                        <img src="{{ $icon }}" alt="{{ __('upload icon') }}">
                    @endif
                </div>

                <p class="text-lg font-semibold mb-1 upload-title {{ $currentImage ? 'text-white' : 'text-[#0D1828]' }}">
                    {{ __($title) }}
                </p>
                <p class="text-base lg:text-[15px] font-normal upload-subtitle {{ $currentImage ? 'text-gray-200' : 'text-[#8D9BAD]' }}">
                    {{ __($subtitle) }}
                </p>
            </div>
        </label>

        {{-- Hidden File Input --}}
        <input id="{{ $id }}" type="file" name="{{ $name }}" class="hidden yoola-img-input" accept="image/*" {{ $attributes }} />

        {{-- Image Preview Container --}}
        <img src="{{ $currentImage ?? __('#') }}" class="preview-img absolute inset-0 w-full h-full object-cover z-0 {{ $currentImage ? '' : 'hidden' }}" alt="{{ __('Preview') }}" />

        {{-- Remove Button & Hidden Flag --}}
        @if($removable)
            <button type="button"
                class="remove-img-btn absolute top-3 right-3 z-20 w-8 h-8 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center transition-all duration-300 shadow-md {{ $currentImage ? 'opacity-0 group-hover:opacity-100' : 'hidden' }}"
                title="{{ __('Remove Image') }}">
                <i class="fa-solid fa-trash-can text-sm"></i>
            </button>
            {{-- Sends "1" to backend if image is cleared, so you know to delete from DB --}}
            <input type="hidden" name="remove_{{ $name }}" class="remove-img-flag" value="0">
        @endif
    </div>
    <x-input-error :messages="$errors->get($dotName)" class="mt-1" />
</div>

@once
    @push('scripts')
        <script>
            function initYoolaImageUploads(root = document) {
                if (!root) return;

                root.querySelectorAll('.yoola-img-upload-wrapper').forEach(wrapper => {
                    if (wrapper.dataset.uploadInitialized === '1') {
                        return;
                    }
                    wrapper.dataset.uploadInitialized = '1';

                    const input = wrapper.querySelector('.yoola-img-input');
                    const preview = wrapper.querySelector('.preview-img');
                    const content = wrapper.querySelector('.upload-content');
                    const iconWrapper = wrapper.querySelector('.upload-icon-wrapper');
                    const title = wrapper.querySelector('.upload-title');
                    const subtitle = wrapper.querySelector('.upload-subtitle');
                    const removeBtn = wrapper.querySelector('.remove-img-btn');
                    const removeFlag = wrapper.querySelector('.remove-img-flag');
                    const originalIconUrl = iconWrapper.getAttribute('data-original-icon');

                    if (!input || !preview || !content || !iconWrapper || !title || !subtitle) {
                        return;
                    }

                    // Helper: Set UI to "Image Selected"
                    function setHasImage(src) {
                        preview.src = src;
                        preview.classList.remove('hidden');
                        content.classList.add('opacity-0', 'hover:opacity-100', 'hover:bg-black/50', 'hover:backdrop-blur-sm');

                        iconWrapper.innerHTML = '<i class="fa-solid fa-camera text-3xl text-white"></i>';
                        title.classList.replace('text-[#0D1828]', 'text-white');
                        subtitle.classList.replace('text-[#8D9BAD]', 'text-gray-200');

                        if(removeBtn) {
                            removeBtn.classList.remove('hidden');
                            removeBtn.classList.add('opacity-0', 'group-hover:opacity-100');
                        }
                        if(removeFlag) removeFlag.value = "0"; // Reset remove flag
                    }

                    // Helper: Set UI to "Empty"
                    function setEmpty() {
                        input.value = ''; // Clear file input
                        preview.src = '#';
                        preview.classList.add('hidden');
                        content.classList.remove('opacity-0', 'hover:opacity-100', 'hover:bg-black/50', 'hover:backdrop-blur-sm');

                        iconWrapper.innerHTML = `<img src="${originalIconUrl}" alt="{{ __('upload icon') }}">`;
                        title.classList.replace('text-white', 'text-[#0D1828]');
                        subtitle.classList.replace('text-gray-200', 'text-[#8D9BAD]');

                        if(removeBtn) removeBtn.classList.add('hidden');
                        if(removeFlag) removeFlag.value = "1"; // Tell backend to delete existing image
                    }

                    // Handle File Selection
                    input.addEventListener('change', function(e) {
                        const file = e.target.files[0];
                        if (file) {
                            const reader = new FileReader();
                            reader.onload = (e) => setHasImage(e.target.result);
                            reader.readAsDataURL(file);
                        }
                    });

                    // Handle Remove Button Click
                    if (removeBtn) {
                        removeBtn.addEventListener('click', function(e) {
                            e.preventDefault();   // Prevent opening file dialog
                            e.stopPropagation();  // Stop bubbling to label
                            setEmpty();
                        });
                    }
                });
            }

            document.addEventListener('DOMContentLoaded', function() {
                initYoolaImageUploads(document);
            });

            document.addEventListener('modalLoaded', function(event) {
                const modalId = event?.detail?.modalId;
                const root = modalId ? document.getElementById(modalId) : document;
                initYoolaImageUploads(root || document);
            });
        </script>
    @endpush
@endonce
