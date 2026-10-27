@if ($employee->is_active)
    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">
        <span class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block"></span>
        {{ __('Active') }}
    </span>
@else
    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-600">
        <span class="w-1.5 h-1.5 rounded-full bg-red-400 inline-block"></span>
        {{ __('Inactive') }}
    </span>
@endif
