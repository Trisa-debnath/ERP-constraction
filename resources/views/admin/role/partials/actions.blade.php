<div class="flex items-center gap-3">
    @can('admin.roles.update')
        <a href="{{ route('admin.roles.edit', $role->id) }}"
            class="inline-flex items-center justify-center rounded-lg transition-all duration-200 text-blue-600 hover:bg-blue-100"
            title="{{ __('Edit') }}">
            <i class="fas fa-pen text-xs"></i>
        </a>
    @endcan

    @if (! $role->is_system)
        @can('admin.roles.destroy')
            <x-action.delete :route="route('admin.roles.destroy', $role->id)" />
        @endcan
    @endif
</div>
