<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $role->is_system ? 'bg-[#DBEAFE] text-[#1D4ED8]' : 'bg-[#ECFDF3] text-[#027A48]' }}">
    {{ $role->is_system ? __('System') : __('Custom') }}
</span>
