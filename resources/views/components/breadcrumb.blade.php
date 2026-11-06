@props([
    'items' => [], // Array of breadcrumb items: [['label' => 'Label', 'url' => 'route']]
    'current' => '', // Current page label
])

<nav aria-label="breadcrumb" class="title flex items-center gap-2 hidden md:!flex text-sm">
    <a href="{{ route('admin.dashboard.index') }}"
        class="inline-flex items-center gap-1.5 font-medium text-slate-500 hover:text-blue-600 transition-colors whitespace-nowrap">
        <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        <span>{{ __('BuildAxis ERP') }}</span>
    </a>

    @foreach ($items as $item)
        <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
        </svg>

        @if (isset($item['url']))
            <a href="{{ $item['url'] }}"
                class="font-medium text-slate-500 hover:text-blue-600 transition-colors whitespace-nowrap">
                {{ __($item['label']) }}
            </a>
        @else
            <span class="font-medium text-slate-500 whitespace-nowrap">
                {{ __($item['label']) }}
            </span>
        @endif
    @endforeach

    @if ($current)
        <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
        </svg>

        <h4 class="font-semibold text-slate-900 whitespace-nowrap text-sm" aria-current="page">
            {{ __($current) }}
        </h4>
    @endif
</nav>
