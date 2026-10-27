<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LocalizationManage
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->routeIs('admin.*')) {
            // Admin panel: use the admin-specific locale session key
            if (session()->has('locale')) {
                app()->setLocale(session('locale'));
            }
        } else {
            // Website / public pages: use the website-specific locale session key only
            if (session()->has('website_locale')) {
                app()->setLocale(session('website_locale'));
            }
        }

        return $next($request);
    }
}
