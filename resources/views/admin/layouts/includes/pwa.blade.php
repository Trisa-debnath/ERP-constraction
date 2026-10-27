{{-- PWA: installability + offline fallback. Static manifest & service worker live in /public. --}}
<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
<meta name="theme-color" content="#FF6A00">

{{-- iOS / mobile web-app hints --}}
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="ConsERP">
<link rel="apple-touch-icon" href="{{ asset('pwa/apple-touch-icon.png') }}">

{{-- PNG favicons (alongside the DB-configurable shortcut icon) --}}
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('pwa/favicon-32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('pwa/favicon-16.png') }}">

{{-- Register the service worker (scope: /) --}}
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('/sw.js').catch(function () {});
        });
    }
</script>

{{-- In-app install button: a reliable entry point since the browser omnibox
     install icon is easy to miss on desktop. Appears only when the browser
     reports the app is installable, and hides once installed. --}}
<style>
    #pwa-install-btn {
        display: none;
        position: fixed;
        right: 20px;
        bottom: 20px;
        z-index: 2147483000;
        align-items: center;
        gap: 8px;
        background: #FF6A00;
        color: #fff;
        border: none;
        cursor: pointer;
        font: 600 14px/1 "DM Sans", system-ui, sans-serif;
        padding: 12px 18px;
        border-radius: 999px;
        box-shadow: 0 6px 20px rgba(255, 106, 0, .35);
    }
    #pwa-install-btn:hover { background: #e85f00; }
    #pwa-install-btn.pwa-show { display: inline-flex; }

    #pwa-notify-btn {
        display: none;
        position: fixed;
        right: 20px;
        bottom: 74px;
        z-index: 2147483000;
        align-items: center;
        gap: 8px;
        background: #1f2937;
        color: #fff;
        border: none;
        cursor: pointer;
        font: 600 14px/1 "DM Sans", system-ui, sans-serif;
        padding: 12px 18px;
        border-radius: 999px;
        box-shadow: 0 6px 20px rgba(31, 41, 55, .3);
    }
    #pwa-notify-btn:hover { background: #111827; }
    #pwa-notify-btn:disabled { opacity: .6; cursor: default; }
    #pwa-notify-btn.pwa-show { display: inline-flex; }
</style>
<button type="button" id="pwa-install-btn" aria-label="Install app">
    <i class="fa-solid fa-download"></i> Install App
</button>
<script>
    (function () {
        var deferredPrompt = null;
        var btn = document.getElementById('pwa-install-btn');
        if (!btn) return;

        // Fired by the browser when the PWA meets install criteria.
        window.addEventListener('beforeinstallprompt', function (e) {
            e.preventDefault();
            deferredPrompt = e;
            btn.classList.add('pwa-show');
        });

        btn.addEventListener('click', function () {
            if (!deferredPrompt) return;
            deferredPrompt.prompt();
            deferredPrompt.userChoice.finally(function () {
                deferredPrompt = null;
                btn.classList.remove('pwa-show');
            });
        });

        // Hide once installed (or if launched as an installed app).
        window.addEventListener('appinstalled', function () {
            btn.classList.remove('pwa-show');
        });
        if (window.matchMedia('(display-mode: standalone)').matches) {
            btn.classList.remove('pwa-show');
        }
    })();
</script>

{{-- Web Push (VAPID) — only for authenticated users, and only when keys are configured --}}
@auth
    @if (filled(config('services.webpush.public_key')))
        <meta name="vapid-public-key" content="{{ config('services.webpush.public_key') }}">
        <meta name="push-store-url" content="{{ route('admin.push-subscriptions.store') }}">
        <meta name="push-destroy-url" content="{{ route('admin.push-subscriptions.destroy') }}">
        <meta name="push-test-url" content="{{ route('admin.push-subscriptions.test') }}">

        <button type="button" id="pwa-notify-btn" aria-label="Enable notifications">
            <i class="fa-solid fa-bell"></i> Enable Notifications
        </button>
        <script src="{{ asset('admin/js/pwa-push.js') }}" defer></script>
    @endif
@endauth
