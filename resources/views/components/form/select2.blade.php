@props([
    'name',
    'inputId' => null,
    'label' => '',
    'options' => [],
    'placeholder' => 'Select an option',
    'selected' => null,
    'req' => false,
    'col' => 'col-span-12 md:col-span-6',
    'mb' => 'mb-4',
])

@php
    $id = $inputId ?? str_replace(['[', ']'], ['_', ''], $name);
    $dotName = str_replace(['[]', '[', ']'], ['', '.', ''], $name);

    // Explicitly handle the "selected" value to avoid "true" boolean issues
    $valueToCompare = old($dotName, $selected);

    // Convert to a flat array of strings for strict, reliable comparison
    if ($valueToCompare instanceof \Illuminate\Support\Collection) {
        $currentValues = $valueToCompare->map(fn($v) => (string) $v)->toArray();
    } elseif (is_array($valueToCompare)) {
        $currentValues = array_map('strval', $valueToCompare);
    } elseif ($valueToCompare !== null && $valueToCompare !== '') {
        $currentValues = [(string) $valueToCompare];
    } else {
        $currentValues = [];
    }
@endphp

<div class="{{ $col }} space-y-2">
    @if ($label)
        <label for="{{ $id }}"
            class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">
            {{ __($label) }}
            @if ($req)
                <span class="text-[#EF4444]">*</span>
            @endif
        </label>
    @endif

    <div class="relative w-full {{ $mb }}">
        <select id="{{ $id }}" name="{{ $name }}"
            {{ $attributes->merge(['class' => 'yoola-select2 w-full']) }} data-placeholder="{{ $placeholder }}">

            <option></option> {{-- Required for Select2 placeholder --}}

            @foreach ($options as $key => $option)
                @php
                    $val = is_array($option) ? $option['id'] ?? $key : $key;
                    $text = is_array($option) ? $option['text'] ?? ($option['name'] ?? 'Unknown') : $option;
                @endphp
                <option value="{{ $val }}" {{ in_array((string) $val, $currentValues, true) ? 'selected' : '' }}>
                    {{ $text }}
                </option>
            @endforeach
        </select>
    </div>
    <x-input-error :messages="$errors->get($dotName)" class="mt-1" />
</div>

