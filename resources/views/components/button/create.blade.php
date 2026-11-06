@props([
    'url' => '#',
    'modal' => 'crud_create',
    'text' => 'Create',
])

<a href="{{ $url }}" @if ($modal) onclick="toggleModal('{{ $modal }}')" @endif
    {{ $attributes->merge(['class' => 'bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs h-8 sm:h-8.5 px-3 sm:px-3.5 rounded-lg shadow-xs hover:shadow transition-all duration-200 ml-auto inline-flex items-center justify-center gap-1.5 whitespace-nowrap active:scale-95']) }}>
    <i class="fa-solid fa-plus text-[11px]"></i>
    <span>{{ __($text) }}</span>
</a>
