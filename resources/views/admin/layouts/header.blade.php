<!-- header -->
@php
    $currentUser = auth()->user();
    $currentUserRole = $currentUser?->roleName();
    $currentUserPhoto = $currentUser?->profile_photo ?? asset('default/profile.jpg');
@endphp

<header class="header-area flex items-center justify-between gap-4 px-4 lg:px-6 py-3 bg-white border-b border-[#E2E6EA] sticky top-0 z-10">

    <!-- header left: menu toggle + page title -->
    <div class="left-content flex items-center gap-4 min-w-0 flex-shrink-0">
        <button class="sidebar-toggle-btn flex-shrink-0">
            <img src="{{ asset('admin/assets/img/icons/menu-burger.svg') }}" alt="">
        </button>
        @stack('breadcrumb')
    </div>

    <!-- header center: search -->
    <div class="hidden sm:block flex-1 max-w-xl">
        <form action="#">
            <div class="flex items-center gap-2.5 bg-white border border-[#E2E6EA] rounded-lg h-10 px-3.5 focus-within:border-[#CBD5E1] transition-colors">
                <i class="fa-solid fa-magnifying-glass text-[#8D9BAD] text-sm flex-shrink-0"></i>
                <input id="adminSidebarSearchInput" type="text"
                    placeholder="{{ __('Search projects, sites, materials, equipment...') }}"
                    class="flex-1 min-w-0 text-sm text-[#0F172A] placeholder-[#8D9BAD] bg-transparent outline-none border-none"
                    autocomplete="off">
                <span class="flex-shrink-0 text-[11px] text-[#8D9BAD] border border-[#E2E6EA] rounded px-1.5 py-0.5 bg-[#F8FAFC] font-mono leading-none select-none whitespace-nowrap">
                    Ctrl /
                </span>
            </div>
        </form>
    </div>

    <!-- header right: action icons + user -->
    <div class="right-content flex items-center gap-2.5 flex-shrink-0">

        <!-- Quick Create Button (BuildAxis style) -->
        <div class="relative hidden sm:block">
            <details class="group">
                <summary class="list-none cursor-pointer flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3.5 py-2 rounded-xl shadow-sm hover:shadow transition-all">
                    <i class="fa-solid fa-plus text-xs"></i>
                    <span>{{ __('Quick Create') }}</span>
                    <i class="fa-solid fa-chevron-down text-[10px] opacity-75 group-open:rotate-180 transition-transform"></i>
                </summary>
                <div class="absolute right-0 top-11 z-50 w-56 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl">
                    <a href="{{ route('admin.projects.index') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-medium text-slate-700 rounded-xl hover:bg-blue-50 hover:text-blue-700 transition">
                        <i class="fa-solid fa-diagram-project text-blue-500 w-4 text-center"></i> {{ __('New Project') }}
                    </a>
                    <a href="{{ route('admin.material-issuances.index') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-medium text-slate-700 rounded-xl hover:bg-blue-50 hover:text-blue-700 transition">
                        <i class="fa-solid fa-boxes-stacked text-amber-500 w-4 text-center"></i> {{ __('Material Request') }}
                    </a>
                    <a href="{{ route('admin.purchasing.reorders.index') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-medium text-slate-700 rounded-xl hover:bg-blue-50 hover:text-blue-700 transition">
                        <i class="fa-solid fa-cart-shopping text-emerald-500 w-4 text-center"></i> {{ __('Purchase Reorder') }}
                    </a>
                    <a href="{{ route('admin.progress-reports.index') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-medium text-slate-700 rounded-xl hover:bg-blue-50 hover:text-blue-700 transition">
                        <i class="fa-solid fa-file-signature text-purple-500 w-4 text-center"></i> {{ __('Daily Progress Report') }}
                    </a>
                    <a href="{{ route('admin.equipment.maintenance.index') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs font-medium text-slate-700 rounded-xl hover:bg-blue-50 hover:text-blue-700 transition">
                        <i class="fa-solid fa-wrench text-rose-500 w-4 text-center"></i> {{ __('Schedule Service') }}
                    </a>
                </div>
            </details>
        </div>

        <!-- Notification Bell -->
        <details class="relative">
            <summary class="list-none cursor-pointer relative h-10 w-10 rounded-full border border-[#E2E6EA] bg-white flex items-center justify-center hover:bg-[#F8FAFC] transition-colors">
                <i class="fa-regular fa-bell text-[#475467]"></i>
                @if (($unreadNotificationCount ?? 0) > 0)
                    <span class="absolute -top-1 -right-1 min-w-[20px] h-5 px-1 rounded-full bg-[#B42318] text-white text-[11px] flex items-center justify-center font-medium">
                        {{ min($unreadNotificationCount, 99) }}
                    </span>
                @endif
            </summary>

            <div class="absolute right-0 top-12 z-50 w-[min(360px,calc(100vw-32px))] rounded-2xl border border-[#E2E6EA] bg-white p-4 shadow-xl">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="font-semibold text-[#0F172A]">{{ __('Notifications') }}</p>
                        <p class="text-sm text-[#8D9BAD]">{{ __('Unread') }}: {{ $unreadNotificationCount ?? 0 }}</p>
                    </div>
                    <a href="{{ route('admin.notifications.index') }}" class="text-sm font-medium text-[#0F766E]">{{ __('View All') }}</a>
                </div>

                <div class="mt-4 space-y-3">
                    @forelse (($recentOperationalNotifications ?? collect()) as $notification)
                        <a href="{{ data_get($notification->data, 'url', route('admin.notifications.index')) }}" class="block rounded-2xl border {{ $notification->read_at ? 'border-[#E2E6EA]' : 'border-blue-600 bg-[#FFFBEA]' }} px-4 py-3">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-medium text-[#0F172A]">{{ $notification->title }}</p>
                                    <p class="mt-1 text-sm text-[#8D9BAD] line-clamp-2">{{ $notification->message }}</p>
                                </div>
                                @if (! $notification->read_at)
                                    <span class="mt-1 h-2.5 w-2.5 rounded-full bg-[#F59E0B] flex-shrink-0"></span>
                                @endif
                            </div>
                        </a>
                    @empty
                        <div class="rounded-2xl bg-[#F8FAFC] px-4 py-6 text-center">
                            <p class="font-medium text-[#0F172A]">{{ __('No notifications yet.') }}</p>
                            <p class="mt-1 text-sm text-[#8D9BAD]">{{ __('Operational alerts will appear here.') }}</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-4 flex items-center justify-between gap-3">
                    <a  class="text-sm text-[#475467]">{{ __('Preferences') }}</a>
                    {{-- <a href="{{ route('admin.notification-preferences.index') }}" class="text-sm text-[#475467]">{{ __('Preferences') }}</a> --}}
                    @if (($unreadNotificationCount ?? 0) > 0)
                        <form action="{{ route('admin.notifications.mark-all-read') }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-sm font-medium text-[#0F766E]">{{ __('Mark All Read') }}</button>
                        </form>
                    @endif
                </div>
            </div>
        </details>

        <!-- Theme Toggle -->
        <button class="h-10 w-10 rounded-full border border-[#E2E6EA] bg-white flex items-center justify-center hover:bg-[#F8FAFC] transition-colors" title="{{ __('Toggle Theme') }}">
            <i class="fa-regular fa-sun text-[#475467]"></i>
        </button>

        <!-- Settings / Globe -->
        {{-- <button class="h-10 w-10 rounded-full border border-[#E2E6EA] bg-white flex items-center justify-center hover:bg-[#F8FAFC] transition-colors" title="{{ __('Settings') }}">
            <i class="fa-solid fa-globe text-[#475467]"></i>
        </button> --}}

        <!-- Language Dropdown -->
        <details class="relative" id="languageDropdownContainer">
            @php
                $languages = $languages ?? collect();

                if ($languages->isEmpty() && \Illuminate\Support\Facades\Schema::hasTable('languages')) {
                    $languages = \Illuminate\Support\Facades\Cache::remember(
                        'central_languages',
                        3600,
                        fn () => \App\Models\Language::query()->orderBy('id')->get(),
                    );
                }

                if ($languages->isEmpty()) {
                    $languages = collect([(object) ['name' => 'en', 'title' => 'English']]);
                }

                $selectedLang = $languages->firstWhere('name', app()->getLocale()) ?? $languages->first();
            @endphp

            <summary id="languageButton"
                class="list-none flex items-center gap-2 rounded-lg border border-[#E2E6EA] bg-white h-10 px-3 hover:bg-[#F8FAFC] transition-colors cursor-pointer">
                <i class="fas fa-language text-[#475467] text-sm"></i>
                <span class="text-[#0F172A] text-sm font-medium hidden sm:inline">
                    {{ ucfirst($selectedLang ? __($selectedLang->title) : __('English')) }}
                </span>
                <img src="{{ asset('admin/assets/img/icons/down-angel.svg') }}" alt="{{ __('Arrow') }}"
                    class="w-3.5 h-3.5 transition-transform duration-200" id="languageArrow">
            </summary>

            <div id="languageDropdownMenu"
                class="absolute top-12 right-0 z-50 min-w-[180px] max-w-[calc(100vw-32px)] rounded-xl border border-[#E2E6EA] bg-white py-2 shadow-lg">
                @foreach ($languages as $lang)
                    <a href="{{ \Illuminate\Support\Facades\Route::has('admin.change.language') ? route('admin.change.language', ['language' => $lang->name]) : '#' }}"
                        class="block px-4 py-2.5 hover:bg-[#F8FAFC] transition-colors {{ $lang->name == app()->getLocale() ? 'bg-primary/5' : '' }}">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-language text-sm {{ $lang->name == app()->getLocale() ? 'text-primary' : 'text-[#475467]' }}"></i>
                            <span class="text-sm {{ $lang->name == app()->getLocale() ? 'text-primary font-medium' : 'text-[#0F172A]' }}">{{ __($lang->title) }}</span>
                            @if ($lang->name == app()->getLocale())
                                <i class="fas fa-check ml-auto text-primary text-xs"></i>
                            @endif
                        </div>
                    </a>
                    @unless ($loop->last)
                        <div class="border-b border-[#F1F5F9] mx-3"></div>
                    @endunless
                @endforeach
            </div>
        </details>

        <!-- User Profile -->
        <details class="relative">
            <summary class="list-none cursor-pointer flex items-center gap-2.5 rounded-xl border border-[#E2E6EA] bg-white px-3 py-2 hover:bg-[#F8FAFC] transition-colors min-h-10">
                <div class="h-8 w-8 overflow-hidden rounded-full border border-[#E2E6EA] bg-[#F8FAFC] flex-shrink-0">
                    <img src="{{ $currentUserPhoto }}" alt="{{ $currentUser?->name ?? __('User') }}"
                        class="h-full w-full object-cover"
                        onerror="this.src='{{ asset('default/profile.jpg') }}'">
                </div>
                <div class="min-w-0 hidden sm:block">
                    <p class="truncate text-sm font-semibold leading-5 text-[#0F172A] max-w-[130px]">
                        {{ $currentUser?->name ?? __('User') }}
                    </p>
                    <p class="truncate text-xs leading-4 text-[#8D9BAD] max-w-[130px]">
                        {{ $currentUserRole ?: __('Administrator') }}
                    </p>
                </div>
                <img src="{{ asset('admin/assets/img/icons/down-angel.svg') }}" alt="{{ __('Arrow') }}"
                    class="h-3.5 w-3.5 flex-shrink-0 text-[#8D9BAD]">
            </summary>

            <div class="absolute right-0 top-[calc(100%+8px)] z-50 w-[min(260px,calc(100vw-32px))] overflow-hidden rounded-2xl border border-[#E2E6EA] bg-white shadow-xl">
                <div class="border-b border-[#E2E6EA] px-4 py-4">
                    <div class="flex items-center gap-3">
                        <div class="h-12 w-12 overflow-hidden rounded-full border border-[#E2E6EA] bg-[#F8FAFC] flex-shrink-0">
                            <img src="{{ $currentUserPhoto }}" alt="{{ $currentUser?->name ?? __('User') }}"
                                class="h-full w-full object-cover"
                                onerror="this.src='{{ asset('default/profile.jpg') }}'">
                        </div>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-[#0F172A]">
                                {{ $currentUser?->name ?? __('User') }}
                            </p>
                            <p class="truncate text-xs text-[#8D9BAD]">
                                {{ $currentUser?->email }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-2">
                    <a href="{{ route('admin.profile.edit') }}"
                        class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-[#0F172A] transition-colors hover:bg-[#F8FAFC]">
                        <i class="fa-regular fa-user text-[#475467]"></i>
                        <span>{{ __('Update Profile') }}</span>
                    </a>

                    <a href="{{ route('admin.profile.password.edit') }}"
                        class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-[#0F172A] transition-colors hover:bg-[#F8FAFC]">
                        <i class="fa-solid fa-key text-[#475467]"></i>
                        <span>{{ __('Change Password') }}</span>
                    </a>

                    <form action="{{ route('admin.auth.logout') }}" method="POST" class="mt-1">
                        @csrf
                        <button type="submit"
                            class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-[#B42318] transition-colors hover:bg-[#FFF5F5]">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            <span>{{ __('Logout') }}</span>
                        </button>
                    </form>
                </div>
            </div>
        </details>
    </div>
</header>
