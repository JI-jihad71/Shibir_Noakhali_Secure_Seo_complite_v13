<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryPhoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'gallery_album_id',
        'image',
        'caption',
        'caption_en',
        'display_order',
    ];

    public function album(): BelongsTo
    {
        return $this->belongsTo(GalleryAlbum::class, 'gallery_album_id');
    }

    public function getDisplayCaptionAttribute(): ?string
    {
        if (app()->getLocale() === 'en' && !empty($this->caption_en)) {
            return $this->caption_en;
        }
        return $this->caption;
    }
}
