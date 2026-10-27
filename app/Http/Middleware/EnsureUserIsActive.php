<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->is_active) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                abort(403, 'Inactive accounts cannot access the application.');
            }

            return redirect()
                ->route('admin.auth.login')
                ->withErrors(['email' => __('Your account is inactive. Please contact an administrator.')]);
        }

        return $next($request);
    }
}
