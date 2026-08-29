<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SecurityBlockedIp extends Model
{
    protected $table = 'security_blocked_ips';

    protected $fillable = [
        'ip_address',
        'reason',
        'threat_level',
        'attempt_count',
        'blocked_by',
        'is_active',
        'blocked_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active'   => 'boolean',
            'blocked_at'  => 'datetime',
            'expires_at'  => 'datetime',
        ];
    }

    /**
     * Check if a given IP is actively blocked.
     */
    public static function isBlocked(string $ip): bool
    {
        $cacheKey = "ip_blocked_{$ip}";

        return (bool) Cache::remember($cacheKey, 60, function () use ($ip) {
            try {
                $record = static::where('ip_address', $ip)
                    ->where('is_active', true)
                    ->first();

                if (!$record) {
                    return false;
                }

                // If an expiration date exists and is in the past, unblock automatically
                if ($record->expires_at && $record->expires_at->isPast()) {
                    $record->update(['is_active' => false]);
                    return false;
                }

                return true;
            } catch (\Throwable $e) {
                return false;
            }
        });
    }

    /**
     * Get the active block record for an IP.
     */
    public static function getBlockRecord(string $ip): ?self
    {
        try {
            return static::where('ip_address', $ip)
                ->where('is_active', true)
                ->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Block an IP address.
     */
    public static function blockIp(
        string $ip,
        string $reason,
        string $threatLevel = 'high',
        string $blockedBy = 'system',
        ?int $durationHours = null
    ): self {
        if ($durationHours === null) {
            $durationHours = (int) SecuritySetting::get('block_duration_hours', 24);
        }

        $expiresAt = $durationHours > 0 ? now()->addHours($durationHours) : null;

        $record = static::updateOrCreate(
            ['ip_address' => $ip],
            [
                'reason'        => $reason,
                'threat_level'  => $threatLevel,
                'blocked_by'    => $blockedBy,
                'is_active'     => true,
                'blocked_at'    => now(),
                'expires_at'    => $expiresAt,
            ]
        );

        $record->increment('attempt_count');

        Cache::forget("ip_blocked_{$ip}");
        Cache::put("ip_blocked_{$ip}", true, 3600);

        return $record;
    }

    /**
     * Unblock an IP address.
     */
    public static function unblockIp(string $ip): bool
    {
        Cache::forget("ip_blocked_{$ip}");
        
        return (bool) static::where('ip_address', $ip)->update([
            'is_active'  => false,
            'expires_at' => now(),
        ]);
    }
}
