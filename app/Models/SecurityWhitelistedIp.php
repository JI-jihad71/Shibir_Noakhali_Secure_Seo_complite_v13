<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class SecurityWhitelistedIp extends Model
{
    protected $table = 'security_whitelisted_ips';

    protected $fillable = [
        'ip_address',
        'label',
        'added_by',
    ];

    public function addedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    /**
     * Check if an IP is whitelisted.
     */
    public static function isWhitelisted(string $ip): bool
    {
        $whitelisted = Cache::remember('security_whitelisted_ips_list', 300, function () {
            try {
                return static::pluck('ip_address')->toArray();
            } catch (\Throwable $e) {
                return [];
            }
        });

        return in_array($ip, $whitelisted, true) || in_array($ip, ['127.0.0.1', '::1'], true);
    }

    public static function addIp(string $ip, ?string $label = null, ?int $userId = null): self
    {
        Cache::forget('security_whitelisted_ips_list');

        return static::updateOrCreate(
            ['ip_address' => $ip],
            ['label' => $label, 'added_by' => $userId]
        );
    }

    public static function removeIp(string $ip): bool
    {
        Cache::forget('security_whitelisted_ips_list');
        return (bool) static::where('ip_address', $ip)->delete();
    }
}
