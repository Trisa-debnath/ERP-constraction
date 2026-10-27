<div class="flex items-center gap-3 justify-center">
    @can('admin.designations.update')
        <a href="{{ route('admin.designations.edit', $designation) }}" class="text-blue-600" title="{{ __('Edit') }}">
            <i class="fas fa-pen text-xs"></i>
        </a>
    @endcan
    @can('admin.designations.archive')
        <a href="{{ route('admin.designations.archive', $designation) }}" class="text-[#B45309]" title="{{ __('Archive') }}">
            <i class="fa-solid fa-box-archive text-xs"></i>
        </a>
    @endcan
</div>
