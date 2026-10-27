<div class="dropdown relative flex justify-center">
    <button type="button" class="dropdown-btn inline-flex h-8 w-8 items-center justify-center rounded-lg border border-[#E2E8F0] bg-white text-[#64748B] transition-all hover:bg-[#F8FAFC] hover:text-[#1E293B]">
        <i class="fa-solid fa-ellipsis-vertical text-xs"></i>
    </button>

    <div class="dropdown-menu absolute right-full top-0 z-[9999] mr-2 w-48 origin-right rounded-lg border border-[#E2E8F0] bg-white py-1 shadow-lg">
        <a href="{{ route('admin.projects.show', $project) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-[#334155] hover:bg-[#F1F5F9]">
            <i class="fas fa-eye w-4 text-center text-xs text-sky-500"></i>
            {{ __('View') }}
        </a>
        @can('admin.projects.update')
            <a href="{{ route('admin.projects.edit', $project) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-[#334155] hover:bg-[#F1F5F9]">
                <i class="fas fa-pen w-4 text-center text-xs text-blue-500"></i>
                {{ __('Edit') }}
            </a>
        @endcan
        @can('admin.projects.archive')
            <a href="{{ route('admin.projects.archive', $project) }}" class="flex items-center gap-2 px-3 py-2 text-sm text-[#334155] hover:bg-[#F1F5F9]" title="{{ $project->archived_at ? __('Restore') : __('Archive') }}">
                <i class="fa-solid {{ $project->archived_at ? 'fa-rotate-left' : 'fa-box-archive' }} w-4 text-center text-xs text-[#B45309]"></i>
                {{ $project->archived_at ? __('Restore') : __('Archive') }}
            </a>
        @endcan
        @can('admin.projects.destroy')
            <div class="my-1 border-t border-[#F1F5F9]"></div>
            <button type="button"
                onclick="deleteRecord('{{ addslashes(route('admin.projects.destroy', $project)) }}', 'project')"
                class="flex w-full items-center gap-2 px-3 py-2 text-sm text-[#B91C1C] hover:bg-red-50"
                title="{{ __('Delete') }}">
                <i class="fas fa-trash w-4 text-center text-xs text-red-500"></i>
                {{ __('Delete') }}
            </button>
        @endcan
    </div>
</div>
