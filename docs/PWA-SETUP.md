# PWA Setup Guide (Laravel + Blade)

How to turn a server-rendered Laravel (Blade) app into an installable PWA with an offline
fallback. This documents the setup already done in **this** project and doubles as a repeatable
recipe for the next Laravel site.

> **Core idea — a PWA is just 3 things:**
> 1. **Manifest** — the app's identity → gives the browser "Install" button.
> 2. **Service Worker** — a background script → enables offline behaviour.
> 3. **Icons + `<head>` links** — wiring them into every page.

---

## 0. Decide the approach

| App type | Approach | Why |
|---|---|---|
| Blade / server-rendered (this app) | **Static** — hand-write `manifest.webmanifest` + `sw.js` in `public/` | No build-pipeline changes; simplest and most maintainable |
| SPA (Vue/React/Inertia) | `vite-plugin-pwa` | Auto-generates manifest + Workbox SW for bundled assets |

For a Blade app, always use **static**. (This project loads Tailwind/jQuery/DataTables from CDNs
and renders through one master layout — static is the right fit.)

---

## 1. Icons

Minimum set: `192x192`, `512x512`, a `512` **maskable** (extra padding so Android's crop doesn't
clip), `apple-touch-icon` `180x180`, plus `favicon` PNGs. Keep them in `public/pwa/`.

