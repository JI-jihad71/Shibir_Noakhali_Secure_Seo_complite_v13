<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventReinstall
{
    /**
     * Handle an incoming request.
     *
     * If the installation is already locked (storage/installed.lock exists),
     * permanently block access to all /install routes.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $isInstalled = file_exists(storage_path('installed.lock'));

        // If the installation lock exists
        if ($isInstalled) {
            // Allow only the one-time complete page immediately after finishing install
            if ($request->routeIs('install.complete') && $request->session()->get('install_just_finished')) {
                return $next($request);
            }

            // Otherwise, permanently redirect away or return 404 for security
            return redirect()->route('home')->with('info', 'ওয়েবসাইট ইতিমধ্যে ইনস্টল ও কনফিগার করা আছে।');
        }

        return $next($request);
    }
}
