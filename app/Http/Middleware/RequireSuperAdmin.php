<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireSuperAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isSuperAdmin()) {
            abort(403, 'অননুমোদিত অ্যাক্সেস। এই পৃষ্ঠাটি শুধুমাত্র সুপার অ্যাডমিনদের জন্য সংরক্ষিত। (Unauthorized access: Super Admin only.)');
        }

        return $next($request);
    }
}
