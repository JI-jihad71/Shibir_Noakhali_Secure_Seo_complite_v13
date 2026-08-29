<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Hash;

class AdminTwoFactorCode extends Model
{
    protected $table = 'admin_two_factor_codes';

    protected $fillable = [
        'user_id',
        'code_hash',
        'expires_at',
        'is_used',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'is_used'    => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Generate a new 6-digit random code for the user.
     */
    public static function generateForUser(User $user, int $validMinutes = 10): string
    {
        // Invalidate any previous unused codes
        static::where('user_id', $user->id)
            ->where('is_used', false)
            ->update(['is_used' => true]);

        $plainCode = (string) random_int(100000, 999999);

        static::create([
            'user_id'    => $user->id,
            'code_hash'  => Hash::make($plainCode),
            'expires_at' => now()->addMinutes($validMinutes),
            'is_used'    => false,
        ]);

        return $plainCode;
    }

    /**
     * Verify a 6-digit code for a user.
     */
    public static function verifyCode(User $user, string $code): bool
    {
        $records = static::where('user_id', $user->id)
            ->where('is_used', false)
            ->where('expires_at', '>', now())
            ->latest()
            ->get();

        foreach ($records as $record) {
            if (Hash::check($code, $record->code_hash)) {
                $record->update(['is_used' => true]);
                return true;
            }
        }

        return false;
    }
}
