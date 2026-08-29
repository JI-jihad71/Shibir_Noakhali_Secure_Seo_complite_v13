<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SecurityBlockedIp;
use App\Models\SecurityLog;
use App\Models\SecuritySetting;
use App\Models\SecurityWhitelistedIp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminSecurityController extends Controller
{
    /**
     * Security & Firewall Overview Dashboard.
     */
    public function index(): View
    {
        $totalBlocked = SecurityBlockedIp::where('is_active', true)->count();
        $totalAttacksToday = SecurityLog::where('created_at', '>=', now()->startOfDay())->count();
        $criticalThreatsToday = SecurityLog::where('created_at', '>=', now()->startOfDay())
            ->whereIn('threat_level', ['high', 'critical'])
            ->count();
        $totalWhitelisted = SecurityWhitelistedIp::count();

        $recentLogs = SecurityLog::with('user')
            ->latest('created_at')
            ->take(10)
            ->get();

        $activeBlockedIps = SecurityBlockedIp::where('is_active', true)
            ->latest('blocked_at')
            ->take(5)
            ->get();

        $settings = SecuritySetting::allCached();

        return view('admin.security.index', [
            'totalBlocked'         => $totalBlocked,
            'totalAttacksToday'    => $totalAttacksToday,
            'criticalThreatsToday' => $criticalThreatsToday,
            'totalWhitelisted'     => $totalWhitelisted,
            'recentLogs'           => $recentLogs,
            'activeBlockedIps'     => $activeBlockedIps,
            'settings'             => $settings,
        ]);
    }

    /**
     * Blocked IPs Management.
     */
    public function blockedIps(Request $request): View
    {
        $query = SecurityBlockedIp::query()->latest('blocked_at');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('ip_address', 'like', "%{$search}%")
                  ->orWhere('reason', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            if ($status === 'active') {
                $query->where('is_active', true);
            } elseif ($status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $blockedIps = $query->paginate(20)->withQueryString();
        $whitelistedIps = SecurityWhitelistedIp::with('addedByUser')->latest()->get();

        return view('admin.security.blocked-ips', [
            'blockedIps'     => $blockedIps,
            'whitelistedIps' => $whitelistedIps,
        ]);
    }

    /**
     * Manually Block an IP Address.
     */
    public function blockIp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ip_address'     => ['required', 'ip'],
            'reason'         => ['required', 'string', 'max:255'],
            'threat_level'   => ['required', 'in:low,medium,high,critical'],
            'duration_hours' => ['required', 'integer', 'min:0', 'max:87600'],
        ], [
            'ip_address.required' => 'একটি সঠিক আইপি অ্যাড্রেস প্রদান করুন।',
            'ip_address.ip'       => 'আইপি অ্যাড্রেসের ফরম্যাট সঠিক নয়।',
            'reason.required'     => 'ব্লক করার কারণ উল্লেখ করুন।',
        ]);

        $ip = $validated['ip_address'];

        // Prevent blocking current admin IP
        if ($ip === $request->ip()) {
            return back()->with('error', 'নিরাপত্তার স্বার্থে আপনি আপনার বর্তমান নিজস্ব আইপি ব্লক করতে পারবেন না।');
        }

        SecurityBlockedIp::blockIp(
            $ip,
            $validated['reason'],
            $validated['threat_level'],
            'admin:' . auth()->user()->name,
            (int) $validated['duration_hours']
        );

        SecurityLog::logEvent('manual_block', 'high', 'blocked', "Manually blocked: {$validated['reason']}", $ip);

        return back()->with('success', "আইপি {$ip} সফলভাবে ব্লক করা হয়েছে।");
    }

    /**
     * Unblock an IP Address.
     */
    public function unblockIp(string $id): RedirectResponse
    {
        $record = SecurityBlockedIp::findOrFail($id);
        $ip = $record->ip_address;

        SecurityBlockedIp::unblockIp($ip);

        SecurityLog::logEvent('manual_unblock', 'low', 'unblocked', "Admin unblocked IP: {$ip}", $ip);

        return back()->with('success', "আইপি {$ip} সফলভাবে আনব্লক করা হয়েছে।");
    }

    /**
     * Delete Block Record.
     */
    public function destroyBlockedIp(string $id): RedirectResponse
    {
        $record = SecurityBlockedIp::findOrFail($id);
        $ip = $record->ip_address;
        
        SecurityBlockedIp::unblockIp($ip);
        $record->delete();

        return back()->with('success', "আইপি {$ip} রেকর্ড সফলভাবে মুছে ফেলা হয়েছে।");
    }

    /**
     * Whitelist an IP.
     */
    public function whitelistIp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ip_address' => ['required', 'ip', 'unique:security_whitelisted_ips,ip_address'],
            'label'      => ['nullable', 'string', 'max:100'],
        ], [
            'ip_address.required' => 'আইপি অ্যাড্রেস প্রদান করুন।',
            'ip_address.ip'       => 'আইপি অ্যাড্রেসের ফরম্যাট সঠিক নয়।',
            'ip_address.unique'   => 'এই আইপি ইতিমধ্যে হোয়াইটলিস্টে যুক্ত আছে।',
        ]);

        SecurityWhitelistedIp::addIp(
            $validated['ip_address'],
            $validated['label'] ?? 'অ্যাডমিন দ্বারা যুক্ত',
            auth()->id()
        );

        // If it was blocked, automatically unblock
        SecurityBlockedIp::unblockIp($validated['ip_address']);

        return back()->with('success', "আইপি {$validated['ip_address']} সুরক্ষিত হোয়াইটলিস্টে যুক্ত করা হয়েছে।");
    }

    /**
     * Remove an IP from Whitelist.
     */
    public function removeWhitelistIp(string $id): RedirectResponse
    {
        $record = SecurityWhitelistedIp::findOrFail($id);
        $ip = $record->ip_address;
        $record->delete();

        SecurityWhitelistedIp::removeIp($ip);

        return back()->with('success', "আইপি {$ip} হোয়াইটলিস্ট থেকে অপসারণ করা হয়েছে।");
    }

    /**
     * Security Activity & Attack Logs.
     */
    public function logs(Request $request): View
    {
        $query = SecurityLog::with('user')->latest('created_at');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('ip_address', 'like', "%{$search}%")
                  ->orWhere('url', 'like', "%{$search}%")
                  ->orWhere('payload', 'like', "%{$search}%");
            });
        }

        if ($eventType = $request->input('event_type')) {
            $query->where('event_type', $eventType);
        }

        if ($threatLevel = $request->input('threat_level')) {
            $query->where('threat_level', $threatLevel);
        }

        $logs = $query->paginate(30)->withQueryString();

        return view('admin.security.logs', [
            'logs' => $logs,
        ]);
    }

    /**
     * Clear Old Security Logs.
     */
    public function clearLogs(Request $request): RedirectResponse
    {
        $days = (int) $request->input('days', 30);

        if ($days === 0) {
            SecurityLog::truncate();
            return back()->with('success', 'সকল সিকিউরিটি লগ সফলভাবে মুছে ফেলা হয়েছে।');
        }

        $deleted = SecurityLog::where('created_at', '<', now()->subDays($days))->delete();

        return back()->with('success', "{$days} দিনের পূর্বের {$deleted}টি লগ মুছে ফেলা হয়েছে।");
    }

    /**
     * Security Configuration Settings Page.
     */
    public function settings(): View
    {
        $settings = SecuritySetting::allCached();

        return view('admin.security.settings', [
            'settings' => $settings,
        ]);
    }

    /**
     * Update Security Settings.
     */
    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'waf_enabled'             => ['nullable', 'boolean'],
            'max_probing_attempts'    => ['required', 'integer', 'min:3', 'max:100'],
            'probing_decay_minutes'   => ['required', 'integer', 'min:5', 'max:1440'],
            'max_login_attempts'      => ['required', 'integer', 'min:3', 'max:20'],
            'block_duration_hours'    => ['required', 'integer', 'min:0', 'max:87600'],
            'vpn_detection_enabled'   => ['nullable', 'boolean'],
            'two_factor_enabled'      => ['nullable', 'boolean'],
            'sqli_xss_filter_enabled' => ['nullable', 'boolean'],
            'honeypot_enabled'        => ['nullable', 'boolean'],
            'alert_email'             => ['nullable', 'email'],
        ]);

        $keys = [
            'waf_enabled'             => $request->has('waf_enabled') ? '1' : '0',
            'max_probing_attempts'    => (string) $validated['max_probing_attempts'],
            'probing_decay_minutes'   => (string) $validated['probing_decay_minutes'],
            'max_login_attempts'      => (string) $validated['max_login_attempts'],
            'block_duration_hours'    => (string) $validated['block_duration_hours'],
            'vpn_detection_enabled'   => $request->has('vpn_detection_enabled') ? '1' : '0',
            'two_factor_enabled'      => $request->has('two_factor_enabled') ? '1' : '0',
            'sqli_xss_filter_enabled' => $request->has('sqli_xss_filter_enabled') ? '1' : '0',
            'honeypot_enabled'        => $request->has('honeypot_enabled') ? '1' : '0',
            'alert_email'             => (string) ($validated['alert_email'] ?? ''),
        ];

        foreach ($keys as $k => $v) {
            SecuritySetting::set($k, $v);
        }

        SecurityLog::logEvent('settings_updated', 'low', 'updated', 'Admin updated security & firewall settings');

        return back()->with('success', 'সিকিউরিটি ও ফায়ারওয়াল কনফিগারেশন সফলভাবে সংরক্ষিত হয়েছে।');
    }
}
