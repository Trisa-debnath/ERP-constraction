<div class="flex items-center gap-2">
    @can('admin.admin-employee.update')
        <a href="{{ route('admin.admin-employee.edit', $employee->id) }}"
            class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M16.862 4.487a2.1 2.1 0 1 1 2.97 2.97L8.582 18.707 4 20l1.293-4.582L16.862 4.487z" />
            </svg>
            {{ __('Edit') }}
        </a>
    @endcan

    @can('admin.admin-employee.destroy')
        @if ($employee->id !== auth()->id())
            <form class="emp-delete-form" data-name="{{ $employee->name }}"
                  action="{{ route('admin.admin-employee.destroy', $employee->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="button" onclick="confirmDeleteEmployee(this)"
                    class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-medium rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 7l-.867 12.142A2 2 0 0 1 16.138 21H7.862a2 2 0 0 1-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1H5" />
                    </svg>
                    {{ __('Delete') }}
                </button>
            </form>
        @endif
    @endcan
</div>
