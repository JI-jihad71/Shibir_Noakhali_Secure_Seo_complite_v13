<?php

namespace App\Http\Middleware;

use App\Models\SecuritySetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorAuthenticated
{
    /**
     * Handle an incoming request and ensure 2FA verification if enabled.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && SecuritySetting::is2faEnabled()) {
            if (!$request->session()->get('2fa_verified', false)) {
                // If 2FA is required and not verified in this session, logout & redirect to 2fa
                $userId = auth()->id();
                auth()->logout();

                $request->session()->put('2fa_user_id', $userId);

                return redirect()->route('2fa.show');
            }
        }

        return $next($request);
    }
}
