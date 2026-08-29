<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;

    protected $fillable = [
        'image_path',
        'title',
        'title_en',
        'subtitle',
        'subtitle_en',
        'button_text',
        'button_text_en',
        'button_link',
        'display_order',
        'is_active',
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'is_active'     => 'boolean',
        'display_order' => 'integer',
        'start_date'    => 'date',
        'end_date'      => 'date',
    ];

    /**
     * Scope query to only retrieve active slides valid for current date.
     */
    public function scopeActive(Builder $query): Builder
    {
        $today = now()->toDateString();

        return $query->where('is_active', true)
            ->where(function ($q) use ($today) {
                $q->whereNull('start_date')
                  ->orWhere('start_date', '<=', $today);
            })
            ->where(function ($q) use ($today) {
                $q->whereNull('end_date')
                  ->orWhere('end_date', '>=', $today);
            })
            ->orderBy('display_order', 'asc')
            ->orderBy('id', 'asc');
    }

    /**
     * Localized title accessor.
     */
    public function getDisplayTitleAttribute(): ?string
    {
        if (app()->getLocale() === 'en' && !empty($this->title_en)) {
            return $this->title_en;
        }

        return $this->title;
    }

    /**
     * Localized subtitle accessor.
     */
    public function getDisplaySubtitleAttribute(): ?string
    {
        if (app()->getLocale() === 'en' && !empty($this->subtitle_en)) {
            return $this->subtitle_en;
        }

        return $this->subtitle;
    }

    /**
     * Localized button text accessor.
     */
    public function getDisplayButtonTextAttribute(): ?string
    {
        if (app()->getLocale() === 'en' && !empty($this->button_text_en)) {
            return $this->button_text_en;
        }

        return $this->button_text;
    }
}
