@props(['title'])

<div class="item mb-5">
    <h4 class="text-[#C5CDD5] text-xs font-semibold tracking-wide mb-2.5 uppercase">
        {{ $title }}
    </h4>
    <ul class="sidebar-list space-y-0.5">
        {{ $slot }}
    </ul>
</div>