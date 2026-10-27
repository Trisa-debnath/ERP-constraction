<?php

namespace App\Http\Middleware;

use App\Repositories\SystemLogRepository;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * SystemLogsMiddleware
 *
 * WHEN:  Every authenticated POST / PUT / PATCH / DELETE request.
 * WHY:   Gives a full trail of WHAT was written, by WHO, from WHERE,
 *        with the sanitised payload and HTTP response code.
 *        Applied globally via bootstrap/app.php → web middleware stack.
 */
class SystemLogsMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (Auth::check() && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            try {
                SystemLogRepository::logFromRequest($request, $response->getStatusCode());
            } catch (\Throwable $e) {
                Log::error('[SystemLog] Failed to write log: ' . $e->getMessage(), [
                    'url'   => $request->fullUrl(),
                    'trace' => $e->getTraceAsString(),
                ]);
            }
        }

        return $response;
    }
}
