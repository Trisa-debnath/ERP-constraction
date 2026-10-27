<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Modules\Notifications\Services\NotificationPreferenceService;
use App\Modules\Notifications\Services\WebPushService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PushSubscriptionController extends Controller
{
    public function __construct(
        private readonly WebPushService $webPushService,
        private readonly NotificationPreferenceService $preferenceService,
    ) {}

    /**
     * Store (or refresh) the current user's browser push subscription.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'endpoint' => ['required', 'string', 'url'],
            'keys' => ['required', 'array'],
            'keys.p256dh' => ['required', 'string'],
            'keys.auth' => ['required', 'string'],
            'contentEncoding' => ['nullable', 'string'],
        ]);

        $data['user_agent'] = mb_substr((string) $request->userAgent(), 0, 255);

        $this->webPushService->saveSubscription($request->user(), $data);

        // Opt the user into push delivery (the button is the single control while
        // the notification-preferences page is hidden).
        $this->preferenceService->setPushEnabledForAll($request->user(), true);

        return response()->json(['status' => 'ok']);
    }

    /**
     * Remove a subscription (browser unsubscribed / permission revoked).
     */
    public function destroy(Request $request): JsonResponse
    {
        $data = $request->validate([
            'endpoint' => ['required', 'string'],
        ]);

        $this->webPushService->removeSubscription($data['endpoint']);

        // If the user has no remaining devices, turn push delivery off.
        if ($request->user()->pushSubscriptions()->doesntExist()) {
            $this->preferenceService->setPushEnabledForAll($request->user(), false);
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * Send a test push to the current user's own devices.
     */
    public function test(Request $request): JsonResponse
    {
        if (! $this->webPushService->isConfigured()) {
            return response()->json(['status' => 'error', 'message' => 'Web push is not configured.'], 422);
        }

        $result = $this->webPushService->sendToUser($request->user(), [
            'title' => __('Test notification'),
            'body' => __('Push notifications are working on this device. 🎉'),
            'url' => route('admin.dashboard.index'),
            'tag' => 'test',
        ]);

        return response()->json(['status' => 'ok', 'result' => $result]);
    }
}
