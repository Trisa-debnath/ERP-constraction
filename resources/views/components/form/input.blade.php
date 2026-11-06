@props([
    'name',
    'inputId' => null,
    'label' => '',
    'type' => 'text',
    'value' => null,
    'placeholder' => '',
    'req' => false,
    'col' => 'col-span-12 md:col-span-6',
    'icon' => null,
    'small' => '',
    'togglePassword' => false,
    'mb' => 'mb-4',
])

@php
    $dotName = str_replace(['[', ']'], ['.', ''], $name);
    $safeId = $inputId ?? str_replace(['[', ']'], '_', $name);
    $finalValue = old($dotName, $value);

    $hasError = $errors->has($dotName);
    $baseBorder = $hasError ? 'border-rose-500 ring-1 ring-rose-500' : 'border-slate-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-100';
    $canTogglePassword = $togglePassword && $type === 'password';

    $isImageIcon = $icon && (str_contains($icon, '/') || str_contains($icon, '.svg') || str_contains($icon, '.png'));
    $iconSrc = $isImageIcon ? (str_starts_with($icon, 'http') ? $icon : asset($icon)) : null;
@endphp

<div class="{{ $col }} space-y-1.5 {{ $mb }}">
    @if ($label)
        <label for="{{ $safeId }}"
            class="block text-xs font-semibold text-slate-600 uppercase tracking-wider">
            {{ __($label) }}
            @if ($req)
                <span class="text-rose-500 not-italic">*</span>
            @endif
        </label>
    @endif

    <div class="relative flex items-center">
        <input type="{{ $type }}" name="{{ $name }}" id="{{ $safeId }}" value="{{ $finalValue }}"
            placeholder="{{ __($placeholder) }}" {{ $req ? 'required' : '' }}
            {{ $attributes->merge([
                'class' =>
                    "w-full h-11 px-4 rounded-xl border {$baseBorder} bg-white text-slate-900 placeholder:text-slate-400 text-sm outline-none transition-all duration-150" .
                    ($icon ? ' pl-11' : '') .
                    ($canTogglePassword ? ' pr-11' : ''),
            ]) }} />

        @if ($icon)
            <div class="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none w-5 h-5 flex items-center justify-center text-slate-400">
                @if ($iconSrc)
                    <img src="{{ $iconSrc }}" alt="{{ __('icon') }}" class="max-w-full h-auto">
                @else
                    <i class="{{ $icon }} text-sm"></i>
                @endif
            </div>
        @endif

        @if ($canTogglePassword)
            <button type="button"
                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors"
                data-password-toggle
                data-target="{{ $safeId }}"
                aria-label="{{ __('Toggle password visibility') }}">
                <i class="fa-regular fa-eye-slash" data-eye-closed></i>
                <i class="fa-regular fa-eye hidden" data-eye-open></i>
            </button>
        @endif
    </div>

    @if ($small)
        <small class="block text-xs text-slate-500 mt-1">{{ __($small) }}</small>
    @endif

    @if ($hasError)
        <p class="text-rose-500 text-xs mt-1 font-medium">{{ $errors->first($dotName) }}</p>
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
