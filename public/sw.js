/**
 * Construction ERP — Service Worker (offline-fallback only).
 *
 * Scope: installability + a graceful offline page. It deliberately does NOT cache
 * authenticated HTML or API responses — ERP data must stay fresh and must never be
 * served across users. Only navigation failures fall back to a static offline page.
 *
 * Bump CACHE_NAME whenever the precached shell (offline.html / icons) changes.
 */
const CACHE_NAME = 'cons-erp-v2';
const OFFLINE_URL = '/offline.html';

const PRECACHE_URLS = [
    OFFLINE_URL,
    '/pwa/icon-192.png',
    '/pwa/icon-512.png',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => cache.addAll(PRECACHE_URLS))
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(
                keys.filter((key) => key !== CACHE_NAME).map((key) => caches.delete(key))
            ))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const { request } = event;

    // Only handle top-level navigations; everything else (assets, CDN, XHR/fetch,
    // dashboard/api/*, POST) goes straight to the network with no caching.
    if (request.mode !== 'navigate' || request.method !== 'GET') {
        return;
    }

    // Never intercept cross-origin navigations.
    if (new URL(request.url).origin !== self.location.origin) {
        return;
    }

    event.respondWith(
        fetch(request).catch(() => caches.match(OFFLINE_URL, { ignoreSearch: true }))
    );
});

/* ---------------------------------------------------------------------------
 * Web Push
 * ------------------------------------------------------------------------- */

// A push message arrived — show a notification.
self.addEventListener('push', (event) => {
    let data = {};
    try {
        data = event.data ? event.data.json() : {};
    } catch (e) {
        data = { title: 'Notification', body: event.data ? event.data.text() : '' };
    }

    const title = data.title || 'Construction ERP';
    const options = {
        body: data.body || '',
        icon: data.icon || '/pwa/icon-192.png',
        badge: '/pwa/favicon-32.png',
        tag: data.tag || undefined,
        data: { url: data.url || '/dashboard' },
    };

    event.waitUntil(self.registration.showNotification(title, options));
});

// User clicked the notification — focus an existing tab or open the URL.
self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const url = (event.notification.data && event.notification.data.url) || '/dashboard';

    event.waitUntil(
        self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then((clientList) => {
            for (const client of clientList) {
                if ('focus' in client) {
                    client.navigate(url);
                    return client.focus();
                }
            }
            return self.clients.openWindow(url);
        })
    );
});
