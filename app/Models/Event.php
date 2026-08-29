<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'title_en',
        'slug',
        'description',
        'description_en',
        'venue',
        'venue_en',
        'event_date',
        'event_time',
        'image',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'is_featured' => 'boolean',
        ];
    }

    public function getDisplayTitleAttribute(): string
    {
        if (app()->getLocale() === 'en' && !empty($this->title_en)) {
            return $this->title_en;
        }
        return $this->title;
    }

    public function getDisplayDescriptionAttribute(): ?string
    {
        if (app()->getLocale() === 'en' && !empty($this->description_en)) {
            return $this->description_en;
        }
        return $this->description;
    }

    public function getDisplayVenueAttribute(): string
    {
        if (app()->getLocale() === 'en' && !empty($this->venue_en)) {
            return $this->venue_en;
        }
        return $this->venue;
    }

    public function getIsUpcomingAttribute(): bool
    {
        return $this->event_date->isFuture() || $this->event_date->isToday();
    }

    public function scopeUpcoming($query)
    {
        return $query->where('event_date', '>=', now()->toDateString())
            ->orderBy('event_date', 'asc');
    }

    public function scopePast($query)
    {
        return $query->where('event_date', '<', now()->toDateString())
            ->orderBy('event_date', 'desc');
    }
}
