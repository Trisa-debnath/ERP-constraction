<div class="flex items-center gap-3">
    @can('admin.attendance.records.show')
        <a href="{{ route('admin.attendance.records.show', $record) }}" class="text-slate-700 hover:text-blue-600">{{ __('View') }}</a>
    @endcan
    @can('admin.attendance.records.update')
        <a href="{{ route('admin.attendance.records.edit', $record) }}" class="text-slate-700 hover:text-blue-600">{{ __('Edit') }}</a>
    @endcan
</div>
