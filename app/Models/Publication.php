<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publication extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'title_en',
        'slug',
        'description',
        'description_en',
        'cover_image',
        'file_path',
        'file_size',
        'is_published',
        'download_count',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'download_count' => 'integer',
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

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->latest();
    }
}
