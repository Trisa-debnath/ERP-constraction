<div class="flex items-center gap-3 justify-center">
    @can('admin.employees.show')
        <a href="{{ route('admin.employees.show', $employee) }}" class="text-sky-600" title="{{ __('View') }}">
            <i class="fas fa-eye text-xs"></i>
        </a>
    @endcan
    @can('admin.employees.update')
        <a href="{{ route('admin.employees.edit', $employee) }}" class="text-blue-600" title="{{ __('Edit') }}">
            <i class="fas fa-pen text-xs"></i>
        </a>
    @endcan
    @can('admin.employees.archive')
        <a href="{{ route('admin.employees.archive', $employee) }}" class="text-[#B45309]" title="{{ __('Archive') }}">
            <i class="fa-solid fa-box-archive text-xs"></i>
        </a>
    @endcan
</div>
