<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SecuritySetting extends Model
{
    protected $table = 'security_settings';

    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Get a cached setting value by key with fallback default.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $all = static::allCached();
        return $all[$key] ?? $default;
    }

    /**
     * Set / update a setting value.
     */
    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => (string) $value]
        );
        Cache::forget('security_settings_all');
    }

    /**
     * Get all settings as key => value array with caching.
     */
    public static function allCached(): array
    {
        return Cache::remember('security_settings_all', 300, function () {
            try {
                return static::pluck('value', 'key')->toArray();
            } catch (\Throwable $e) {
                return [];
            }
        });
    }

    /**
     * Check if WAF is enabled.
     */
    public static function isWafEnabled(): bool
    {
        return (bool) static::get('waf_enabled', '1');
    }

    /**
     * Check if 2FA is enabled.
     */
    public static function is2faEnabled(): bool
    {
        return (bool) static::get('two_factor_enabled', '0');
    }

    /**
     * Check if VPN detection is enabled.
     */
    public static function isVpnDetectionEnabled(): bool
    {
        return (bool) static::get('vpn_detection_enabled', '0');
    }
}