- Generate from a logo with PHP GD (a throwaway script), or an online tool:
  [realfavicongenerator.net](https://realfavicongenerator.net) / [PWABuilder](https://www.pwabuilder.com).
- **In this project:** icons were generated from `public/admin/assets/img/fav-icon/cons.png` into
  `public/pwa/` (icon-192, icon-512, icon-maskable-512, apple-touch-icon, favicon-16/32) and the
  broken 0-byte `public/favicon.ico` was replaced.

---

## 2. Web App Manifest — `public/manifest.webmanifest`

```json
{
    "name": "Your App",
    "short_name": "App",
    "start_url": "/dashboard",
    "scope": "/",
    "display": "standalone",
    "background_color": "#ffffff",
    "theme_color": "#FF6A00",
    "icons": [
        { "src": "/pwa/icon-192.png", "sizes": "192x192", "type": "image/png", "purpose": "any" },
        { "src": "/pwa/icon-512.png", "sizes": "512x512", "type": "image/png", "purpose": "any" },
        { "src": "/pwa/icon-maskable-512.png", "sizes": "512x512", "type": "image/png", "purpose": "maskable" }
    ]
}
```

**Installability requires:** `display: standalone` + a `192` and a `512` icon (purpose `any`) +
`start_url`. Missing any of these → no install prompt.

---

## 3. Service Worker — `public/sw.js`

Three events: `install` (cache the offline shell), `activate` (drop old caches), `fetch`
(handle requests).

```js
const CACHE = 'app-v1';          // bump this whenever sw.js or the offline shell changes
const OFFLINE = '/offline.html';

self.addEventListener('install', (e) => {
    e.waitUntil(caches.open(CACHE).then((c) => c.addAll([OFFLINE, '/pwa/icon-192.png'])));
    self.skipWaiting();
});

self.addEventListener('activate', (e) => {
    e.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k))))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (e) => {
    const { request } = e;
    if (request.mode !== 'navigate' || request.method !== 'GET') return; // only page navigations
    if (new URL(request.url).origin !== self.location.origin) return;     // never cross-origin
    e.respondWith(fetch(request).catch(() => caches.match(OFFLINE, { ignoreSearch: true })));
});
```

**Golden rule for ERP/data apps:** do **not** cache authenticated HTML pages — stale data, and one
user's page could leak to another. Only fall back to a static offline page. A registered `fetch`
handler is also part of the installability criteria.

`sw.js` **must** live at the web root (`/sw.js`) to get scope `/`. In a subfolder its scope shrinks.

---

## 4. Offline page — `public/offline.html`

A **self-contained** static HTML (inline CSS, no Blade, no CDN — nothing loads when offline):
brand icon, a short "You're offline" message, and a "Try again" button (`location.reload()`).

---

## 5. Wire into the master layout `<head>`

Every Blade page flows through one master layout, so add it once there. In this project a partial
`resources/views/admin/layouts/includes/pwa.blade.php` is `@include`d from the `<head>` in
`resources/views/admin/layouts/includes/style.blade.php`.

```blade
<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
<meta name="theme-color" content="#FF6A00">
<link rel="apple-touch-icon" href="{{ asset('pwa/apple-touch-icon.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('pwa/favicon-32.png') }}">

<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('/sw.js').catch(function () {});
        });
    }
</script>
```

### Optional but recommended: in-app "Install App" button

The desktop Chrome omnibox install icon is easy to miss. Capture `beforeinstallprompt` and show
your own button (this project puts a floating button in `pwa.blade.php`):

```html
<button type="button" id="pwa-install-btn" style="display:none">Install App</button>
<script>
    (function () {
        var deferred = null, btn = document.getElementById('pwa-install-btn');
        window.addEventListener('beforeinstallprompt', function (e) {
            e.preventDefault(); deferred = e; btn.style.display = 'inline-flex';
        });
        btn.addEventListener('click', function () {
            if (!deferred) return;
            deferred.prompt();
            deferred.userChoice.finally(function () { deferred = null; btn.style.display = 'none'; });
        });
        window.addEventListener('appinstalled', function () { btn.style.display = 'none'; });
    })();
</script>
```

---

## 6. Verify (Chrome DevTools → `F12`)

1. **Application → Manifest** — no errors; icons load.
2. **Application → Service Workers** — shows *activated and running*.
3. **Network → Offline** (tick) → reload → `offline.html` appears. Untick → normal pages load
   (confirm no stale-page caching).
4. **Lighthouse → PWA** — installability checks pass.
5. Install it (omnibox icon, the in-app button, or **⋮ menu → Cast, save, and share → Install page
   as app…**) and confirm it opens standalone.

---

## Gotchas ⚠️

1. **HTTPS is mandatory in production** — no SSL, no install. Only `localhost` / `127.0.0.1` work
   without SSL (for local testing).
2. **`display: standalone` + 192 & 512 icons** — without these the install prompt never shows.
3. **Cache version (`app-v1`)** — bump it whenever `sw.js` or the offline page changes, else the
   browser keeps serving the old one.
4. **`sw.js` at web root** (`/sw.js`) for scope `/`.
5. **The install icon usually appears on the 2nd visit / after a reload** — not always on the first.
6. Automation/headless Chromium (CI, preview browsers) **suppresses `beforeinstallprompt`** — verify
   installability in a real Chrome, not an automated one.

---

## Going to production — what changes for the URL

Good news: the PWA files use **root-relative paths** (`/sw.js`, `/pwa/...`, `/offline.html`) and the
service worker uses `self.location.origin`, so they are **domain-agnostic** — they keep working when
you move from `127.0.0.1:8000` to a real domain. Only a few things actually change:

### 1. `.env` — `APP_URL` (the important one)
The Blade tags use Laravel's `asset()` helper, which builds absolute URLs from `APP_URL`. Update it:

```dotenv
# local
APP_URL=http://127.0.0.1:8000

# production
APP_URL=https://your-domain.com
```

This automatically fixes the manifest link, `apple-touch-icon`, and favicon `<link>` URLs. After
changing `.env` in production, rebuild the caches:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 2. HTTPS is mandatory
A PWA **will not install** over plain `http://` on a real domain. Make sure the site is served over
`https://` with a valid SSL certificate (Let's Encrypt is fine). Behind a proxy/load balancer, also
set `APP_URL` to the `https://` URL and configure `TrustProxies` so Laravel generates `https` links.

### 3. Nothing to edit inside the PWA files (usually)
- `public/manifest.webmanifest` → `start_url`, `scope`, and icon `src` are all root-relative → **no change**.
  (Only touch `name` / `short_name` / `theme_color` if you rebrand.)
- `public/sw.js` → uses `self.location.origin` and `/...` paths → **no change**.
- `public/offline.html` → `/pwa/icon-192.png` is root-relative → **no change**.

### 4. Exception — app served from a sub-folder
If the app lives at `https://your-domain.com/erp` (not the root), root-relative `/sw.js` breaks.
Prefer hosting at the domain root. If you can't, set `start_url`/`scope` to `/erp/`, move the
service worker so it's reachable at `/erp/sw.js`, and register it with an explicit scope:
`navigator.serviceWorker.register('/erp/sw.js', { scope: '/erp/' })`.

### 5. After deploying an updated `sw.js`
Bump `CACHE` (e.g. `app-v1` → `app-v2`) so browsers fetch the new service worker and drop the old
cache. Users get the update on their next visit (or after closing all tabs).

### Production go-live checklist
- [ ] `APP_URL` set to the `https://` domain in `.env`
- [ ] Valid SSL / HTTPS working
- [ ] `php artisan config:cache && route:cache && view:cache` run after deploy
- [ ] Visit the site → DevTools → Application → Manifest shows no errors
- [ ] Service worker activates; offline fallback works
- [ ] Install prompt appears in real Chrome (not automated/preview browser)

---

## Uninstalling the app

### Option 1 — from the installed app window (easiest)
1. Open the installed app (it runs in its own window).
2. Top-right **⋮ menu** → **"Uninstall [App name]…"** → confirm.
   Optionally tick *"Also clear data from Chrome"* to wipe cache + service worker too.

### Option 2 — from Chrome's app list
1. Go to `chrome://apps` in the address bar.
2. Right-click the app icon → **"Remove from Chrome…"** → confirm.

### Option 3 — from the OS (if a desktop shortcut was created)
- **Linux:** app menu → right-click → Uninstall/Remove.
- **Windows:** Start menu → right-click the app → Uninstall.

### Clean uninstall for re-testing (developers)
Uninstalling alone does **not** clear the service worker/cache. To fully reset before testing a
fresh install (e.g. after changing `sw.js` or icons), open **DevTools (`F12`) → Application**:
- **Service Workers** → *Unregister*
- **Storage** → *Clear site data*  (removes all caches + the SW in one click)

Then hard-reload (`Ctrl+Shift+R`) for a clean first-install test. Remember to bump `CACHE` in
`sw.js` when you ship service-worker changes, so returning users pick them up.

---

## Files in this project

| File | Purpose |
|---|---|
| `public/manifest.webmanifest` | Web app manifest |
| `public/sw.js` | Service worker (offline fallback only) |
| `public/offline.html` | Offline page |
| `public/pwa/*.png` | Icon set (generated from the logo) |
| `public/favicon.ico` | Replaced the broken 0-byte file |
| `resources/views/admin/layouts/includes/pwa.blade.php` | Head tags + SW register + install button |
| `resources/views/admin/layouts/includes/style.blade.php` | `@include`s the PWA partial |

---

## Web Push notifications (implemented)

Web Push (VAPID) is wired into the existing notification pipeline (`NotificationChannel::Push`).
It is **independent of the legacy Firebase/FCM** device flow used at login — the two coexist.

**How it flows**
1. User clicks **Enable Notifications** (floating button, `pwa-push.js`) → browser asks permission →
   `PushManager.subscribe()` with the VAPID public key → POST to `admin.push-subscriptions.store`.
2. The subscription is saved (`push_subscriptions` table) **and** the user's `push_enabled`
   preference is turned on for all types (the button is the single control while the
   notification-preferences page is hidden).
3. When any code calls `NotificationPublisher::publish()`, a `push` `NotificationDelivery` is created
   and `DeliverPushNotificationJob` is queued.
4. The job calls `WebPushService::sendToUser()`, which sends to every device via
   `minishlink/web-push`; expired subscriptions (404/410) are pruned automatically.
5. `sw.js` `push` handler shows the notification; `notificationclick` focuses/opens the target URL.

**Key files**
- `config/services.php` → `webpush` (VAPID keys from `.env`: `VAPID_SUBJECT/PUBLIC_KEY/PRIVATE_KEY`)
- `php artisan webpush:vapid` → generate a key pair
- `app/Models/PushSubscription.php`, migration `..._create_push_subscriptions_table.php`
- `app/Modules/Notifications/Services/WebPushService.php` (send/prune)
- `app/Jobs/DeliverPushNotificationJob.php`, push branch in `NotificationPublisher.php`
- `app/Http/Controllers/Backend/PushSubscriptionController.php` (`store`/`destroy`/`test`) + routes
  `admin.push-subscriptions.*` (whitelisted in `CheckPermission` for all logged-in users)
- `public/admin/js/pwa-push.js`, push handlers in `public/sw.js`, wiring in `includes/pwa.blade.php`

**Setup on a new environment**
1. `php artisan webpush:vapid` → paste the keys into `.env` (`VAPID_PUBLIC_KEY`, `VAPID_PRIVATE_KEY`),
   set `VAPID_SUBJECT` to a real `mailto:` or site URL. Run `php artisan config:cache`.
2. Ensure the queue worker runs (`QUEUE_CONNECTION=database` → `php artisan queue:work`) so
   `DeliverPushNotificationJob` is processed.
3. **HTTPS required** (like all PWA features) — push does not work over plain HTTP.
4. Changing the VAPID keys invalidates all existing subscriptions (users must re-enable).

**Testing notes**
- The full popup can only be verified in a **real** Chrome with permission granted — automated /
  headless browsers deny notification permission and have no push service.
- `POST admin.push-subscriptions.test` sends a test push to your own devices and returns
  `{sent, failed, pruned}` counts.
