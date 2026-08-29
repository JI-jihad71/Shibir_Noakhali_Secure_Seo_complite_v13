<?php

namespace App\Services;

use App\Models\SecurityBlockedIp;
use App\Models\SecurityLog;
use App\Models\SecuritySetting;
use App\Models\SecurityWhitelistedIp;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class FirewallService
{
    /**
     * Common directory traversal and probing signatures.
     */
    protected static array $traversalPatterns = [
        '/\.\./',
        '/\.\.%2f/i',
        '/\.\.%5c/i',
        '/%2e%2e%2f/i',
        '/%2e%2e\//i',
        '/\.env/i',
        '/\.git/i',
        '/\.svn/i',
        '/\.htaccess/i',
        '/etc\/passwd/i',
        '/proc\/self/i',
        '/boot\.ini/i',
        '/win\.ini/i',
        '/wp-config/i',
        '/configuration\.php/i',
    ];

    /**
     * Honeypot attack target paths.
     */
    protected static array $honeypotPaths = [
        'wp-login.php',
        'wp-admin',
        'xmlrpc.php',
        'eval-stdin.php',
        'phpmyadmin',
        'pma',
        'admin.php',
        'shell.php',
        'cpanel',
        'boaform',
        'solr',
        'actuator/health',
        'telescope',
        '_profiler',
    ];

    /**
     * Dangerous SQL Injection and XSS signatures.
     */
    protected static array $exploitPatterns = [
        '/union\s+all\s+select/i',
        '/union\s+select/i',
        '/<script\b[^>]*>(.*?)<\/script>/is',
        '/javascript\s*:/i',
        '/base64_decode\s*\(/i',
        '/exec\s*\(/i',
        '/passthru\s*\(/i',
        '/system\s*\(/i',
        '/shell_exec\s*\(/i',
        '/information_schema/i',
        '/load_file\s*\(/i',
        '/into\s+outfile/i',
    ];

    /**
     * Inspect an incoming HTTP request against firewall rules.
     */
    public function inspect(Request $request): ?Response
    {
        // Never block installation routes, storage serving, or health check
        if ($request->is('install*') || $request->is('storage*') || $request->is('up')) {
            return null;
        }

        try {
            $ip = $request->ip() ?? '127.0.0.1';

            // 1. Check if IP is whitelisted
            if (SecurityWhitelistedIp::isWhitelisted($ip)) {
                return null;
            }

            // 2. Check if IP is already actively blocked
            if (SecurityBlockedIp::isBlocked($ip)) {
                SecurityLog::logEvent('blocked_visit', 'high', 'blocked', 'Blocked IP attempted to access', $ip);
                return $this->renderBlockedResponse($ip, SecurityBlockedIp::getBlockRecord($ip));
            }

            // If WAF is globally disabled in settings, allow request
            if (!SecuritySetting::isWafEnabled()) {
                return null;
            }

        $path = ltrim($request->path(), '/');
        $rawUri = $request->getRequestUri();
        $queryString = (string) $request->getQueryString();

        // 3. VPN / Proxy Detection Check
        if (SecuritySetting::isVpnDetectionEnabled() && $this->isVpnOrProxy($request)) {
            $isBlocked = $this->recordProbingAttempt(
                $ip,
                'অ্যানোনিমাস প্রক্সি বা VPN সনাক্ত হয়েছে',
                'high',
                'VPN Headers: ' . json_encode($this->getVpnHeaders($request))
            );

            SecurityLog::logEvent('vpn', 'high', $isBlocked ? 'blocked' : 'logged', 'VPN / Anonymous Proxy Detected', $ip);

            if ($isBlocked) {
                return $this->renderBlockedResponse($ip, SecurityBlockedIp::getBlockRecord($ip));
            }
        }

        // 4. Honeypot Trap Paths Check
        if (SecuritySetting::get('honeypot_enabled', '1')) {
            foreach (static::$honeypotPaths as $trap) {
                if (stripos($path, $trap) === 0 || stripos($path, '/' . $trap) !== false) {
                    $blockRecord = SecurityBlockedIp::blockIp(
                        $ip,
                        'স্বয়ংক্রিয় হ্যাকিং স্ক্রিপ্ট বা হনিপট ফাঁদ স্পর্শ করার চেষ্টা (' . $trap . ')',
                        'critical',
                        'system'
                    );

                    SecurityLog::logEvent('honeypot', 'critical', 'blocked', "Hit honeypot: {$trap}", $ip);

                    return $this->renderBlockedResponse($ip, $blockRecord);
                }
            }
        }

        // 5. Directory Traversal and Sensitive File Probing Check
        foreach (static::$traversalPatterns as $pattern) {
            if (preg_match($pattern, $rawUri) || preg_match($pattern, $queryString)) {
                $isBlocked = $this->recordProbingAttempt(
                    $ip,
                    'ডিরেক্টরি ম্যানিপুলেশন বা অননুমোদিত ফাইল খোঁজার চেষ্টা',
                    'high',
                    "Raw URI: {$rawUri}"
                );

                SecurityLog::logEvent('traversal', 'high', $isBlocked ? 'blocked' : 'warned', "Pattern matched: {$pattern}", $ip);

                if ($isBlocked) {
                    return $this->renderBlockedResponse($ip, SecurityBlockedIp::getBlockRecord($ip));
                }
            }
        }

        // 6. SQLi and XSS Exploit Signatures Check
        if (SecuritySetting::get('sqli_xss_filter_enabled', '1')) {
            $payloadToCheck = $queryString . ' ' . json_encode($request->except(['_token', 'password', 'password_confirmation', 'content', 'description']));

            foreach (static::$exploitPatterns as $pattern) {
                if (preg_match($pattern, $payloadToCheck)) {
                    $isBlocked = $this->recordProbingAttempt(
                        $ip,
                        'ক্ষতিকর স্ক্রিপ্ট ইনজেকশন বা SQLi অ্যাটাক পে-লোড সনাক্ত হয়েছে',
                        'critical',
                        "Payload matched: {$pattern}"
                    );

                    SecurityLog::logEvent('sqli', 'critical', $isBlocked ? 'blocked' : 'warned', "Exploit signature: {$pattern}", $ip);

                    if ($isBlocked) {
                        return $this->renderBlockedResponse($ip, SecurityBlockedIp::getBlockRecord($ip));
                    }
                }
            }
        }

            return null;
        } catch (\Throwable $e) {
            // Failsafe: on clean installation / DB connection issues, never block execution
            return null;
        }
    }

    /**
     * Record an unauthorized probing attempt or 404 scanning attempt.
     * When reaching max_probing_attempts (10 times threshold), auto-blocks the IP.
     */
    public function recordProbingAttempt(
        string $ip,
        string $reason = 'অননুমোদিত রিকোয়েস্ট বা ডিরেক্টরি প্রোবিং',
        string $threatLevel = 'medium',
        ?string $payload = null
    ): bool {
        try {
            if (SecurityWhitelistedIp::isWhitelisted($ip)) {
                return false;
            }

            $decayMinutes = (int) SecuritySetting::get('probing_decay_minutes', 60);
            $maxAttempts = (int) SecuritySetting::get('max_probing_attempts', 10);

            $cacheKey = "probing_attempts_{$ip}";
            $currentAttempts = (int) Cache::get($cacheKey, 0) + 1;
            Cache::put($cacheKey, $currentAttempts, $decayMinutes * 60);

            // If threshold reached, block IP
            if ($currentAttempts >= $maxAttempts) {
                $fullReason = "{$reason} (সীমা অতিক্রম: {$currentAttempts}/{$maxAttempts} বার অননুমোদিত চেষ্টা)";
                SecurityBlockedIp::blockIp($ip, $fullReason, $threatLevel, 'system');
                Cache::forget($cacheKey);
                return true;
            }

            return false;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Record an admin login brute-force failure.
     */
    public function recordAdminLoginFailure(string $ip, string $email): array
    {
        if (SecurityWhitelistedIp::isWhitelisted($ip)) {
            return ['blocked' => false, 'remaining' => 999];
        }

        $maxAttempts = (int) SecuritySetting::get('max_login_attempts', 5);
        $cacheKey = "admin_brute_force_{$ip}";
        $currentAttempts = (int) Cache::get($cacheKey, 0) + 1;
        Cache::put($cacheKey, $currentAttempts, 3600); // 1 hour window

        $remaining = max(0, $maxAttempts - $currentAttempts);

        SecurityLog::logEvent(
            'brute_force',
            $currentAttempts >= $maxAttempts ? 'critical' : 'medium',
            $currentAttempts >= $maxAttempts ? 'blocked' : 'warned',
            "Email tried: {$email} (Attempt {$currentAttempts}/{$maxAttempts})",
            $ip
        );

        if ($currentAttempts >= $maxAttempts) {
            SecurityBlockedIp::blockIp(
                $ip,
                "অ্যাডমিন প্যানেলে বারবার ভুল পাসওয়ার্ড দিয়ে ব্রুট-ফোর্স অ্যাটাকের চেষ্টা ({$maxAttempts} বার ব্যর্থ চেষ্টা)",
                'critical',
                'system'
            );
            Cache::forget($cacheKey);
            return ['blocked' => true, 'remaining' => 0];
        }

        return ['blocked' => false, 'remaining' => $remaining];
    }

    /**
     * Clear login failure counter on successful login.
     */
    public function clearAdminLoginFailures(string $ip): void
    {
        Cache::forget("admin_brute_force_{$ip}");
    }

    /**
     * Detect VPN / Proxy / Tor traffic via request headers.
     */
    public function isVpnOrProxy(Request $request): bool
    {
        $proxyHeaders = [
            'HTTP_VIA',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_FORWARDED_FOR',
            'HTTP_X_FORWARDED',
            'HTTP_FORWARDED',
            'HTTP_CLIENT_IP',
            'HTTP_FORWARDED_FOR_IP',
            'VIA',
            'X_FORWARDED_FOR',
            'FORWARDED_FOR',
            'X_FORWARDED',
            'FORWARDED',
            'CLIENT_IP',
            'FORWARDED_FOR_IP',
            'HTTP_PROXY_CONNECTION',
        ];

        foreach ($proxyHeaders as $header) {
            if ($request->server->has($header) && !empty($request->server->get($header))) {
                // If it's just standard localhost, ignore
                $val = $request->server->get($header);
                if ($val !== '127.0.0.1' && $val !== '::1' && !str_starts_with($val, '192.168.')) {
                    return true;
                }
            }
        }

        // Check for Tor exit node / proxy user-agents
        $ua = strtolower((string) $request->userAgent());
        if (str_contains($ua, 'torbrowser') || str_contains($ua, 'proxy') || str_contains($ua, 'vpn')) {
            return true;
        }

        return false;
    }

    /**
     * Extract detected proxy headers for logging.
     */
    protected function getVpnHeaders(Request $request): array
    {
        $detected = [];
        foreach (['HTTP_VIA', 'HTTP_X_FORWARDED_FOR', 'HTTP_FORWARDED_FOR', 'HTTP_CLIENT_IP', 'HTTP_PROXY_CONNECTION'] as $h) {
            if ($request->server->has($h)) {
                $detected[$h] = $request->server->get($h);
            }
        }
        return $detected;
    }

    /**
     * Render the custom blocked response page with reason.
     */
    public function renderBlockedResponse(string $ip, ?SecurityBlockedIp $blockRecord = null): Response
    {
        $reason = $blockRecord ? $blockRecord->reason : 'নিরাপত্তা নীতি লঙ্ঘনের কারণে আপনার আইপি ব্লক করা হয়েছে।';
        $blockedAt = $blockRecord && $blockRecord->blocked_at ? $blockRecord->blocked_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s');
        $referenceId = 'SEC-' . strtoupper(substr(md5($ip . $blockedAt), 0, 8));

        $html = view('errors.blocked', [
            'ip'          => $ip,
            'reason'      => $reason,
            'blockedAt'   => $blockedAt,
            'referenceId' => $referenceId,
            'expiresAt'   => $blockRecord?->expires_at?->format('Y-m-d H:i:s'),
        ])->render();

        return new Response($html, 403, [
            'Content-Type' => 'text/html; charset=utf-8',
            'Retry-After'  => '86400',
        ]);
    }
}
