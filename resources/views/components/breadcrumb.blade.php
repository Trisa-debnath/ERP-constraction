@props([
    'items' => [], // Array of breadcrumb items: [['label' => 'Label', 'url' => 'route']]
    'current' => '', // Current page label
])

{{-- Removed 'pb-4' so it centers perfectly with the hamburger menu --}}
<nav aria-label="breadcrumb" class="title flex items-center gap-[10px] hidden md:!flex">

    <a href="{{ route('admin.dashboard.index') }}"
        class="text-base font-normal text-[#8D9BAD] hover:text-[#0D1828] transition-colors whitespace-nowrap">
        {{ __('Construction Admin') }}
    </a>

    @foreach ($items as $item)
        <img src="{{ asset('admin/assets/img/icons/right-arrow.svg') }}" alt=">">

        @if (isset($item['url']))
            <a href="{{ $item['url'] }}"
                class="text-base font-normal text-[#8D9BAD] hover:text-[#0D1828] transition-colors whitespace-nowrap">
                {{ __($item['label']) }}
            </a>
        @else
            <span class="text-base font-normal text-[#8D9BAD] whitespace-nowrap">
                {{ __($item['label']) }}
            </span>
        @endif
    @endforeach

    @if ($current)
        <img src="{{ asset('admin/assets/img/icons/right-arrow.svg') }}" alt=">">

        <h4 class="text-base font-semibold text-[#0D1828] whitespace-nowrap" aria-current="page">
            {{ __($current) }}
        </h4>
    @endif

</nav>
