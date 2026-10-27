<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DemoModeMiddleware
{
    private const BLOCKED_METHODS = ['POST', 'PUT', 'PATCH', 'DELETE'];

    public function handle(Request $request, Closure $next): Response
    {
        if (config('setting.demo_mode') && in_array($request->method(), self::BLOCKED_METHODS)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => __('This action is disabled in demo mode.'),
                ], 403);
            }

            return redirect()->back()->withErrors([
                'demo' => __('This action is disabled in demo mode.'),
            ]);
        }

        return $next($request);
    }
}
