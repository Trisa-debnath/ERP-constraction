@props([
    'name',
    'label' => '',
    'options' => [
        'mon' => 'Mon',
        'tue' => 'Tue',
        'wed' => 'Wed',
        'thu' => 'Thu',
        'fri' => 'Fri',
        'sat' => 'Sat',
        'sun' => 'Sun',
    ], // Defaults to days of the week!
    'selected' => [],
    'req' => false,
    'col' => 'col-span-12',
])

@php
    // Clean up array notation for validation (e.g., 'days[]' becomes 'days')
    $dotName = str_replace(['[]', '[', ']'], ['', '.', ''], $name);
    $currentValue = old($dotName, $selected);

    // Standardize to array for safe in_array checking
    if ($currentValue instanceof \Illuminate\Support\Collection) {
        $currentValue = $currentValue->toArray();
    } elseif (!is_array($currentValue) && $currentValue !== null) {
        $currentValue = [$currentValue];
    } elseif ($currentValue === null) {
        $currentValue = [];
    }
@endphp

<div class="{{ $col }} space-y-2 mb-6">
    @if ($label)
        <label class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">
            {{ __($label) }}
            @if ($req)
                <span class="text-[#EF4444] not-italic">*</span>
            @endif
        </label>
    @endif

    <div class="flex flex-wrap gap-2 justify-center lg:justify-start pt-1">
        @foreach ($options as $val => $text)
            <label class="cursor-pointer">
                <input type="checkbox" name="{{ $name }}" value="{{ $val }}" class="hidden peer"
                    {{ in_array($val, $currentValue) ? 'checked' : '' }}>

                {{-- Changed w- to min-w- and added px-2 so it neatly expands if translated to longer words --}}
                <div
                    class="min-w-[50px] lg:min-w-[68px] px-4 h-9 lg:h-12 flex items-center justify-start rounded-full border border-[#E2E6EA] text-[#8D9BAD] font-medium transition-all peer-checked:bg-[#FFFBEB] peer-checked:border-[#FF6A00] peer-checked:text-[#FF6A00] text-[14px] lg:text-base">
                    {{ __($text) }}
                </div>
            </label>
        @endforeach
    </div>

    {{-- Validation Error Display --}}
    <x-input-error :messages="$errors->get($dotName)" class="mt-1" />
</div>
