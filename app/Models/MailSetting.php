<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;

class MailSetting extends Model
{
    use HasFactory;

    protected $table = 'mail_settings';

    protected $fillable = [
        'smtp_host',
        'smtp_port',
        'smtp_username',
        'smtp_password',
        'smtp_encryption',
        'from_address',
        'from_name',
    ];

    /**
     * Casts to guarantee encryption and correct types.
     */
    protected function casts(): array
    {
        return [
            'smtp_password' => 'encrypted',
            'smtp_port'     => 'integer',
        ];
    }

    /**
     * Get the single active MailSetting instance (cached).
     */
    public static function getSettings(): ?self
    {
        return Cache::remember('site_mail_settings', 3600, function () {
            return static::first();
        });
    }

    /**
     * Clear cached settings.
     */
    public static function clearCache(): void
    {
        Cache::forget('site_mail_settings');
    }

    /**
     * Apply database mail settings into runtime Laravel Config.
     * Falls back to .env if DB is not yet migrated or empty.
     */
    public static function applyConfig(): void
    {
        try {
            if (!Schema::hasTable('mail_settings')) {
                return;
            }

            $settings = static::getSettings();
            if ($settings && !empty($settings->smtp_host)) {
                Config::set('mail.default', 'smtp');
                Config::set('mail.mailers.smtp.transport', 'smtp');
                Config::set('mail.mailers.smtp.host', $settings->smtp_host);
                Config::set('mail.mailers.smtp.port', $settings->smtp_port ?? 587);
                Config::set('mail.mailers.smtp.username', $settings->smtp_username);
                Config::set('mail.mailers.smtp.password', $settings->smtp_password);

                $encryption = $settings->smtp_encryption;
                $scheme = match($encryption) {
                    'ssl'   => 'smtps',
                    'tls'   => null,
                    default => null,
                };
                $encValue = match($encryption) {
                    'ssl'   => 'ssl',
                    'tls'   => 'tls',
                    default => null,
                };

                Config::set('mail.mailers.smtp.scheme', $scheme);
                Config::set('mail.mailers.smtp.encryption', $encValue);

                if (!empty($settings->from_address)) {
                    Config::set('mail.from.address', $settings->from_address);
                }
                if (!empty($settings->from_name)) {
                    Config::set('mail.from.name', $settings->from_name);
                }
            }
        } catch (\Throwable $e) {
            // Silently fallback to .env config if DB connection is unavailable during boot
        }
    }
}
