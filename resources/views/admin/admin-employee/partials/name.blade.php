<div class="flex items-center gap-3 w-fit">
    <div class="shrink-0">
        <img src="{{ $employee->profile_photo ?? asset('admin/assets/img/default-avatar.png') }}"
             class="w-[46px] h-[46px] rounded-full object-cover border border-gray-100"
             alt="{{ $employee->name }}"
             onerror="this.src='{{ asset('admin/assets/img/default-avatar.png') }}'">
    </div>
    <div class="flex flex-col min-w-0">
        <h3 class="text-sm font-semibold text-[#2D3748] leading-tight truncate">
            {{ $employee->name }}
        </h3>
        <p class="text-[11px] font-normal text-[#718096] mt-0.5 whitespace-nowrap">
            {{ __('ID') }}-{{ str_pad((string) $employee->id, 3, '0', STR_PAD_LEFT) }}
            · {{ optional($employee->created_at)->format('M d, Y') }}
        </p>
    </div>
</div>
