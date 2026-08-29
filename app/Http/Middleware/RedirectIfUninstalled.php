<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfUninstalled
{
    /**
     * Handle an incoming request.
     *
     * If the site is not yet installed (storage/installed.lock does not exist),
     * automatically redirect to the /install wizard, unless already requesting an install route or asset.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip in testing environment so standard tests can execute normally
        if (app()->environment('testing')) {
            return $next($request);
        }

        $isInstalled = file_exists(storage_path('installed.lock'));

        if (!$isInstalled) {
            // Allow /install routes, storage file routes, and debug health checks
            if (!$request->is('install*') && !$request->is('storage*') && !$request->is('up')) {
                return redirect()->route('install.step1');
            }
        }

        return $next($request);
    }
}
