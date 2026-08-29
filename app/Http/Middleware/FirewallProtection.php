<?php

namespace App\Http\Middleware;

use App\Services\FirewallService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class FirewallProtection
{
    protected FirewallService $firewall;

    public function __construct(FirewallService $firewall)
    {
        $this->firewall = $firewall;
    }

    /**
     * Handle an incoming request and apply WAF / Firewall rules.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Pre-execution inspection (IP block, Honeypot, Traversal, VPN, SQLi/XSS)
        $blockedResponse = $this->firewall->inspect($request);
        if ($blockedResponse) {
            return $blockedResponse;
        }

        $response = $next($request);

        // 2. Post-execution 404 / Probing scanning detection
        if ($response->getStatusCode() === 404 && $request->isMethod('GET')) {
            $path = $request->path();
            // Ignore static assets like images, js, css
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            $assetExts = ['css', 'js', 'jpg', 'jpeg', 'png', 'gif', 'svg', 'webp', 'ico', 'woff', 'woff2', 'ttf', 'map'];

            if (!in_array($ext, $assetExts, true)) {
                $ip = $request->ip() ?? '127.0.0.1';
                $isBlocked = $this->firewall->recordProbingAttempt(
                    $ip,
                    'অস্তিত্বহীন পেইজ বা গোপন ডিরেক্টরিতে স্ক্যানিং ও প্রোবিং করার চেষ্টা',
                    'medium',
                    "404 Path: /{$path}"
                );

                if ($isBlocked) {
                    return $this->firewall->renderBlockedResponse($ip);
                }
            }
        }

        return $response;
    }
}
