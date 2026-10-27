<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\SystemLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SystemLogRepository extends Repository
{
    public static function model()
    {
        return SystemLog::class;
    }

    /**
     * Capture rich data from a Request + Response status code.
     */
    public static function logFromRequest(Request $request, int $responseStatus = 200): SystemLog
    {
        $route    = $request->route();
        $userType = self::resolveUserType($request);
        $payload  = self::sanitizePayload($request->except(['_token', '_method']));

        return self::create([
            'user_id'          => Auth::id(),   // Auth::id() is always reliable in middleware context
            'action'           => $request->method() . ' | ' . ($route?->getName() ?? $request->path()),
            'method'           => $request->method(),
            'url'              => $request->fullUrl(),
            'route_name'       => $route?->getName(),
            'user_type'        => $userType,
            'ip'               => $request->ip(),
            'user_agent'       => $request->userAgent(),
            'session_id'       => $request->hasSession() ? $request->session()->getId() : null,
            'request_payload'  => $payload ?: null,
            'response_status'  => $responseStatus,
            'referer'          => $request->headers->get('referer'),
        ]);
    }

    /**
     * Original storeByRequest kept for backward compatibility with admin form.
     */
    public static function storeByRequest($request): SystemLog
    {
        return self::create([
            'user_id' => (int) $request->input('user_id'),
            'action'  => (string) $request->input('action'),
            'method'  => strtoupper($request->input('method', 'GET')),
            'url'     => $request->input('url'),
            'ip'      => (string) $request->input('ip'),
        ]);
    }

    public static function updateByRequest($request, $id): SystemLog
    {
        $log = self::findOrFail($id);
        $log->update([
            'user_id' => (int) $request->input('user_id', $log->user_id),
            'action'  => (string) $request->input('action', $log->action),
            'ip'      => (string) $request->input('ip', $log->ip),
        ]);

        return $log;
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private static function resolveUserType(Request $request): string
    {
        // Use route name — more reliable than URL path since admin routes
        // have no /admin/ URL prefix, they're only named admin.*
        $routeName = optional($request->route())->getName() ?? '';

        if (str_starts_with($routeName, 'admin.')) {
            return 'admin';
        }
        if (str_starts_with($routeName, 'customer.') || str_contains($request->path(), 'api/customer')) {
            return 'customer';
        }
        if (str_starts_with($routeName, 'driver.') || str_contains($request->path(), 'api/driver')) {
            return 'driver';
        }
        if (str_starts_with($routeName, 'restaurant.') || str_contains($request->path(), 'api/restaurant')) {
            return 'restaurant';
        }

        return 'web';
    }

    /** Strip sensitive keys from payload recursively. */
    private static function sanitizePayload(array $data): array
    {
        $sensitive = ['password', 'password_confirmation', 'token', 'secret', 'auth_token', 'api_key', 'twilio_auth_token'];

        array_walk_recursive($data, function (&$value, $key) use ($sensitive) {
            if (in_array(strtolower($key), $sensitive)) {
                $value = '***';
            }
        });

        return $data;
    }
}
