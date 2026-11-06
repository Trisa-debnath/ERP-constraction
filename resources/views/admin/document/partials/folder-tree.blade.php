@php
    $currentQuery = request()->query();
@endphp

<div class="space-y-2">
    <a href="{{ route('admin.documents.index', array_merge($currentQuery, ['site' => $selectedSiteId, 'folder' => ''])) }}"
        class="flex items-center justify-between rounded-2xl border px-4 py-3 text-sm transition {{ blank($filters['folder']) ? 'border-blue-500 bg-blue-50 text-blue-700 font-medium' : 'border-[#E2E8F0] bg-white text-[#475467] hover:bg-[#F8FAFC]' }}">
        <span>{{ __('All Folders') }}</span>
        <span class="text-xs uppercase tracking-[0.08em]">{{ __('Site') }}</span>
    </a>

    <a href="{{ route('admin.documents.index', array_merge($currentQuery, ['site' => $selectedSiteId, 'folder' => 'root'])) }}"
        class="flex items-center justify-between rounded-2xl border px-4 py-3 text-sm transition {{ $filters['folder'] === 'root' ? 'border-blue-500 bg-blue-50 text-blue-700 font-medium' : 'border-[#E2E8F0] bg-white text-[#475467] hover:bg-[#F8FAFC]' }}">
        <span>{{ __('Root Documents') }}</span>
        <span class="text-xs uppercase tracking-[0.08em]">{{ __('Root') }}</span>
    </a>

    @forelse ($folders as $folder)
        @php
            $level = substr_count((string) $folder->path, '/');
            $isSelected = (string) $filters['folder'] === (string) $folder->id;
        @endphp
        <div>
            <a href="{{ route('admin.documents.index', array_merge($currentQuery, ['site' => $selectedSiteId, 'folder' => $folder->id])) }}"
                class="flex items-center justify-between rounded-2xl border px-4 py-3 text-sm transition {{ $isSelected ? 'border-blue-500 bg-blue-50 text-blue-700 font-medium' : 'border-[#E2E8F0] bg-white text-[#475467] hover:bg-[#F8FAFC]' }}"
                style="margin-left: {{ $level * 16 }}px">
                <span class="truncate">
                    @if ($level > 0)
                        {{ str_repeat('— ', $level) }}
                    @endif
                    {{ $folder->name }}
                </span>
                <span class="text-xs text-[#8D9BAD]">{{ __('Folder') }}</span>
            </a>
        </div>
    @empty
        <div class="rounded-2xl border border-dashed border-[#D6DEE6] bg-[#FAFBFC] px-4 py-6 text-center text-sm text-[#8D9BAD]">
            {{ __('No folders created for this site yet.') }}
        </div>
    @endforelse
</div>
