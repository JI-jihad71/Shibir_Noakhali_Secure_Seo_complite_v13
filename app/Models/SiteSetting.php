<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Get all settings as a key => value array with persistent caching.
     */
    public static function allSettings(): array
    {
        return Cache::rememberForever('site_settings_all_map', function () {
            try {
                return static::pluck('value', 'key')->toArray();
            } catch (\Throwable $e) {
                return [];
            }
        });
    }

    /**
     * Retrieve a setting by key with an optional default.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        $all = static::allSettings();
        if (array_key_exists($key, $all) && $all[$key] !== null && $all[$key] !== '') {
            return $all[$key];
        }
        return $default;
    }

    /**
     * Set a setting value and immediately clear the cache.
     */
    public static function set(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        static::clearCache();
    }

    /**
     * Invalidate the settings cache across all keys.
     */
    public static function clearCache(): void
    {
        Cache::forget('site_settings_all_map');
    }
}
