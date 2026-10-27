@props([
    'name', // The database column for the phone number (e.g., 'phone')
    'codeName' => 'country_code', // The database column for the dial code (e.g., 'country_code')
    'id' => null,
    'label' => '',
    'value' => '', // The actual phone number
    'codeValue' => '', // The +880 part
    'req' => false,
    'col' => 'col-span-12 md:col-span-6',
])

@php
    $dotName = str_replace(['[', ']'], ['.', ''], $name);
    $dotCodeName = str_replace(['[', ']'], ['.', ''], $codeName);

    $id = $id ?? str_replace(['[', ']'], ['_', ''], $name);

    // Retrieve old data if validation fails, otherwise use provided DB values
    $phoneVal = old($dotName, $value);
    $codeVal = old($dotCodeName, $codeValue);
@endphp

<div class="{{ $col }} space-y-2 mb-6">
    @if ($label)
        <label for="{{ $id }}_display" class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">
            {{ __($label) }}
            @if ($req)
                <span class="text-[#EF4444] not-italic">*</span>
            @endif
        </label>
    @endif

    <div class="phone-input-container relative focus-within:z-[99]">
        {{-- 1. HIDDEN INPUT FOR COUNTRY CODE (+880) --}}
        <input type="hidden" id="{{ $id }}_code" name="{{ $codeName }}" value="{{ $codeVal }}">

        {{-- 2. HIDDEN INPUT FOR CLEAN PHONE NUMBER (1712345678) --}}
        <input type="hidden" id="{{ $id }}_phone" name="{{ $name }}" value="{{ $phoneVal }}">

        {{-- 3. VISIBLE INPUT (No name attribute, strictly for UI and user typing) --}}
        <input type="tel" id="{{ $id }}_display"
            data-req="{{ $req ? 'true' : 'false' }}"
            value="{{ $phoneVal }}"
            autocomplete="tel-national"
            {{ $attributes->merge([
                'class' => "iti-phone-input outline-none " . ($errors->has($dotName) ? 'border-red-500' : '')
            ]) }}>

        {{-- Custom Error Message Container --}}
        <div id="error-{{ $id }}_display" class="text-red-500 text-xs mt-1 hidden"></div>
        <x-input-error :messages="$errors->get($dotName)" class="mt-1" />
        <x-input-error :messages="$errors->get($dotCodeName)" class="mt-1" />
    </div>
</div>

@once
    @push('styles')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.6.0/build/css/intlTelInput.min.css">
        <style>
            /* Yoola Design Overrides for intl-tel-input */
            .iti__country-container { background: #fff; z-index: 9; padding-right: 0; padding: 0 8px; border: 1px solid #E2E6EA; border-right: none; border-radius: 14px 0 0 14px; }
            .iti { width: 100%; display: block; }
            .iti input { width: 100%; height: 48px; border-radius: 14px !important; padding-left: 110px !important; padding-right: 16px; background-color: #F1F3F5; border: 1px solid #E2E6EA; font-size: 15px; color: #0D1828; transition: all 0.25s ease; }
            .iti:focus-within input { border-color: #FF6A00; background-color: #fff; }
            .iti:focus-within .iti__selected-flag, .iti:focus-within .iti__country-container { border-color: #FF6A00; background-color: #fff; }
            .iti input, .iti__country-container, .iti__selected-flag { transition: all 0.25s ease; }
            .iti__selected-flag { padding: 0 12px; border-radius: 14px 0 0 14px; }
            .iti__selected-flag:hover { background-color: #f9fafb; }
            .iti__country-list { z-index: 9999 !important; background-color: #fff; border-radius: 12px; border: 1px solid #E2E6EA; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08); margin-top: 6px; }
            .iti__country { padding: 10px 14px; font-size: 14px; transition: 0.2s; }
            .iti__country:hover { background-color: #F1F3F5; }
            .iti__country.iti__highlight { background-color: #FEF3C7; }
            .iti__dial-code { color: #8D9BAD; }
            .iti__arrow { border-top-color: #8D9BAD; }
            .iti input.iti__search-input { padding-left: 16px !important; outline: none; }
            .iti--inline-dropdown .iti__dropdown-content { position: absolute; z-index: 2; margin-top: 3px; margin-left: calc(var(--iti-border-width) * -1); border: var(--iti-border-width) solid var(--iti-border-color); box-shadow: 1px 1px 4px rgba(0, 0, 0, .2); padding: 8px; border-radius: 8px; margin-left: -9px; }
        </style>
    @endpush

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.6.0/build/js/intlTelInput.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ITI_CONFIG = {
                    initialCountry: "bd",
                    separateDialCode: true,
                    autoPlaceholder: "polite",
                    dropdownContainer: document.body,
                    loadUtilsOnInit: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.6.0/build/js/utils.js",
                };

                window.initYoolaPhone = function(input) {
                    if (!input || input.hasAttribute('data-initialized')) return;

                    const hiddenCodeInput = document.getElementById(input.id.replace('_display', '_code'));
                    const hiddenPhoneInput = document.getElementById(input.id.replace('_display', '_phone'));
                    const errorContainer = document.getElementById('error-' + input.id);

                    // SMART INIT: If editing data, inject the +code into the input temporarily.
                    // intlTelInput will detect the code, select the right flag, and instantly strip the code back out.
                    if (hiddenCodeInput.value && input.value && !input.value.startsWith('+')) {
                        let prefix = hiddenCodeInput.value.startsWith('+') ? hiddenCodeInput.value : '+' + hiddenCodeInput.value;
                        input.value = prefix + input.value;
                    }

                    const iti = window.intlTelInput(input, ITI_CONFIG);
                    input.setAttribute('data-initialized', 'true');

                    // SYNC FUNCTION: Splits the data into your two separate hidden inputs
                    const syncHiddenInputs = () => {
                        // 1. Update the country code (e.g., +880)
                        const countryData = iti.getSelectedCountryData();
                        if (countryData && countryData.dialCode) {
                            hiddenCodeInput.value = '+' + countryData.dialCode;
                        }

                        // 2. Update the phone number (strip spaces/hyphens so DB is clean)
                        if (input.value.trim() === '') {
                            hiddenPhoneInput.value = '';
                        } else {
                            hiddenPhoneInput.value = input.value.replace(/[\s\-\(\)]/g, '');
                        }
                    };

                    // Sync instantly when user types or changes the flag
                    input.addEventListener('input', syncHiddenInputs);
                    input.addEventListener('countrychange', syncHiddenInputs);

                    // Run once on load to establish baseline
                    syncHiddenInputs();

                    // Validation Logic
                    input.addEventListener('blur', function() {
                        if (input.value.trim()) {
                            if (iti.isValidNumber()) {
                                input.classList.remove('border-red-500');
                                errorContainer?.classList.add('hidden');
                            } else {
                                input.classList.add('border-red-500');
                                if(errorContainer) {
                                    errorContainer.textContent = "Invalid phone number";
                                    errorContainer.classList.remove('hidden');
                                }
                            }
                        } else {
                            input.classList.remove('border-red-500');
                            errorContainer?.classList.add('hidden');
                        }
                    });
                };

                document.querySelectorAll('.iti-phone-input').forEach(window.initYoolaPhone);
            });
        </script>
    @endpush
@endonce
