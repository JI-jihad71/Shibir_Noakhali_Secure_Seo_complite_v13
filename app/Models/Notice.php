<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'title_en',
        'content',
        'content_en',
        'link',
        'is_important',
        'is_active',
        'publish_at',
        'expires_at',
    ];

    protected $casts = [
        'is_important' => 'boolean',
        'is_active'    => 'boolean',
        'publish_at'   => 'datetime',
        'expires_at'   => 'datetime',
    ];

    /**
     * Scope query to only retrieve active notices valid for current timestamp.
     */
    public function scopeActive(Builder $query): Builder
    {
        $now = now();

        return $query->where('is_active', true)
            ->where(function ($q) use ($now) {
                $q->whereNull('publish_at')
                  ->orWhere('publish_at', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>=', $now);
            })
            ->orderBy('is_important', 'desc')
            ->orderBy('created_at', 'desc');
    }

    /**
     * Localized title accessor.
     */
    public function getDisplayTitleAttribute(): string
    {
        if (app()->getLocale() === 'en' && !empty($this->title_en)) {
            return $this->title_en;
        }

        return $this->title;
    }

    /**
     * Localized content accessor.
     */
    public function getDisplayContentAttribute(): ?string
    {
        if (app()->getLocale() === 'en' && !empty($this->content_en)) {
            return $this->content_en;
        }

        return $this->content;
    }
}
