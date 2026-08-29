<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MailLog extends Model
{
    use HasFactory;

    protected $table = 'mail_logs';

    protected $fillable = [
        'to_address',
        'subject',
        'type',
        'status',
        'error_message',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
        ];
    }

    /**
     * Record a mail log entry.
     */
    public static function log(string $toAddress, string $subject, string $type, string $status = 'queued', ?string $errorMessage = null): self
    {
        return static::create([
            'to_address'    => $toAddress,
            'subject'       => $subject,
            'type'          => $type,
            'status'        => $status,
            'error_message' => $errorMessage ? mb_substr($errorMessage, 0, 2000) : null,
            'sent_at'       => $status === 'sent' ? now() : null,
        ]);
    }
}
