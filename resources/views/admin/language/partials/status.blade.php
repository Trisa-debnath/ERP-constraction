@php
    $defaultLocale = trim((string) env('APP_LOCALE', config('app.locale', 'en')));
@endphp

@if ($language->name === $defaultLocale)
    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold
                   bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200 shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd"
                d="M16.704 5.29a1 1 0 010 1.42l-7.2 7.2a1 1 0 01-1.415 0l-3-3a1 1 0 111.414-1.42l2.293 2.294 6.493-6.494a1 1 0 011.415 0z"
                clip-rule="evenodd" />
        </svg>
        {{ __('Default') }}
    </span>
@else
    @can('admin.language.setDefault')
        <a href="{{ route('admin.language.setDefault', $language->id) }}" class="js-set-default inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold
                      bg-gradient-to-r from-blue-500 to-indigo-500 text-white shadow-sm
                      hover:from-blue-600 hover:to-indigo-600 focus:outline-none focus:ring-2 focus:ring-blue-300
                      active:scale-[0.98] transition-all duration-200" data-language-title="{{ $language->title }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" />
            </svg>
            {{ __('Set Default') }}
        </a>
    @endcan
@endif
