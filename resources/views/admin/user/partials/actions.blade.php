<div class="flex items-center gap-3">
    @can('admin.users.update')
        <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-600" title="{{ __('Edit') }}">
            <i class="fas fa-pen text-xs"></i>
        </a>
    @endcan

    @can('admin.users.toggle')
        <a href="{{ route('admin.users.toggle', $user) }}" class="text-[#B45309]" title="{{ __('Toggle Status') }}">
            <i class="fa-solid fa-power-off text-xs"></i>
        </a>
    @endcan

    @can('admin.users.destroy')
        <x-action.delete :route="route('admin.users.destroy', $user)" />
    @endcan
</div>
