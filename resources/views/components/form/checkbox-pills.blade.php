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
        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider">
            {{ __($label) }}
            @if ($req)
                <span class="text-rose-500 not-italic">*</span>
            @endif
        </label>
    @endif

    <div class="flex flex-wrap gap-2 justify-center lg:justify-start pt-1">
        @foreach ($options as $val => $text)
            <label class="cursor-pointer">
                <input type="checkbox" name="{{ $name }}" value="{{ $val }}" class="hidden peer"
                    {{ in_array($val, $currentValue) ? 'checked' : '' }}>

                <div
                    class="min-w-[50px] lg:min-w-[68px] px-4 h-9 lg:h-11 flex items-center justify-start rounded-full border border-slate-200 text-slate-600 font-medium transition-all peer-checked:bg-blue-50 peer-checked:border-blue-600 peer-checked:text-blue-600 text-xs sm:text-sm">
                    {{ __($text) }}
                </div>
            </label>
        @endforeach
    </div>

    {{-- Validation Error Display --}}
    <x-input-error :messages="$errors->get($dotName)" class="mt-1" />
</div>
