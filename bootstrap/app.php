<?php

use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\DemoModeMiddleware;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\LocalizationManage;
use App\Http\Middleware\SystemLogsMiddleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
            'check-permission' => CheckPermission::class,
            'system-logs' => SystemLogsMiddleware::class,
            'demo' => DemoModeMiddleware::class,
            'active-user' => EnsureUserIsActive::class,
        ]);
        $middleware->web(
            append: [
                LocalizationManage::class,
            ]
        );
        $middleware->statefulApi();
        // This middleware only for ngrok usage, comment or delete when not using ngrok
        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR |
            Request::HEADER_X_FORWARDED_HOST |
            Request::HEADER_X_FORWARDED_PORT |
            Request::HEADER_X_FORWARDED_PROTO
        );
        // Configure unauthentication redirects
        $middleware->redirectGuestsTo(function ($request) {
            return route('admin.auth.login');
        });
        // Configure authentication redirects
        $middleware->redirectUsersTo(function ($request) {
            return route('admin.dashboard.index');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (AuthenticationException $e, $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthenticated. Please login to continue.',
                ], 401);
            }
        });

        $exceptions->render(function (UnauthorizedException $e, $request) {
            return response()->json([
                'status' => false,
                'message' => 'You are not authorized to access this route.',
            ], 403);
        });
    })->create();
