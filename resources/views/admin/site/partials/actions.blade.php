<div class="dropdown relative flex justify-center">
    <button type="button" class="dropdown-btn inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[#E2E8F0] bg-white text-[#64748B] transition-all hover:bg-[#F8FAFC] hover:text-[#1E293B]">
        <i class="fa-solid fa-ellipsis-vertical text-xs"></i>
    </button>

    <div class="dropdown-menu absolute right-full top-0 z-30 mr-2 w-48 origin-right rounded-lg border border-[#E2E8F0] bg-white py-1 shadow-lg">
        @can('admin.sites.show')
            <a href="{{ route('admin.sites.show', $site) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-[#334155] hover:bg-[#F1F5F9]">
                <i class="fas fa-eye w-4 text-center text-xs text-sky-500"></i>
                {{ __('View') }}
            </a>
        @endcan
        @can('admin.sites.update')
            <a href="{{ route('admin.sites.edit', $site) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-[#334155] hover:bg-[#F1F5F9]">
                <i class="fas fa-pen w-4 text-center text-xs text-blue-500"></i>
                {{ __('Edit') }}
            </a>
        @endcan
        @can('admin.sites.toggleActive')
            <form action="{{ route('admin.sites.toggleActive', $site) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit"
                    class="flex w-full items-center gap-2 px-3 py-2 text-sm text-[#334155] hover:bg-[#F1F5F9] {{ $site->archived_at ? 'cursor-not-allowed opacity-50' : '' }}"
                    title="{{ $site->archived_at ? __('Restore this site before changing active state') : ($site->is_active ? __('Deactivate site') : __('Activate site')) }}"
                    {{ $site->archived_at ? 'disabled' : '' }}>
                    <i class="fa-solid fa-power-off w-4 text-center text-xs {{ $site->is_active ? 'text-[#15803D]' : 'text-[#B91C1C]' }}"></i>
                    {{ $site->is_active ? __('Deactivate') : __('Activate') }}
                </button>
            </form>
        @endcan
        @can('admin.sites.archive')
            <form action="{{ route('admin.sites.archive', $site) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit"
                    class="flex w-full items-center gap-2 px-3 py-2 text-sm text-[#334155] hover:bg-[#F1F5F9]"
                    title="{{ $site->archived_at ? __('Restore site') : __('Archive site') }}">
                    <i class="fa-solid {{ $site->archived_at ? 'fa-rotate-left' : 'fa-box-archive' }} w-4 text-center text-xs text-[#B45309]"></i>
                    {{ $site->archived_at ? __('Restore') : __('Archive') }}
                </button>
            </form>
        @endcan
        @can('admin.sites.destroy')
            <div class="my-1 border-t border-[#F1F5F9]"></div>
            <button type="button"
                onclick="deleteRecord('{{ addslashes(route('admin.sites.destroy', $site)) }}', 'site')"
                class="flex w-full items-center gap-2 px-3 py-2 text-sm text-[#B91C1C] hover:bg-red-50"
                title="{{ __('Delete') }}">
                <i class="fas fa-trash w-4 text-center text-xs text-red-500"></i>
                {{ __('Delete') }}
            </button>
        @endcan
    </div>
</div>
