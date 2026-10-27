<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $user->is_active ? 'bg-[#ECFDF3] text-[#027A48]' : 'bg-[#FEF3F2] text-[#B42318]' }}">
    {{ $user->is_active ? __('Active') : __('Inactive') }}
</span>
