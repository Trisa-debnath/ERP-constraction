<div class="flex items-center gap-2">
    @can('admin.system-log.show')
    <a href="{{ route('admin.system-log.show', $log->id) }}"
       class="w-8 h-8 rounded-full bg-[#DBEAFE] hover:bg-[#BFDBFE] flex items-center justify-center transition"
       title="{{ __('View') }}">
        <i class="fa-solid fa-eye text-[#1D4ED8] text-xs"></i>
    </a>
    @endcan
</div>
