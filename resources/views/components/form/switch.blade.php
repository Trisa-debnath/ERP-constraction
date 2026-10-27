@props([
    'name',
    'title' => '',
    'value' => '',
    'onLabel' => 'active',
    'offLabel' => 'deactive',
    'badge' => '',
    'statusArray' => [],
    'statusColors' => [
        'active' => '#10B981', // Emerald 500 (Green)
        'deactive' => '#EF4444', // Red 500
        'pending' => '#FBAE6F', // Orange
        'submitted' => '#3B82F6', // Blue
        'draft' => '#6B7280', // Gray
    ],
    'req' => false,
    'col' => 'col-span-12 md:col-span-6',
])

@php
    $id = uniqid('switch_', true);
    $dotName = str_replace(['[', ']'], ['.', ''], $name);

    // Check old value first, fallback to passed value
    $currentVal = old($dotName, $value);
    $isChecked = $currentVal === 'active' || $currentVal === true || $currentVal === $onLabel;

    $currentLabel = $currentVal;
    if (empty($statusArray)) {
        $currentLabel = $isChecked ? $onLabel : $offLabel;
    }

    // Determine initial color (Fallback to green/red if not in array)
    $customColor = $statusColors[$currentLabel] ?? ($isChecked ? '#10B981' : '#EF4444');
@endphp

<div class="{{ $col }} space-y-2">
    @if ($title)
        <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">
            {{ __($title) }}
            @if ($req)
                <span class="text-[#EF4444] not-italic">*</span>
            @endif
        </label>
    @endif

    <div class="flex items-center gap-3">
        {{-- Hidden input ensures a value is ALWAYS sent to the backend, even when unchecked --}}
        <input type="hidden" name="{{ $name }}" id="{{ $id }}_hidden" value="{{ $currentLabel }}">

        <label class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" id="{{ $id }}_checkbox" class="sr-only peer"
                data-status-array='@json($statusArray)' data-status-colors='@json($statusColors)'
                data-on-label="{{ $onLabel }}" data-off-label="{{ $offLabel }}" @checked($isChecked)>

            {{-- Tailwind Switch UI --}}
            <div
                class="w-11 h-6 bg-[#E2E6EA] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-[#C5CDD5] after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#FF6A00]">
            </div>
        </label>

        {{-- Dynamic Badge --}}
        @if ($badge)
            <span class="px-3 py-[2px] text-[13px] font-medium text-white rounded-full transition-colors duration-300"
                id="{{ $id }}_badge" style="background-color: {{ $customColor }}">
                {{ ucfirst($currentLabel) }}
            </span>
        @endif
    </div>

    <x-input-error :messages="$errors->get($dotName)" class="mt-1" />
</div>

@once
    @push('scripts')
        <script>
            "use strict";
            document.addEventListener("DOMContentLoaded", function() {
                // Event delegation handles multiple switches on the same page efficiently
                document.body.addEventListener('change', function(e) {
                    if (e.target && e.target.type === 'checkbox' && e.target.id.startsWith('switch_')) {
                        const checkbox = e.target;
                        const baseId = checkbox.id.replace('_checkbox', '');
                        const hiddenInput = document.getElementById(`${baseId}_hidden`);
                        const badge = document.getElementById(`${baseId}_badge`);

                        // ONLY abort if the hidden input is missing
                        if (!hiddenInput) return;

                        const statusArray = JSON.parse(checkbox.dataset.statusArray || "[]");
                        const statusColors = JSON.parse(checkbox.dataset.statusColors || "{}");
                        const onLabel = checkbox.dataset.onLabel;
                        const offLabel = checkbox.dataset.offLabel;

                        let newLabel;

                        if (statusArray.length > 0) {
                            let currentIndex = statusArray.indexOf(hiddenInput.value);
                            let nextIndex = (currentIndex + 1) % statusArray.length;
                            newLabel = statusArray[nextIndex];
                        } else {
                            newLabel = checkbox.checked ? onLabel : offLabel;
                        }

                        // 1. Always Update Hidden Input
                        hiddenInput.value = newLabel;

                        // 2. Only update Badge Text & Color IF the badge exists
                        if (badge) {
                            badge.textContent = newLabel.charAt(0).toUpperCase() + newLabel.slice(1);
                            badge.style.backgroundColor = statusColors[newLabel] || (checkbox.checked ?
                                '#10B981' : '#EF4444');
                        }
                    }
                });
            });
        </script>
    @endpush
@endonce
