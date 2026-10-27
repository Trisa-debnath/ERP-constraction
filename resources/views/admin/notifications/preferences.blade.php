@extends('admin.layouts.master')

@section('content')
    <x-breadcrumb :items="[['label' => __('Notifications'), 'url' => route('admin.notifications.index')]]" current="{{ __('Notification Preferences') }}" />

    <div class="space-y-6">
        <div>
            <h1 class="text-[22px] font-bold text-[#0F172A]">{{ __('Notification Preferences') }}</h1>
            <p class="mt-1 text-[#8D9BAD]">{{ __('Manage your default delivery channels globally or override them for one accessible site at a time.') }}</p>
        </div>

        <form method="GET" action="{{ route('admin.notification-preferences.index') }}" class="bg-white rounded-2xl border border-[#E2E6EA] p-6">
            <div class="grid grid-cols-12 gap-4">
                <x-form.select2 name="scope_site_id" label="{{ __('Site Override') }}" :options="$sites" :selected="$scopeSiteId" placeholder="{{ __('Use Global Defaults') }}" col="col-span-12 md:col-span-6" />
            </div>
            <div class="mt-2 flex flex-wrap items-center gap-3">
                <button type="submit" class="h-11 px-6 rounded-full bg-[#0F766E] text-white inline-flex items-center">{{ __('Load Scope') }}</button>
                <a href="{{ route('admin.notification-preferences.index') }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Reset To Global') }}</a>
            </div>
        </form>

        @can('admin.notification-preferences.update')
        <form method="POST" action="{{ route('admin.notification-preferences.update') }}" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="scope_site_id" value="{{ $scopeSiteId }}">

            @foreach ($types as $typeValue => $typeLabel)
                @php($row = $matrix[$typeValue] ?? [])
                <section class="rounded-2xl border border-[#E2E6EA] bg-white p-6">
                    <div class="mb-4">
                        <h2 class="text-lg font-semibold text-[#0F172A]">{{ $typeLabel }}</h2>
                        <p class="mt-1 text-sm text-[#8D9BAD]">
                            {{ $scopeSiteId ? __('These settings apply only to the selected site.') : __('These settings apply to all notifications unless a site override is configured.') }}
                        </p>
                    </div>

                    <div class="grid grid-cols-12 gap-4">
                        @foreach (\App\Enums\NotificationChannel::options() as $channelValue => $channelLabel)
                            @php($implemented = in_array($channelValue, $implementedChannels->pluck('value')->all(), true))
                            <x-form.switch
                                name="preferences[{{ $typeValue }}][{{ $channelValue }}]"
                                :title="$channelLabel"
                                :value="($row[$channelValue] ?? false) ? 'enabled' : 'disabled'"
                                onLabel="enabled"
                                offLabel="disabled"
                                col="col-span-12 md:col-span-4 xl:col-span-2"
                            />
                            @unless ($implemented)
                                <p class="-mt-4 col-span-12 md:col-span-4 xl:col-span-2 text-xs text-[#8D9BAD]">{{ __('Reserved for a future channel; no deliveries are sent yet.') }}</p>
                            @endunless
                        @endforeach
                    </div>
                </section>
            @endforeach

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" class="h-11 px-6 rounded-full bg-[#0F766E] text-white inline-flex items-center">{{ __('Save Preferences') }}</button>
                <a href="{{ route('admin.notifications.index') }}" class="h-11 px-6 rounded-full border border-[#E2E6EA] text-[#8D9BAD] inline-flex items-center">{{ __('Back To Notifications') }}</a>
            </div>
        </form>
        @endcan
    </div>
@endsection
