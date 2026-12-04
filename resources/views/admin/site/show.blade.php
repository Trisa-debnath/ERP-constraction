@extends('admin.layouts.master')

@section('title', __('Site Details'))

@push('breadcrumb')
    <x-breadcrumb :items="[['label' => __('Sites'), 'url' => route('admin.sites.index')]]" current="{{ __('Site Details') }}" />
@endpush

@section('content')
    <div class="page__body space-y-6 p-6">
        <div class="rounded-[28px] border border-[#E2E6EA] bg-white p-6 lg:p-8">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-[#FFF7E8] px-3 py-2 text-xs font-semibold uppercase tracking-[0.08em] text-[#B45309]">
                        <i class="fa-solid fa-helmet-safety"></i>
                        {{ __('Site Command Center') }}
                    </div>
                    <h1 class="mt-4 text-[24px] font-bold text-[#0F172A]">{{ $site->site_name }}</h1>
                    <p class="mt-1 text-[#8D9BAD]">{{ $site->site_code }} · {{ $site->project?->project_name }}</p>
                </div>
                <div class="flex items-center gap-2">
                    @can('admin.sites.consolidated')
                        <a href="{{ route('admin.sites.consolidated', $site) }}"
                            class="h-9 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-xs transition-all inline-flex items-center justify-center gap-2 text-xs">
                            {{ __('Consolidated Overview') }}
                        </a>
                    @endcan
                    @include('admin.site.partials.status', ['site' => $site])
                    @include('admin.site.partials.active', ['site' => $site])
                </div>
            </div>

            <div class="mt-8 grid grid-cols-12 gap-4">
                <div class="col-span-12 rounded-2xl border border-[#E2E8F0] bg-[#FAFBFC] p-5 md:col-span-6 xl:col-span-3">
                    <p class="text-xs font-semibold uppercase tracking-[0.08em] text-[#8D9BAD]">{{ __('Site Manager') }}</p>
                    <p class="mt-3 text-lg font-semibold text-[#0F1B2D]">{{ $site->assignedSiteManager?->name ?? '—' }}</p>
                    <p class="mt-1 text-sm text-[#8D9BAD]">{{ $site->assignedSiteManager?->email ?? __('No manager assigned yet') }}</p>
                </div>
                <div class="col-span-12 rounded-2xl border border-[#E2E8F0] bg-[#FAFBFC] p-5 md:col-span-6 xl:col-span-3">
                    <p class="text-xs font-semibold uppercase tracking-[0.08em] text-[#8D9BAD]">{{ __('Estimated Budget') }}</p>
                    <p class="mt-3 text-lg font-semibold text-[#0F1B2D]">{{ $site->estimated_budget ? number_format((float) $site->estimated_budget, 2) : '—' }}</p>
                    <p class="mt-1 text-sm text-[#8D9BAD]">{{ __('Financial planning target for this site') }}</p>
                </div>
                <div class="col-span-12 rounded-2xl border border-[#E2E8F0] bg-[#FAFBFC] p-5 md:col-span-6 xl:col-span-3">
                    <p class="text-xs font-semibold uppercase tracking-[0.08em] text-[#8D9BAD]">{{ __('Timeline') }}</p>
                    <p class="mt-3 text-lg font-semibold text-[#0F1B2D]">{{ $site->start_date?->format('d M Y') ?? '—' }}</p>
                    <p class="mt-1 text-sm text-[#8D9BAD]">{{ __('Expected finish') }}: {{ $site->expected_end_date?->format('d M Y') ?? '—' }}</p>
                </div>
                <div class="col-span-12 rounded-2xl border border-[#E2E8F0] bg-[#FAFBFC] p-5 md:col-span-6 xl:col-span-3">
                    <p class="text-xs font-semibold uppercase tracking-[0.08em] text-[#8D9BAD]">{{ __('Operational Scope') }}</p>
                    <p class="mt-3 text-lg font-semibold text-[#0F1B2D]">{{ $site->stores->count() }} {{ __('Stores') }}</p>
                    <p class="mt-1 text-sm text-[#8D9BAD]">{{ $site->siteAccesses->count() }} {{ __('Users with access') }}</p>
                </div>
            </div>

            <div class="mt-6 rounded-2xl border border-[#E2E8F0] bg-[#FFFDF7] p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.08em] text-[#8D9BAD]">{{ __('Location') }}</p>
                <p class="mt-2 text-base font-medium leading-7 text-[#0F1B2D]">{{ $site->site_address }}</p>
                @if ($site->site_description)
                    <p class="mt-3 text-sm leading-6 text-[#475467]">{{ $site->site_description }}</p>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12 space-y-6 xl:col-span-7">
                <div class="rounded-2xl border border-[#E2E6EA] bg-white p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-bold text-[#0F1B2D]">{{ __('Site Location & Map') }}</h3>
                            <p class="mt-1 text-sm text-[#8D9BAD]">{{ __('Saved location details and interactive map pin for field navigation.') }}</p>
                        </div>
                        <div class="rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2 text-xs font-medium text-[#475467]">
                            {{ $site->latitude && $site->longitude ? __('Pinned on map') : __('Location saved') }}
                        </div>
                    </div>

                    @if ($site->latitude && $site->longitude)
                        <div class="mt-5">
                            <x-google.map-view
                                :lat="$site->latitude"
                                :lng="$site->longitude"
                                :title="$site->site_name"
                                :address="$site->site_address"
                                zoom="15"
                                height="320px"
                            />
                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#E2E8F0] bg-[#FAFBFC] p-4">
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-semibold uppercase tracking-[0.08em] text-[#8D9BAD]">{{ __('Pinned Location') }}</p>
                                <p class="mt-1 text-sm font-semibold text-[#0F1B2D]">{{ $site->site_address }}</p>
                            </div>
                            <a href="https://www.openstreetmap.org/?mlat={{ $site->latitude }}&mlon={{ $site->longitude }}#map=16/{{ $site->latitude }}/{{ $site->longitude }}"
                                target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-[#E2E8F0] bg-white px-3.5 py-2 text-xs font-semibold text-[#334155] hover:bg-[#F8FAFC] transition">
                                <i class="fa-solid fa-up-right-from-square text-blue-600"></i>
                                {{ __('Open Map') }}
                            </a>
                        </div>
                    @else
                        <div class="mt-5 rounded-2xl border border-dashed border-[#D6DEE6] bg-[#FAFBFC] px-6 py-10 text-center">
                            <p class="font-semibold text-[#0F1B2D]">{{ $site->site_address ?: __('No map pin saved yet.') }}</p>
                            <p class="mt-2 text-sm text-[#8D9BAD]">{{ __('Edit this site to pin the location directly from the map.') }}</p>
                        </div>
                    @endif
                </div>

                <div class="rounded-2xl border border-[#E2E6EA] bg-white p-6">
                    <h3 class="mb-4 text-lg font-bold text-[#0F1B2D]">{{ __('Access Users') }}</h3>
                    <div class="space-y-3">
                        @forelse ($site->siteAccesses as $access)
                            <div class="flex items-center justify-between gap-4 rounded-xl border border-[#E2E6EA] px-4 py-3">
                                <div class="min-w-0">
                                    <p class="font-semibold text-[#0F1B2D]">{{ $access->user?->name }}</p>
                                    <p class="truncate text-sm text-[#8D9BAD]">{{ $access->user?->email }}</p>
                                </div>
                                <span class="inline-flex items-center rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-1 text-xs font-medium text-[#475467]">
                                    {{ $access->user?->roleName() ?: '—' }}
                                </span>
                            </div>
                        @empty
                            <p class="text-[#8D9BAD]">{{ __('No assigned users.') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-span-12 space-y-6 xl:col-span-5">
                <div class="rounded-2xl border border-[#E2E6EA] bg-white p-6">
                    <div class="mb-4 flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-bold text-[#0F1B2D]">{{ __('Stores') }}</h3>
                            <p class="mt-1 text-sm text-[#8D9BAD]">{{ __('Store ownership, operational status, and location at a glance.') }}</p>
                        </div>
                        <div class="rounded-full bg-[#FFF7E8] px-3 py-2 text-xs font-semibold uppercase tracking-[0.08em] text-[#B45309]">
                            {{ trans_choice(':count store|:count stores', $site->stores->count(), ['count' => $site->stores->count()]) }}
                        </div>
                    </div>

                    <div class="space-y-3">
                        @forelse ($site->stores as $store)
                            <div class="rounded-2xl border border-[#E2E6EA] p-4">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <p class="font-semibold text-[#0F1B2D]">{{ $store->store_name }}</p>
                                        <p class="mt-1 text-sm text-[#8D9BAD]">{{ $store->store_code }}</p>
                                    </div>
                                    <span class="inline-flex items-center rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-1 text-xs font-medium text-[#475467]">
                                        {{ \App\Enums\RecordStatus::options()[$store->status?->value ?? (string) $store->status] ?? __('Unknown') }}
                                    </span>
                                </div>

                                <div class="mt-4 grid grid-cols-12 gap-3 text-sm">
                                    <div class="col-span-12 md:col-span-6">
                                        <p class="text-xs font-semibold uppercase tracking-[0.08em] text-[#8D9BAD]">{{ __('Store Manager') }}</p>
                                        <p class="mt-2 text-[#0F1B2D]">{{ $store->manager?->name ?? '—' }}</p>
                                    </div>
                                    <div class="col-span-12 md:col-span-6">
                                        <p class="text-xs font-semibold uppercase tracking-[0.08em] text-[#8D9BAD]">{{ __('Location') }}</p>
                                        <p class="mt-2 text-[#0F1B2D]">{{ $store->location_description ?: __('No location noted') }}</p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-[#8D9BAD]">{{ __('No stores configured.') }}</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl border border-[#E2E6EA] bg-white p-6">
                    <h3 class="mb-4 text-lg font-bold text-[#0F1B2D]">{{ __('Site Manager History') }}</h3>
                    <div class="space-y-3">
                        @forelse ($site->managerAssignments as $assignment)
                            <div class="rounded-xl border border-[#E2E6EA] px-4 py-3">
                                <p class="font-semibold text-[#0F1B2D]">{{ $assignment->manager?->name }}</p>
                                <p class="text-sm text-[#8D9BAD]">{{ $assignment->assigned_from?->format('d M Y') }} - {{ $assignment->assigned_to?->format('d M Y') ?? __('Present') }}</p>
                            </div>
                        @empty
                            <p class="text-[#8D9BAD]">{{ __('No manager history yet.') }}</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-2xl border border-[#E2E6EA] bg-white p-6">
                    <h3 class="mb-4 text-lg font-bold text-[#0F1B2D]">{{ __('Status History') }}</h3>
                    <div class="space-y-3">
                        @forelse ($site->statusHistories as $history)
                            <div class="rounded-xl border border-[#E2E6EA] px-4 py-3">
                                <p class="font-semibold text-[#0F1B2D]">
                                    {{ $history->from_status?->value ? \App\Enums\ProjectStatus::options()[$history->from_status->value] : __('Initial') }}
                                    →
                                    {{ \App\Enums\ProjectStatus::options()[$history->to_status->value] ?? $history->to_status?->value }}
                                </p>
                                <p class="text-sm text-[#8D9BAD]">{{ $history->created_at?->format('d M Y, H:i') }} · {{ $history->changedBy?->name ?? __('System') }}</p>
                                @if ($history->remarks)
                                    <p class="mt-2 text-sm text-[#475467]">{{ $history->remarks }}</p>
                                @endif
                            </div>
                        @empty
                            <p class="text-[#8D9BAD]">{{ __('No status history yet.') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        @include('admin.attachments.panel', [
            'attachable' => $site,
            'multiple' => true,
            'siteId' => $site->id,
            'uploadRoute' => route('admin.sites.attachments.store', $site),
            'destroyRouteFactory' => fn ($attachment) => route('admin.sites.attachments.destroy', [$site, $attachment]),
            'uploadPermission' => 'admin.sites.attachments.store',
            'destroyPermission' => 'admin.sites.attachments.destroy',
        ])
    </div>
@endsection
