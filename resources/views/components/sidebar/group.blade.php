@props(['title'])

<div class="item mb-2.5 last:mb-0">
    <h4 class="px-2.5 pt-1.5 pb-1 text-[11px] font-semibold text-[#8D9BAD] tracking-wider uppercase select-none">
        {{ $title }}
    </h4>
    <ul class="sidebar-list">
        {{ $slot }}
    </ul>
</div>
