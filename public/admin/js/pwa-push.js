/**
 * PWA Web Push (VAPID) subscription flow for Construction ERP.
 *
 * Self-contained and independent of the legacy Firebase/FCM flow. Reads the VAPID
 * public key + endpoint URLs from <meta> tags rendered by
 * resources/views/admin/layouts/includes/pwa.blade.php. Shows an "Enable
 * Notifications" button; on click it requests permission, subscribes via the
 * PushManager, and POSTs the subscription to the backend.
 */
(function () {
    'use strict';

    var meta = function (name) {
        var el = document.querySelector('meta[name="' + name + '"]');
        return el ? el.getAttribute('content') : null;
    };

    var vapidPublicKey = meta('vapid-public-key');
    var csrfToken = meta('csrf-token');
    var storeUrl = meta('push-store-url');
    var destroyUrl = meta('push-destroy-url');
    var testUrl = meta('push-test-url');

    var btn = document.getElementById('pwa-notify-btn');

    // Feature detection — bail quietly on unsupported browsers or missing config.
    if (!btn || !vapidPublicKey || !storeUrl ||
        !('serviceWorker' in navigator) || !('PushManager' in window) || !('Notification' in window)) {
        return;
    }

    function urlBase64ToUint8Array(base64String) {
        var padding = '='.repeat((4 - (base64String.length % 4)) % 4);
        var base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
        var raw = window.atob(base64);
        var output = new Uint8Array(raw.length);
        for (var i = 0; i < raw.length; ++i) {
            output[i] = raw.charCodeAt(i);
        }
        return output;
    }

    function send(url, method, body) {
        return fetch(url, {
            method: method,
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: body === undefined ? undefined : JSON.stringify(body),
        });
    }

    function toast(type, message) {
        if (typeof toastMagic !== 'undefined') {
            toastMagic[type === 'error' ? 'error' : 'success'](type === 'error' ? 'Error' : 'Notifications', message);
        }
    }

    function refreshButton(state) {
        // state: 'subscribe' | 'enabled' | 'blocked'
        if (state === 'blocked') {
            btn.classList.remove('pwa-show');
            return;
        }
        btn.dataset.state = state;
        btn.innerHTML = state === 'enabled'
            ? '<i class="fa-solid fa-bell-slash"></i> Disable Notifications'
            : '<i class="fa-solid fa-bell"></i> Enable Notifications';
        btn.classList.add('pwa-show');
    }

    async function currentSubscription() {
        var reg = await navigator.serviceWorker.ready;
        return reg.pushManager.getSubscription();
    }

    async function subscribe() {
        var permission = await Notification.requestPermission();
        if (permission !== 'granted') {
            toast('error', 'Notification permission was blocked. Enable it in your browser site settings.');
            refreshButton('blocked');
            return;
        }

        var reg = await navigator.serviceWorker.ready;
        var sub = await reg.pushManager.subscribe({
            userVisibleOnly: true,
            applicationServerKey: urlBase64ToUint8Array(vapidPublicKey),
        });

        var res = await send(storeUrl, 'POST', sub.toJSON());
        if (!res.ok) throw new Error('Failed to save subscription');

        refreshButton('enabled');
        toast('success', 'Notifications enabled on this device.');

        // Fire a test push so the user sees it works immediately.
        if (testUrl) send(testUrl, 'POST', {}).catch(function () {});
    }

    async function unsubscribe() {
        var sub = await currentSubscription();
        if (sub) {
            if (destroyUrl) await send(destroyUrl, 'DELETE', { endpoint: sub.endpoint });
            await sub.unsubscribe();
        }
        refreshButton('subscribe');
        toast('success', 'Notifications disabled on this device.');
    }

    btn.addEventListener('click', function () {
        btn.disabled = true;
        var action = btn.dataset.state === 'enabled' ? unsubscribe() : subscribe();
        action.catch(function (e) {
            toast('error', 'Could not update notifications: ' + e.message);
        }).finally(function () {
            btn.disabled = false;
        });
    });

    // Decide the initial button state on load.
    (async function init() {
        if (Notification.permission === 'denied') {
            refreshButton('blocked');
            return;
        }
        try {
            var sub = await currentSubscription();
            refreshButton(sub ? 'enabled' : 'subscribe');
        } catch (e) {
            refreshButton('subscribe');
        }
    })();
})();
