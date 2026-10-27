<?php

namespace App\Modules\Notifications\Services;

use App\Models\PushSubscription;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;
use Throwable;

class WebPushService
{
    /**
     * Whether Web Push is configured (VAPID keys present).
     */
    public function isConfigured(): bool
    {
        return filled(config('services.webpush.public_key'))
            && filled(config('services.webpush.private_key'));
    }

    /**
     * Store (or refresh) a browser push subscription for a user.
     */
    public function saveSubscription(User $user, array $payload): PushSubscription
    {
        $endpoint = (string) $payload['endpoint'];

        return PushSubscription::query()->updateOrCreate(
            ['endpoint_hash' => PushSubscription::hashEndpoint($endpoint)],
            [
                'user_id' => $user->id,
                'endpoint' => $endpoint,
                'public_key' => (string) ($payload['keys']['p256dh'] ?? ''),
                'auth_token' => (string) ($payload['keys']['auth'] ?? ''),
                'content_encoding' => $payload['contentEncoding'] ?? 'aesgcm',
                'user_agent' => $payload['user_agent'] ?? null,
                'last_used_at' => now(),
            ]
        );
    }

    /**
     * Remove a subscription by its endpoint (e.g. when the browser unsubscribes).
     */
    public function removeSubscription(string $endpoint): void
    {
        PushSubscription::query()
            ->where('endpoint_hash', PushSubscription::hashEndpoint($endpoint))
            ->delete();
    }

    /**
     * Send a push message to every device a user has subscribed.
     * Expired/invalid subscriptions are pruned automatically.
     *
     * @param  array{title:string, body:string, url?:string, icon?:string, tag?:string}  $message
     * @return array{sent:int, failed:int, pruned:int}
     */
    public function sendToUser(User $user, array $message): array
    {
        $subscriptions = $user->pushSubscriptions()->get();

        if ($subscriptions->isEmpty() || ! $this->isConfigured()) {
            return ['sent' => 0, 'failed' => 0, 'pruned' => 0];
        }

        $webPush = new WebPush([
            'VAPID' => [
                'subject' => config('services.webpush.subject'),
                'publicKey' => config('services.webpush.public_key'),
                'privateKey' => config('services.webpush.private_key'),
            ],
        ]);

        $payload = json_encode([
            'title' => $message['title'],
            'body' => $message['body'],
            'url' => $message['url'] ?? '/dashboard',
            'icon' => $message['icon'] ?? '/pwa/icon-192.png',
            'tag' => $message['tag'] ?? null,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $sent = 0;
        $failed = 0;
        $pruned = 0;

        // Send per-subscription so one bad/expired key can't abort delivery to the rest.
        foreach ($subscriptions as $subscription) {
            try {
                $report = $webPush->sendOneNotification(
                    Subscription::create([
                        'endpoint' => $subscription->endpoint,
                        'publicKey' => $subscription->public_key,
                        'authToken' => $subscription->auth_token,
                        'contentEncoding' => $subscription->content_encoding ?: 'aesgcm',
                    ]),
                    $payload
                );

                if ($report->isSuccess()) {
                    $sent++;
                    $subscription->forceFill(['last_used_at' => now()])->save();

                    continue;
                }

                $failed++;

                // 404/410 → the browser dropped this subscription; delete it.
                if ($report->isSubscriptionExpired()) {
                    $subscription->delete();
                    $pruned++;

                    continue;
                }

                Log::warning('Web push delivery failed', [
                    'endpoint' => $subscription->endpoint,
                    'reason' => $report->getReason(),
                ]);
            } catch (Throwable $throwable) {
                // e.g. a malformed key that can't be encrypted — isolate and continue.
                $failed++;
                Log::warning('Web push send error: '.$throwable->getMessage(), [
                    'subscription_id' => $subscription->id,
                ]);
            }
        }

        return ['sent' => $sent, 'failed' => $failed, 'pruned' => $pruned];
    }
}
