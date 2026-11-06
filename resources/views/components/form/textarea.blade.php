@props([
    'name',
    'textAreaId' => '',
    'label' => '',
    'value' => old($name),
    'placeholder' => '',
    'col' => null,
    'req' => false,
    'rows' => 3,
    'quill' => false,
    'cols' => 25,
])

@php
    $defaultColClasses = 'col-span-12';
    $colClasses = $col ?? $defaultColClasses;
    $dotName = str_replace(['[', ']'], ['.', ''], $name);

    // Yoola-specific error classes
    $hasError = $errors->has($dotName);
    $errorClass = $hasError ? '!border-red-500' : 'border-[#E2E6EA]';

    $editorId = $textAreaId ?: 'editor-' . str_replace(['[', ']'], ['_', ''], $name);
    $finalTextareaId = $textAreaId ?: $name . '-textarea';
@endphp

<div class="{{ $colClasses }} space-y-2 mb-3">
    @if ($label)
        <label for="{{ $name }}"
            class="block text-xs font-semibold text-slate-600 uppercase tracking-wider">
            {!! __($label) !!}
            @if ($req)
                <span class="text-rose-500 not-italic">*</span>
            @endif
        </label>
    @endif

    @if ($quill)
        <!-- Quill Editor Container -->
        <div class="quill-wrapper {{ $hasError ? 'has-error' : '' }}">
            <div id="{{ $editorId }}" class="quill-editor"></div>
            <textarea name="{{ $name }}" id="{{ $finalTextareaId }}" style="display: none;" {{ $req ? 'required' : '' }}>{!! old($dotName, $value) !!}</textarea>
        </div>
    @else
        <!-- Regular Textarea -->
        <textarea name="{{ $name }}" id="{{ $finalTextareaId }}" placeholder="{{ __($placeholder) }}"
            rows="{{ $rows }}" cols="{{ $cols }}" {{ $req ? 'required' : '' }}
            {{ $attributes->merge([
                'class' => "w-full px-4 py-3 bg-white text-slate-900 text-sm border border-slate-300 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100 transition-all placeholder:text-slate-400 {$errorClass}",
            ]) }}>{{ old($dotName, $value) }}</textarea>
    @endif

    <x-input-error :messages="$errors->get($dotName)" class="mt-1" />
</div>

@if ($quill)
    @once
        @push('styles')
            <link href="{{ asset('admin/css/quill.snow.css') }}" rel="stylesheet">
            <link rel="stylesheet" href="{{ asset('admin/css/quill-tailwind.css') }}">

            {{-- text edit css --}}
            <style>
                .ql-snow .ql-picker:not(.ql-color-picker):not(.ql-icon-picker) svg {
                    margin-top: 0 !important;
                    right: 10px !important;
                }

                .ql-picker-label svg,
                .ql-toolbar.ql-snow .ql-picker.ql-color .ql-picker-label svg,
                .ql-toolbar.ql-snow .ql-picker.ql-align .ql-picker-label svg {
                    right: 50% !important;
                    transform: translate(50%, -50%) !important;
                }

                .ql-snow .ql-icon-picker .ql-picker-item {
                    height: 32px !important;
                    width: 32px !important;
                }

                .ql-toolbar.ql-snow .ql-picker.ql-align .ql-picker-item {
                    padding: 8px;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    display: flex;
                    align-items: center;
                    width: 100% !important;
                }


                .ql-snow .ql-picker.ql-expanded .ql-picker-options {
                    overflow: hidden;
                }

                .ql-snow .ql-color-picker .ql-picker-options {
                    padding: 3px 5px;
                    width: 170px !important;
                    padding-left: 7px !important;
                }
            </style>
        @endpush
        @push('scripts')
            <script src="{{ asset('admin/js/quill.js') }}"></script>
        @endpush
    @endonce

    @push('scripts')
        <script>
            "use strict";
            document.addEventListener('DOMContentLoaded', function() {
                const editorId = '{{ $editorId }}';
                const textareaId = '{{ $finalTextareaId }}';
                const editorContainer = document.getElementById(editorId);
                const textarea = document.getElementById(textareaId);

                if (editorContainer && !editorContainer.classList.contains('ql-container')) {
                    if (typeof Quill === 'undefined') {
                        console.error('Quill is not loaded');
                        return;
                    }

                    // Comprehensive Full-Featured Toolbar
                    const toolbarOptions = [
                        // History / Core formatting
                        ['bold', 'italic', 'underline', 'strike'], // toggled buttons
                        ['blockquote', 'code-block'], // blocks

                        // Headers
                        [{
                            'header': 1
                        }, {
                            'header': 2
                        }], // custom button values
                        [{
                            'header': [1, 2, 3, 4, 5, 6, false]
                        }], // dropdown headers

                        // Lists & Alignment
                        [{
                            'list': 'ordered'
                        }, {
                            'list': 'bullet'
                        }, {
                            'list': 'check'
                        }], // lists with checklist
                        [{
                            'align': []
                        }], // text alignment
                        [{
                            'indent': '-1'
                        }, {
                            'indent': '+1'
                        }], // outdent/indent
                        [{
                            'direction': 'rtl'
                        }], // text direction (right-to-left)

                        // Typography & Colors
                        [{
                            'size': ['small', false, 'large', 'huge']
                        }], // custom dropdown
                        [{
                            'font': []
                        }], // font family
                        [{
                            'color': []
                        }, {
                            'background': []
                        }], // dropdown with defaults from theme
                        [{
                            'script': 'sub'
                        }, {
                            'script': 'super'
                        }], // superscript/subscript

                        // Media & Links
                        ['link', 'image', 'video'], // media links

                        // Clean
                        ['clean'] // remove formatting button
                    ];

                    // Initialize Quill
                    const quill = new Quill(`#${editorId}`, {
                        theme: 'snow',
                        placeholder: '{{ addslashes($placeholder ?: ($label ? "Enter your $label here..." : 'Type here...')) }}',
                        modules: {
                            toolbar: toolbarOptions
                        }
                    });

                    // Set initial content from textarea
                    if (textarea && textarea.value) {
                        // Use dangerouslyPasteHTML to preserve formatting exactly
                        quill.clipboard.dangerouslyPasteHTML(textarea.value);
                    }

                    // Update textarea on content change
                    quill.on('text-change', function() {
                        if (textarea) {
                            textarea.value = quill.root.innerHTML;
                        }
                    });

                    // Update editor if textarea changes externally (e.g., via another script)
                    if (textarea) {
                        const observer = new MutationObserver(function() {
                            if (textarea.value !== quill.root.innerHTML) {
                                quill.clipboard.dangerouslyPasteHTML(textarea.value);
                            }
                        });
                        observer.observe(textarea, {
                            attributes: true,
                            childList: true,
                            characterData: true
                        });
                    }
                }
            });
        </script>
    @endpush
@endif
