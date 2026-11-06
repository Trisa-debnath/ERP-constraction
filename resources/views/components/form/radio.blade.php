@props([
    'name',
    'label' => '',
    'options' => [],
    'selected' => null,
    'req' => false,
    'col' => 'col-span-12',
    'gridCols' => 'grid-cols-2',
])

@php
    $dotName = str_replace(['[', ']'], ['.', ''], $name);
    $currentValue = old($dotName, $selected);
@endphp

<div class="{{ $col }} space-y-2">
    @if ($label)
        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider">
            {{ __($label) }}
            @if ($req)
                <span class="text-[#EF4444] not-italic">*</span>
            @endif
        </label>
    @endif

    <div class="payment-grid grid {{ $gridCols }} gap-2">
        @foreach ($options as $value => $text)
            <label class="payment-item block h-full m-0">
                <input type="radio" name="{{ $name }}" class="hidden" value="{{ $value }}"
                    {{ $currentValue == $value ? 'checked' : '' }} {{ $req ? 'required' : '' }}>

                <div class="radio-card">
                    <div class="radio-circle flex-[0_0_auto]">
                        <div class="dot"></div>
                    </div>
                    <span class="text-[12px] lg:text-base">{{ $text }}</span>
                </div>
            </label>
        @endforeach
    </div>

    <x-input-error :messages="$errors->get($dotName)" class="mt-1" />
</div>

@once
    @push('styles')
        <style>
            /* Exact Yoola Radio Card Design */
            .radio-card {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                height: 56px;
                border-radius: 12px;
                border: 1px solid #E2E6EA;
                background: #F1F3F5;
                color: #8D9BAD;
                font-weight: 500;
                cursor: pointer;
                transition: 0.3s;
            }

            /* circle */
            .radio-circle {
                width: 18px;
                height: 18px;
                border-radius: 50%;
                border: 2px solid #E2E6EA;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            /* dot */
            .dot {
                width: 8px;
                height: 8px;
                border-radius: 50%;
                background: #2563EB;
                transform: scale(0);
                opacity: 0;
                transition: 0.3s;
            }

            /* checked state */
            .payment-item input:checked+.radio-card {
                border-color: #2563EB;
                background: #EFF6FF;
                color: #2563EB;
            }

            /* checked circle */
            .payment-item input:checked+.radio-card .radio-circle {
                border-color: #2563EB;
            }

            /* show dot */
            .payment-item input:checked+.radio-card .dot {
                transform: scale(1);
                opacity: 1;
            }
        </style>
    @endpush
@endonce
