@php
    $role = $employee->roles->first();
    $colors = [
        'admin'   => 'bg-purple-100 text-purple-700',
        'manager' => 'bg-blue-100 text-blue-700',
        'support' => 'bg-yellow-100 text-yellow-700',
    ];
    $color = $colors[$role?->name ?? ''] ?? 'bg-gray-100 text-gray-600';
@endphp

@if ($role)
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize {{ $color }}">
        {{ $role->name }}
    </span>
@else
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-400">
        {{ __('No role') }}
    </span>
@endif
