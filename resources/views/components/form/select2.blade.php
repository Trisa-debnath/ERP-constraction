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

<div class="{{ $col }} space-y-1.5">
    @if ($label)
        <label for="{{ $id }}"
            class="block text-xs font-semibold text-slate-600 uppercase tracking-wider">
            {{ __($label) }}
            @if ($req)
                <span class="text-rose-500">*</span>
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

            /* Single Selection Styles */
            .select2-container--default .select2-selection--single {
                background-color: #ffffff;
                border: 1px solid #cbd5e1;
                border-radius: 12px;
                height: 44px;
                display: flex;
                align-items: center;
                transition: all 0.15s ease;
                outline: none;
                width: 100%;
            }

            .select2-container--default.select2-container--open .select2-selection--single,
            .select2-container--default.select2-container--focus .select2-selection--single {
                border-color: #2563eb;
                background-color: #ffffff;
                box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
            }

            .select2-container--default .select2-selection--single .select2-selection__rendered {
                color: #0f172a;
                font-size: 14px;
                font-weight: 500;
                padding-left: 14px;
                padding-right: 32px;
                line-height: normal;
            }

            .select2-container--default .select2-selection--single .select2-selection__placeholder {
                color: #94a3b8;
                font-size: 14px;
                font-weight: 400;
            }

            .select2-container--default .select2-selection--single .select2-selection__arrow {
                height: 100%;
                right: 12px;
                display: flex;
                align-items: center;
            }

            .select2-container--default .select2-selection--single .select2-selection__arrow b {
                border-color: #64748b transparent transparent transparent;
                border-width: 5px 4px 0 4px;
            }

            .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
                border-color: transparent transparent #2563eb transparent;
                border-width: 0 4px 5px 4px;
            }

            /* Clear Button */
            .select2-container--default .select2-selection--single .select2-selection__clear {
                color: #94a3b8;
                font-size: 16px;
                margin-right: 20px;
                transition: color 0.15s;
            }

            .select2-container--default .select2-selection--single .select2-selection__clear:hover {
                color: #ef4444;
            }

            /* Multiple Selection Styles */
            .select2-container--default .select2-selection--multiple {
                background-color: #ffffff;
                border: 1px solid #cbd5e1;
                border-radius: 12px;
                min-height: 44px;
                transition: all 0.15s ease;
                outline: none;
                display: flex;
                align-items: center;
                width: 100%;
            }

            .select2-container--default.select2-container--open .select2-selection--multiple,
            .select2-container--default.select2-container--focus .select2-selection--multiple {
                border-color: #2563eb;
                background-color: #ffffff;
                box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
            }

            .select2-container--default .select2-selection--multiple .select2-selection__rendered {
                display: flex;
                flex-wrap: wrap;
                gap: 6px;
                padding: 4px 10px;
                margin: 0;
                list-style: none;
                width: 100%;
                align-items: center;
            }

            .select2-container--default .select2-selection--multiple .select2-selection__choice {
                background-color: #eff6ff;
                border: 1px solid #bfdbfe;
                border-radius: 8px;
                color: #1d4ed8;
                padding: 3px 10px;
                margin: 0 !important;
                font-size: 13px;
                font-weight: 500;
                display: flex;
                align-items: center;
                flex-direction: row-reverse;
                gap: 6px;
                transition: all 0.15s ease;
            }

            .select2-container--default .select2-selection--multiple .select2-selection__choice:hover {
                background-color: #dbeafe;
                border-color: #93c5fd;
            }

            .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
                color: #3b82f6;
                border: none;
                background: transparent;
                font-size: 15px;
                line-height: 1;
                padding: 0;
                margin: 0;
                font-weight: 600;
                transition: color 0.15s;
            }

            .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
                color: #ef4444;
                background: transparent;
            }

            .select2-container--default .select2-selection--multiple .select2-selection__clear {
                display: none;
            }

            .select2-search--inline {
                display: flex;
                align-items: center;
                margin: 0 !important;
            }

            .select2-search--inline .select2-search__field {
                margin: 0 !important;
                font-size: 14px;
                color: #0f172a;
                font-family: inherit;
                height: 26px;
            }

            /* Dropdown Menu Styles */
            .has-error .select2-selection--single,
            .has-error .select2-selection--multiple {
                border-color: #ef4444 !important;
            }

            .select2-dropdown {
                background-color: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 14px;
                box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.12), 0 8px 10px -6px rgba(15, 23, 42, 0.08);
                overflow: hidden;
                z-index: 9999;
                margin-top: 4px;
            }

            .select2-search--dropdown {
                padding: 8px;
            }

            .select2-search--dropdown .select2-search__field {
                border: 1px solid #cbd5e1;
                border-radius: 8px;
                padding: 7px 12px;
                outline: none;
                font-size: 13.5px;
                width: 100%;
            }

            .select2-search--dropdown .select2-search__field:focus {
                border-color: #2563eb;
                box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
            }

            .select2-results__option {
                padding: 8px 14px;
                font-size: 13.5px;
                color: #1e293b;
                transition: background-color 0.15s;
            }

            .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
                background-color: #eff6ff;
                color: #1d4ed8;
            }

            .select2-container--default .select2-results__option--selected {
                background-color: #dbeafe;
                color: #1e40af;
                font-weight: 600;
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
