<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>{{ $notification->title }}</title>
</head>
<body style="font-family: Arial, sans-serif; background: #F8FAFC; color: #0F172A; margin: 0; padding: 24px;">
    <div style="max-width: 640px; margin: 0 auto; background: #ffffff; border: 1px solid #E2E8F0; border-radius: 16px; padding: 24px;">
        <p style="margin: 0 0 8px; font-size: 12px; letter-spacing: 0.08em; text-transform: uppercase; color: #64748B;">
            {{ __('CapitalIcon Construction ERP Notification') }}
        </p>
        <h1 style="margin: 0 0 16px; font-size: 24px; line-height: 1.3; color: #0F172A;">{{ $notification->title }}</h1>
        <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.7; color: #334155;">{{ $notification->message }}</p>

        @if (filled(data_get($notification->data, 'url')))
            <p style="margin: 24px 0 0;">
                <a href="{{ data_get($notification->data, 'url') }}"
                    style="display: inline-block; padding: 12px 18px; background: #0F766E; color: #ffffff; text-decoration: none; border-radius: 999px;">
                    {{ __('Open in ERP') }}
                </a>
            </p>
        @endif

        @if ($notification->site)
            <p style="margin: 24px 0 0; font-size: 13px; color: #64748B;">
                {{ __('Site') }}: {{ $notification->site->site_name }}
            </p>
        @endif
    </div>
</body>
</html>
