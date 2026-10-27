{{--
    Universal Delete Action Button Component

    This component provides a consistent delete button that works with any entity.
    It automatically detects the entity type from the route and reloads the appropriate DataTable.

    Usage:
       <x-hrm::action-delete :route="route('hrm.departments.destroy', $department->id)" />
       <x-hrm::action-delete :route="route('hrm.sections.destroy', $section->id)" />
       <x-hrm::action-delete :route="route('hrm.employees.destroy', $employee->id)" />

    The component will automatically:
    - Extract entity name from URL (e.g., /hrm/department/123 → 'department')
    - Generate DataTable ID (e.g., 'department' → 'departmentDataTable')
    - Handle delete with proper confirmation and reload

    Props:
    - route (required): The delete route URL
    - title (optional): Custom button title (default: 'Delete')
    - disabled (optional): Disable the button (default: false)
--}}

@props([
    'route' => null,
    'title' => null,
    'disabled' => false,
])

@php
    // Define action types with their respective configurations
    $actionTypes = [
        'delete' => [
            'icon' => 'fas fa-trash',
            'bgClass' => 'bg-red-50',
            'textClass' => 'text-red-600',
            'hoverClass' => 'hover:bg-red-100',
            'title' => 'Delete',
        ],
    ];

    // Get configuration for the specified type
    $config = $actionTypes['delete'];

    // Use custom title if provided, otherwise use default from config
    $buttonTitle = $title ?? $config['title'];

    // Automatically detect entity name from route URL
    $autoEntityName = 'dataTable'; // default fallback

    // Extract entity from URL path dynamically
    // Pattern: /hrm/{entity}/{id} or /hrm/{entity}/{id}/destroy
    if (preg_match('/\/hrm\/([^\/]+)\/\d+/', $route, $matches)) {
        // e.g., '/hrm/department/123' -> 'department'
        //       '/hrm/leave-type/5' -> 'leave-type'
        $entityFromUrl = $matches[1];

        // Handle plural forms: remove trailing 's' if present
        // 'departments' -> 'department', 'employees' -> 'employee'
        // But keep singular forms as is: 'department' -> 'department'
        if (str_ends_with($entityFromUrl, 's')) {
            $autoEntityName = rtrim($entityFromUrl, 's');
        } else {
            $autoEntityName = $entityFromUrl;
        }

    }

    // Construct a safe delete function call
    $safeRoute = addslashes((string) $route);
    $safeEntityName = addslashes((string) $autoEntityName);
    $onclick = "deleteRecord('{$safeRoute}', '{$safeEntityName}')";

    // Build base classes
    $baseClasses = "inline-flex items-center justify-center rounded-lg transition-all duration-200 {$config['bgClass']} {$config['textClass']} {$config['hoverClass']}";

    if ($disabled) {
        $baseClasses .= ' opacity-50 cursor-not-allowed pointer-events-none';
    } else {
        $baseClasses .= ' cursor-pointer';
    }

    // Merge with any additional classes from attributes
    $classes = $attributes->get('class', '');
    $finalClasses = trim("{$baseClasses} {$classes}");
@endphp


<button type="button" @if ($onclick && !$disabled) onclick="{{ $onclick }}" @endif title="{{ $buttonTitle }}"
    class="{{ $finalClasses }}" @if ($disabled) disabled @endif {{ $attributes->except(['class']) }}>
    <i class="{{ $config['icon'] }} text-xs"></i>
</button>
