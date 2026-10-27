@extends('admin.layouts.master')

@section('title', 'Edit Language')

@push('styles')
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #1E293B;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #475569;
            border-radius: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #64748B;
        }
    </style>
@endpush

@section('content')
    <!-- main page -->
    <div class="page__body p-6">

        <!-- page header -->
        <div class="header flex items-center justify-between mb-6 flex-wrap gap-4">
            <div>
                <h1 class="text-[22px] font-bold text-[#0f172a]">{{ __('Edit Language') }}</h1>
                <p class="text-[#8D9BAD] font-normal text-base mt-1">
                    {{ __('Update language settings, import or export translations') }}
                </p>
            </div>

            <a href="{{ route('admin.language.index') }}"
                class="bg-[#FF6A00] hover:bg-transparent hover:text-[#FF6A00] text-white font-medium h-10 lg:h-12 px-7 rounded-full border border-[#FF6A00] transition-all duration-300 ease-in-out flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i>
                {{ __('Back to List') }}
            </a>
        </div>

        <!-- page body -->
        <div class="max-w-full">
            <div class="bg-white rounded-2xl border border-[#E2E6EA] p-6 lg:p-8">
                @can('admin.language.update')
                <form action="{{ route('admin.language.update', $language->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Language Settings Card -->
                    <div class="mb-8">
                        <div class="flex items-center justify-between gap-3 mb-6">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-xl bg-linear-to-br from-[#FF6A00] to-[#F59E0B] flex items-center justify-center shadow-lg shadow-[#FF6A00]/20">
                                    <i class="fa-solid fa-gear text-white text-lg"></i>
                                </div>
                                <div>
                                    <h2 class="text-lg font-bold text-[#0f172a]">{{ __('Language Settings') }}</h2>
                                    <p class="text-[#8D9BAD] text-sm">{{ __('Configure language properties') }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-4">
                                <a href="{{ route('admin.language.index') }}"
                                    class="px-6 py-3 rounded-xl border border-[#E2E6EA] bg-white text-[#64748B] font-semibold hover:bg-[#F8FAFC] hover:border-[#CBD5E1] transition-all duration-300 flex items-center gap-2"
                                    aria-label="Cancel">
                                    <i class="fa-solid fa-xmark"></i>
                                    {{ __('Cancel') }}
                                </a>
                                <button type="submit"
                                    class="bg-[#FF6A00] hover:bg-[#F59E0B] text-white font-semibold px-8 py-3 rounded-xl shadow-lg shadow-[#FF6A00]/30 hover:shadow-[#FF6A00]/50 transition-all duration-300 ease-in-out flex items-center gap-2 transform hover:scale-[1.02]"
                                    aria-label="Update Settings">
                                    <i class="fa-solid fa-save"></i>
                                    {{ __('Update Settings') }}
                                </button>
                            </div>
                        </div>

                        <!-- Title and Direction in grid -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                            <!-- Title -->
                            <div class="relative">
                                <label for="title" class="block text-base font-semibold text-[#0f172a] mb-2">
                                    {{ __('Title') }} <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[#8D9BAD]">
                                        <i class="fa-solid fa-language"></i>
                                    </span>
                                    <input type="text" name="title" id="title"
                                        value="{{ old('title', $language->title) }}"
                                        placeholder="{{ __('e.g., English') }}"
                                        class="w-full pl-11 pr-4 py-3.5 rounded-xl border border-[#E2E6EA] bg-[#F8FAFC] text-[#0f172a] font-medium text-base outline-none focus:border-[#FF6A00] focus:bg-white focus:shadow-lg focus:shadow-[#FF6A00]/10 transition-all"
                                        required>
                                </div>
                                <x-input-error :messages="$errors->get('title')" class="mt-2" />
                            </div>

                            <!-- Name -->
                            <div class="relative">
                                <label for="name" class="block text-base font-semibold text-[#0f172a] mb-2">
                                    {{ __('Name') }}
                                </label>
                                <div class="relative">
                                    <input type="text" name="name" value="{{ old('name', $language->name) }}"
                                        class="w-full pl-11 pr-4 py-3.5 rounded-xl border border-[#E2E6EA] bg-[#F1F3F5] text-[#64748B] font-medium text-base outline-none cursor-not-allowed">
                                </div>
                            </div>
                        </div>

                        <!-- Direction with Toggle Buttons -->
                        {{-- <div class="mb-6">
                            <label class="block text-base font-semibold text-[#0f172a] mb-3">
                                {{ __('Text Direction') }}
                            </label>
                            <div class="flex flex-wrap gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" name="direction" value="ltr" class="peer sr-only"
                                        {{ old('direction', $language->direction ?? 'ltr') == 'ltr' ? 'checked' : '' }}>
                                    <div
                                        class="px-6 py-3 rounded-xl border-2 border-[#E2E6EA] bg-white text-[#64748B] font-medium text-base transition-all duration-300 peer-checked:border-[#FF6A00] peer-checked:bg-[#FF6A00] peer-checked:text-white hover:border-[#FF6A00]/50 flex items-center gap-2">
                                        <i class="fa-solid fa-arrow-right-long"></i>
                                        {{ __('Left to Right (LTR)') }}
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="direction" value="rtl" class="peer sr-only"
                                        {{ old('direction', $language->direction ?? 'ltr') == 'rtl' ? 'checked' : '' }}>
                                    <div
                                        class="px-6 py-3 rounded-xl border-2 border-[#E2E6EA] bg-white text-[#64748B] font-medium text-base transition-all duration-300 peer-checked:border-[#FF6A00] peer-checked:bg-[#FF6A00] peer-checked:text-white hover:border-[#FF6A00]/50 flex items-center gap-2">
                                        <i class="fa-solid fa-arrow-left-long"></i>
                                        {{ __('Right to Left (RTL)') }}
                                    </div>
                                </label>
                            </div>
                            <p class="text-[#8D9BAD] text-sm mt-2">{{ __('Select text direction for this language') }}</p>
                            <x-input-error :messages="$errors->get('direction')" class="mt-2" />
                        </div> --}}

                        <!-- Default Status -->
                        {{-- <div class="mb-6">
                            <div
                                class="bg-linear-to-r from-[#F8FAFC] to-white rounded-xl border border-[#E2E6EA] p-4 hover:border-[#FF6A00]/30 transition-all duration-300">
                                <label class="flex items-center justify-between cursor-pointer">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-xl bg-[#10B981]/10 flex items-center justify-center">
                                            <i class="fa-solid fa-star text-[#10B981] text-xl"></i>
                                        </div>
                                        <div>
                                            <span
                                                class="text-[#0f172a] font-semibold text-base block">{{ __('Set as Default Language') }}</span>
                                            <span
                                                class="text-[#8D9BAD] text-sm">{{ __('This language will be used as the primary language') }}</span>
                                        </div>
                                    </div>
                                    <div class="relative">
                                        <input type="checkbox" name="is_default" id="status" value="1"
                                            {{ old('is_default', $language->is_default) ? 'checked' : '' }}
                                            class="sr-only peer">
                                        <div
                                            class="w-14 h-7 bg-[#E2E6EA] rounded-full peer-checked:bg-[#10B981] transition-all duration-300 relative">
                                            <div
                                                class="absolute top-1 left-1 w-5 h-5 bg-white rounded-full shadow-md transition-all duration-300 peer-checked:translate-x-7">
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div> --}}
                </form>
                @endcan

                <!-- Import/Export Section -->
                <div class="border-t border-[#E2E6EA] my-8"></div>

                <!-- Import & Export Section Header -->
                <div class="flex items-center gap-3 mb-6">
                    <div
                        class="w-10 h-10 rounded-xl bg-linear-to-br from-[#8B5CF6] to-[#7C3AED] flex items-center justify-center shadow-lg shadow-[#8B5CF6]/20">
                        <i class="fa-solid fa-rotate text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-[#0f172a]">{{ __('Import & Export') }}</h2>
                        <p class="text-[#8D9BAD] text-sm">{{ __('Manage translation files') }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Import Card -->
                    <div class="bg-white rounded-2xl border-2 border-[#E2E6EA] p-6 group">
                        <div class="flex items-center gap-4 mb-4">
                            <div
                                class="w-14 h-14 rounded-2xl bg-linear-to-br from-[#10B981] to-[#059669] flex items-center justify-center shadow-lg shadow-[#10B981]/20">
                                <i class="fa-solid fa-cloud-upload-alt text-white text-2xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-[#0f172a]">{{ __('Import Translations') }}</h3>
                                <p class="text-[#8D9BAD] text-sm">{{ __('Upload JSON translation file') }}</p>
                            </div>
                        </div>
                        @can('admin.language.import')
                        <form action="{{ route('admin.language.import', $language->id) }}" method="POST"
                            enctype="multipart/form-data" id="import-form">
                            @csrf
                            <div class="border-2 border-dashed border-[#E2E6EA] rounded-xl p-6 text-center hover:border-[#10B981] hover:bg-[#10B981]/5 transition-all duration-300 cursor-pointer group/drop"
                                id="dropzone">
                                <input type="file" name="json_file" id="json_file" accept=".json" class="hidden"
                                    required>
                                <label for="json_file" class="cursor-pointer">
                                    <div
                                        class="w-16 h-16 rounded-full bg-[#F1F3F5] flex items-center justify-center mx-auto mb-3 group-hover/drop:bg-[#10B981]/10 transition-all duration-300">
                                        <i
                                            class="fa-solid fa-file-import text-3xl text-[#8D9BAD] group-hover/drop:text-[#10B981] transition-colors duration-300"></i>
                                    </div>
                                    <p class="text-[#0f172a] font-semibold mb-1 text-sm">
                                        {{ __('Drop JSON file here or click') }}</p>
                                    <p class="text-[#8D9BAD] text-xs">{{ __('Accepts .json only, max 5MB') }}</p>
                                </label>
                            </div>
                            <div id="file-info" class="mt-4 hidden">
                                <div
                                    class="flex items-center justify-between p-3 bg-[#10B981]/10 rounded-xl border border-[#10B981]/20">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-[#10B981]/20 flex items-center justify-center">
                                            <i class="fa-solid fa-file-code text-[#10B981]"></i>
                                        </div>
                                        <div>
                                            <span class="text-[#0f172a] font-semibold text-sm block" id="file-name"></span>
                                            <span class="text-[#10B981] text-xs">{{ __('Ready to import') }}</span>
                                        </div>
                                    </div>
                                    <button type="button" onclick="clearFile()"
                                        class="text-[#8D9BAD] hover:text-red-500 transition-colors">
                                        <i class="fa-solid fa-times-circle text-xl"></i>
                                    </button>
                                </div>
                            </div>
                            <button type="submit"
                                class="mt-4 w-full bg-[#16af3f] hover:bg-[#059669] text-white font-semibold py-3 px-6 rounded-xl shadow-lg shadow-[#10B981]/20 hover:shadow-[#10B981]/40 transition-all duration-300 ease-in-out flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:shadow-[#10B981]/20"
                                id="import-btn" disabled>
                                <i class="fa-solid fa-upload"></i>
                                {{ __('Import Translations') }}
                            </button>
                        </form>
                        @endcan
                    </div>

                    <!-- Export Card -->
                    <div class="bg-white rounded-2xl border-2 border-[#E2E6EA] p-6">
                        <div class="flex items-center gap-4 mb-4">
                            <div
                                class="w-14 h-14 rounded-2xl bg-linear-to-br from-[#3B82F6] to-[#2563EB] flex items-center justify-center shadow-lg shadow-[#3B82F6]/20 group-hover:scale-110 transition-transform duration-300">
                                <i class="fa-solid fa-download text-white text-2xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-[#0f172a]">{{ __('Export Translations') }}</h3>
                                <p class="text-[#8D9BAD] text-sm">{{ __('Download all translations') }}</p>
                            </div>
                        </div>
                        <div class="bg-[#F8FAFC] rounded-xl p-4">
                            <div class="flex items-center gap-3 text-[#64748B] text-sm">
                                <i class="fa-solid fa-circle-info text-[#3B82F6]"></i>
                                <span>{{ __('Export will download all translation keys and values as JSON') }}</span>
                            </div>
                        </div>
                        @can('admin.language.export')
                        <form action="{{ route('admin.language.export', $language->id) }}" method="POST"
                            class="mt-32">
                            @csrf
                            <button type="submit"
                                class="w-full bg-[#3B82F6] hover:bg-[#2563EB] text-white font-semibold py-3 px-6 rounded-xl shadow-lg shadow-[#3B82F6]/20 hover:shadow-[#3B82F6]/40 transition-all duration-300 ease-in-out flex items-center justify-center gap-2">
                                <i class="fa-solid fa-download"></i>
                                {{ __('Export as JSON') }}
                            </button>
                        </form>
                        @endcan
                    </div>
                </div>

                <!-- JSON Viewer Section -->
                <div class="mt-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div
                            class="w-10 h-10 rounded-xl bg-linear-to-br from-[#6366F1] to-[#4F46E5] flex items-center justify-center shadow-lg shadow-[#6366F1]/20">
                            <i class="fa-solid fa-file-code text-white text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-[#0f172a]">{{ __('Translation Keys') }}</h2>
                            <p class="text-[#8D9BAD] text-sm">{{ __('View all translation strings') }}</p>
                        </div>
                        <div class="ml-auto flex items-center gap-2 text-sm text-[#8D9BAD]">
                            <span class="bg-[#F1F3F5] px-3 py-1 rounded-full font-medium">
                                {{ count($languageData) }}{{ __(' keys') }}
                            </span>
                        </div>
                    </div>

                    <div class="bg-[#1E293B] rounded-2xl overflow-hidden shadow-2xl shadow-black/20">
                        <!-- Top Bar -->
                        <div class="flex items-center justify-between px-5 py-4 bg-[#0F172A] border-b border-[#334155]">
                            <div class="flex items-center gap-3">
                                <div class="flex items-center gap-1.5">
                                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                    <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                </div>
                                <div class="w-px h-5 bg-[#334155]"></div>
                                <i class="fa-solid fa-file-code text-[#FF6A00]"></i>
                                <span class="text-white font-mono text-sm">{{ $language->name }}.json</span>
                            </div>
                            <div class="relative group">
                                <input type="text" id="json-search" placeholder="{{ __('Search keys...') }}"
                                    class="w-56 lg:w-64 px-4 py-2 pl-10 bg-[#1E293B] border border-[#334155] rounded-xl text-white text-sm placeholder-[#64748B] focus:border-[#FF6A00] focus:outline-none focus:ring-2 focus:ring-[#FF6A00]/20 transition-all">
                                <i
                                    class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-[#64748B] text-sm group-hover:text-[#FF6A00] transition-colors"></i>
                            </div>
                        </div>
                        <!-- JSON Content -->
                        <div class="p-4 max-h-125 overflow-auto custom-scrollbar" id="json-viewer">
                            <div class="space-y-1 font-mono text-sm" id="json-list">
                                @forelse($languageData as $key => $value)
                                    <div class="json-key-value flex gap-3 py-2 px-3 hover:bg-[#334155]/40 rounded-lg transition-all duration-200 group cursor-pointer"
                                        data-key="{{ $key }}">
                                        <span
                                            class="text-[#FF6A00] whitespace-nowrap min-w-30">"{{ $key }}":</span>
                                        <span class="text-green-400 truncate group-hover:text-green-300 transition-colors"
                                            title="{{ is_string($value) ? $value : json_encode($value) }}">
                                            "{{ is_string($value) ? $value : json_encode($value) }}"
                                        </span>
                                    </div>
                                @empty
                                    <div class="flex flex-col items-center justify-center py-12 text-center">
                                        <div
                                            class="w-16 h-16 rounded-full bg-[#334155]/50 flex items-center justify-center mb-4">
                                            <i class="fa-solid fa-folder-open text-3xl text-[#64748B]"></i>
                                        </div>
                                        <p class="text-[#64748B] text-lg font-medium">{{ __('No translations found') }}
                                        </p>
                                        <p class="text-[#64748B] text-sm">
                                            {{ __('Import a JSON file to add translations') }}</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // File input change handler
            document.getElementById('json_file').addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validate file size (5MB max)
                    if (file.size > 5 * 1024 * 1024) {
                        alert('File size must be less than 5MB');
                        this.value = '';
                        return;
                    }
                    document.getElementById('file-name').textContent = file.name;
                    document.getElementById('file-info').classList.remove('hidden');
                    document.getElementById('import-btn').disabled = false;
                }
            });

            // Clear file function
            function clearFile() {
                document.getElementById('json_file').value = '';
                document.getElementById('file-info').classList.add('hidden');
                document.getElementById('import-btn').disabled = true;
            }

            // Drag and drop functionality
            const dropzone = document.getElementById('dropzone');
            const fileInput = document.getElementById('json_file');

            dropzone.addEventListener('dragover', function(e) {
                e.preventDefault();
                dropzone.classList.add('border-[#10B981]', 'bg-[#10B981]/5');
            });

            dropzone.addEventListener('dragleave', function(e) {
                e.preventDefault();
                dropzone.classList.remove('border-[#10B981]', 'bg-[#10B981]/5');
            });

            dropzone.addEventListener('drop', function(e) {
                e.preventDefault();
                dropzone.classList.remove('border-[#10B981]', 'bg-[#10B981]/5');
                const files = e.dataTransfer.files;
                if (files.length > 0 && files[0].name.endsWith('.json')) {
                    fileInput.files = files;
                    const event = new Event('change');
                    fileInput.dispatchEvent(event);
                } else {
                    alert('Please drop a JSON file');
                }
            });

            // JSON Search functionality
            document.getElementById('json-search').addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const items = document.querySelectorAll('.json-key-value');
                let visibleCount = 0;

                items.forEach(item => {
                    // Target the key span (the one with text-[#FF6A00])
                    const keySpan = item.querySelector('span:first-child');

                    // Store original text to prevent losing quotes/formatting on repeat searches
                    if (!keySpan.hasAttribute('data-original')) {
                        keySpan.setAttribute('data-original', keySpan.textContent);
                    }

                    const originalText = keySpan.getAttribute('data-original');
                    const keyMatch = originalText.toLowerCase();

                    if (keyMatch.includes(searchTerm)) {
                        item.classList.remove('hidden');
                        visibleCount++;

                        if (searchTerm !== '') {
                            // Highlight logic: wraps match in a span with amber glow to match your theme
                            const regex = new RegExp(`(${searchTerm})`, 'gi');
                            const highlighted = originalText.replace(regex,
                                `<span class="bg-[#FF6A00]/30 text-white ring-1 ring-[#FF6A00]/50 rounded-sm">$1</span>`
                            );
                            keySpan.innerHTML = highlighted;
                        } else {
                            keySpan.textContent = originalText;
                        }
                    } else {
                        item.classList.add('hidden');
                        keySpan.textContent = originalText;
                    }
                });

                // Show no results message logic
                const noResults = document.getElementById('no-results');
                const listContainer = document.getElementById('json-list');

                if (visibleCount === 0 && items.length > 0) {
                    if (!noResults) {
                        const msg = document.createElement('div');
                        msg.id = 'no-results';
                        msg.className = 'flex flex-col items-center justify-center py-12 text-center';
                        msg.innerHTML = `
                <div class="w-16 h-16 rounded-full bg-[#334155]/50 flex items-center justify-center mb-4">
                    <i class="fa-solid fa-magnifying-glass text-3xl text-[#64748B]"></i>
                </div>
                <p class="text-[#64748B] text-lg font-medium">{{ __('No results found') }}</p>
                <p class="text-[#64748B] text-sm">{{ __('Try a different search term') }}</p>
            `;
                        listContainer.appendChild(msg);
                    }
                } else if (noResults) {
                    noResults.remove();
                }
            });
        </script>
    @endpush
@endsection