@once
    @push('styles')
        <style>
            .select2-container {
                width: 100% !important;
            }

            /* =========================================
                       YOUR ORIGINAL SINGLE SELECTION STYLES
                       ========================================= */
            .select2-container--default .select2-selection--single {
                background-color: #F1F3F5;
                border: 1px solid #E2E6EA;
                border-radius: 12px;
                height: 48px;
                display: flex;
                align-items: center;
                transition: all 0.25s ease;
                outline: none;
                width: 100%;
            }

            .select2-container--default.select2-container--open .select2-selection--single,
            .select2-container--default.select2-container--focus .select2-selection--single {
                border-color: #FF6A00;
                background-color: #fff;
            }

            .select2-container--default .select2-selection--single .select2-selection__rendered {
                color: #0D1828;
                font-size: 18px;
                /* Matches your text-lg */
                font-weight: 400;
                padding-left: 16px;
                padding-right: 32px;
                line-height: normal;
            }

            .select2-container--default .select2-selection--single .select2-selection__placeholder {
                color: #8D9BAD;
            }

            .select2-container--default .select2-selection--single .select2-selection__arrow {
                height: 46px;
                right: 12px;
            }

            .select2-container--default .select2-selection--single .select2-selection__arrow b {
                border-color: #8D9BAD transparent transparent transparent;
            }

            .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
                border-color: transparent transparent #8D9BAD transparent;
            }

            .select2-selection__clear span {
                font-size: 30px;
                position: absolute;
                left: 10px;
                top: 50%;
                font-weight: 300;
                transform: translateY(-53%);
                color: red;
            }

            /* =========================================
                       PREMIUM MULTIPLE SELECTION STYLES
                       ========================================= */
            .select2-container--default .select2-selection--multiple {
                background-color: #F1F3F5;
                border: 1px solid #E2E6EA;
                border-radius: 12px;
                min-height: 48px;
                transition: all 0.25s ease;
                outline: none;
                display: flex;
                align-items: center;
                width: 100%;
            }

            .select2-container--default.select2-container--open .select2-selection--multiple,
            .select2-container--default.select2-container--focus .select2-selection--multiple {
                border-color: #FF6A00;
                background-color: #fff;
            }

            /* Wrapper for the tags and search input */
            .select2-container--default .select2-selection--multiple .select2-selection__rendered {
                display: flex;
                flex-wrap: wrap;
                gap: 6px;
                padding: 6px 12px;
                margin: 0;
                list-style: none;
                width: 100%;
                align-items: center;
            }

            /* The tag/pill design */
            .select2-container--default .select2-selection--multiple .select2-selection__choice {
                background-color: #ffffff;
                border: 1px solid #E2E6EA;
                border-radius: 20px;
                color: #0D1828;
                padding: 4px 12px;
                margin: 0 !important;
                font-size: 14px;
                font-weight: 500;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.03);
                display: flex;
                align-items: center;
                flex-direction: row-reverse;
                gap: 8px;
                transition: all 0.2s ease;
            }

            .select2-container--default .select2-selection--multiple .select2-selection__choice:hover {
                border-color: #FF6A00;
                box-shadow: 0 2px 6px rgba(251, 191, 36, 0.15);
            }

            /* The little 'x' on the tag */
            .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
                color: #8D9BAD;
                border: none;
                background: transparent;
                font-size: 18px;
                line-height: 1;
                padding: 0;
                margin: 0;
                font-weight: 400;
                transition: color 0.2s;
            }

            .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
                color: #EF4444;
                background: transparent;
            }

            /* Hide the big red clear button in multiple mode to prevent layout breaks */
            .select2-container--default .select2-selection--multiple .select2-selection__clear {
                display: none;
            }

            /* The typing cursor / search box area */
            .select2-search--inline {
                display: flex;
                align-items: center;
                margin: 0 !important;
            }

            .select2-search--inline .select2-search__field {
                margin: 0 !important;
                font-size: 15px;
                color: #0D1828;
                font-family: inherit;
                height: 28px;
            }

            /* =========================================
                       SHARED DROPDOWN & ERROR STYLES
                       ========================================= */
            .has-error .select2-selection--single,
            .has-error .select2-selection--multiple {
                border-color: #EF4444 !important;
            }

            .select2-dropdown {
                border-color: #E2E6EA;
                border-radius: 12px;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
                overflow: hidden;
                z-index: 9999;
                margin-top: 4px;
            }

            .select2-search--dropdown .select2-search__field {
                border: 1px solid #E2E6EA;
                border-radius: 8px;
                padding: 8px 12px;
                outline: none;
            }

            .select2-search--dropdown .select2-search__field:focus {
                border-color: #FF6A00;
            }

            .select2-results__option {
                padding: 10px 16px;
                font-size: 15px;
                color: #0D1828;
                transition: 0.2s;
            }

            .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
                background-color: #FEF3C7;
                color: #D9AE00;
            }

            .select2-container--default .select2-results__option--selected {
                background-color: #FFFBEB;
                color: #0D1828;
                font-weight: 500;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            (function() {
                function initYoolaSelect2(root = document) {
                    if (typeof jQuery === 'undefined' || !$.fn.select2) {
                        return;
                    }

                    $(root).find('.yoola-select2').each(function() {
                        const $select = $(this);

                        if ($select.hasClass('select2-hidden-accessible')) {
                            return;
                        }

                        $select.select2({
                            placeholder: $select.data('placeholder') || 'Select...',
                            allowClear: ! $select.prop('multiple'),
                            width: '100%',
                            minimumResultsForSearch: 0
                        });
                    });

                    @if ($errors->any())
                        $(root).find('.yoola-select2').each(function() {
                            const name = $(this).attr('name').replace('[]', '').replace('[', '.').replace(']', '');
                            const errors = @json($errors->keys());
                            if (errors.includes(name)) {
                                $(this).next('.select2-container').addClass('has-error');
                            }
                        });
                    @endif
                }

                window.initYoolaSelect2 = initYoolaSelect2;

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', function() {
                        initYoolaSelect2();
                    });
                } else {
                    initYoolaSelect2();
                }

                document.addEventListener('modalLoaded', function(event) {
                    initYoolaSelect2(event.target || document);
                });

                window.addEventListener('pageshow', function() {
                    initYoolaSelect2();
                });
            })();
        </script>
    @endpush
@endonce
