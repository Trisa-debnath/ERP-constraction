@props([
    'name',
    'inputId' => null,
    'label' => '',
    'type' => 'text',
    'value' => null,
    'placeholder' => '',
    'req' => false,
    'col' => 'col-span-12 md:col-span-6', // Default to your design
    'icon' => null,
    'small' => '',
    'togglePassword' => false,
    'mb' => 'mb-6',
])

@php
    $dotName = str_replace(['[', ']'], ['.', ''], $name);
    $safeId = $inputId ?? str_replace(['[', ']'], '_', $name);
    $finalValue = old($dotName, $value);

    $hasError = $errors->has($dotName);
    // Design matching your hex codes
    $baseBorder = $hasError ? 'border-red-500' : 'border-[#E2E6EA]';
    $canTogglePassword = $togglePassword && $type === 'password';

    // Smart icon detection (matches your sidebar logic)
    $isImageIcon = $icon && (str_contains($icon, '/') || str_contains($icon, '.svg') || str_contains($icon, '.png'));
    $iconSrc = $isImageIcon ? (str_starts_with($icon, 'http') ? $icon : asset($icon)) : null;
@endphp

<div class="{{ $col }} space-y-2 {{ $mb }}">
    @if ($label)
        <label for="{{ $safeId }}"
            class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">
            {{ __($label) }}
            @if ($req)
                <span class="text-red-500 not-italic">*</span>
            @endif
        </label>
    @endif

    <div class="relative flex items-center">
        <input type="{{ $type }}" name="{{ $name }}" id="{{ $safeId }}" value="{{ $finalValue }}"
            placeholder="{{ __($placeholder) }}" {{ $req ? 'required' : '' }}
            {{ $attributes->merge([
                'class' =>
                    "w-full h-11 md:h-12 px-4 rounded-xl border {$baseBorder} bg-[#F1F3F5] text-[#4A5568] placeholder:text-[#8D9BAD] outline-none focus:border-[#FF6A00] focus:bg-white transition-all duration-200" .
                    ($icon ? ' pl-12' : '') .
                    ($canTogglePassword ? ' pr-12' : ''),
            ]) }} />

        {{-- Render Icon (Image OR FontAwesome) --}}
        @if ($icon)
            <div class="absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none w-5 h-5 flex items-center justify-center text-[#8D9BAD]">
                @if ($iconSrc)
                    <img src="{{ $iconSrc }}" alt="{{ __('icon') }}" class="max-w-full h-auto">
                @else
                    <i class="{{ $icon }}"></i>
                @endif
            </div>
        @endif

        @if ($canTogglePassword)
            <button type="button"
                class="absolute right-4 top-1/2 -translate-y-1/2 text-[#8D9BAD]"
                data-password-toggle
                data-target="{{ $safeId }}"
                aria-label="{{ __('Toggle password visibility') }}">
                <i class="fa-regular fa-eye-slash" data-eye-closed></i>
                <i class="fa-regular fa-eye hidden" data-eye-open></i>
            </button>
        @endif
    </div>

    {{-- Helper Text moved OUTSIDE the flex wrapper so it sits below the input --}}
    @if ($small)
        <small class="block text-xs text-[#8D9BAD] mt-1">{{ __($small) }}</small>
    @endif

    {{-- Validation Error --}}
    @if ($hasError)
        <p class="text-red-500 text-xs mt-1">{{ $errors->first($dotName) }}</p>
    @endif
</div>

@once
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('[data-password-toggle]').forEach(function(toggle) {
                    if (toggle.dataset.passwordToggleReady === '1') {
                        return;
                    }

                    toggle.dataset.passwordToggleReady = '1';
                    toggle.addEventListener('click', function() {
                        const target = document.getElementById(toggle.dataset.target);

                        if (!target) {
                            return;
                        }

                        const isPassword = target.type === 'password';
                        const closedEye = toggle.querySelector('[data-eye-closed]');
                        const openEye = toggle.querySelector('[data-eye-open]');

                        target.type = isPassword ? 'text' : 'password';
                        closedEye?.classList.toggle('hidden');
                        openEye?.classList.toggle('hidden');
                    });
                });
            });
        </script>
    @endpush
@endonce
