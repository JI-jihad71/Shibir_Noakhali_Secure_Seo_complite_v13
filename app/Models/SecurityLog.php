<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SecurityLog extends Model
{
    protected $table = 'security_logs';

    public $timestamps = false;

    protected $fillable = [
        'ip_address',
        'user_id',
        'event_type',
        'url',
        'method',
        'user_agent',
        'payload',
        'threat_level',
        'action_taken',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Helper to quickly log a security event.
     */
    public static function logEvent(
        string $eventType,
        string $threatLevel = 'medium',
        string $actionTaken = 'logged',
        ?string $payload = null,
        ?string $ip = null,
        ?string $url = null,
        ?string $method = null
    ): ?self {
        try {
            $ip = $ip ?? request()->ip() ?? '127.0.0.1';
            $url = $url ?? request()->fullUrl();
            $method = $method ?? request()->method();
            $userAgent = request()->userAgent();
            $userId = auth()->id();

            return static::create([
                'ip_address'   => $ip,
                'user_id'      => $userId,
                'event_type'   => $eventType,
                'url'          => mb_substr($url, 0, 1000),
                'method'       => mb_substr($method, 0, 10),
                'user_agent'   => mb_substr((string) $userAgent, 0, 500),
                'payload'      => $payload ? mb_substr($payload, 0, 2000) : null,
                'threat_level' => $threatLevel,
                'action_taken' => $actionTaken,
                'created_at'   => now(),
            ]);
        } catch (\Throwable $e) {
            return null;
        }
    }
}
