<div class="flex items-center gap-3 justify-center">
    @can('admin.departments.update')
        <a href="{{ route('admin.departments.edit', $department) }}" class="text-blue-600" title="{{ __('Edit') }}">
            <i class="fas fa-pen text-xs"></i>
        </a>
    @endcan
    @can('admin.departments.archive')
        <a href="{{ route('admin.departments.archive', $department) }}" class="text-[#B45309]" title="{{ __('Archive') }}">
            <i class="fa-solid fa-box-archive text-xs"></i>
        </a>
    @endcan
</div>
