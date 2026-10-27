<div class="flex flex-wrap gap-2">
    @forelse ($user->roles as $role)
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#FFFBEB] text-[#B45309]">
            {{ $role->name }}
        </span>
    @empty
        <span class="text-sm text-[#8D9BAD]">{{ __('No roles assigned') }}</span>
    @endforelse
</div>
