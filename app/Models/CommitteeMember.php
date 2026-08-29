<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommitteeMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_en',
        'photo',
        'position',
        'position_en',
        'committee_level',
        'unit_name',
        'unit_name_en',
        'display_order',
        'phone',
        'email',
        'bio',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
            'display_order' => 'integer',
        ];
    }

    public function getDisplayNameAttribute(): string
    {
        if (app()->getLocale() === 'en' && !empty($this->name_en)) {
            return $this->name_en;
        }
        return $this->name;
    }

    public function getDisplayPositionAttribute(): string
    {
        if (app()->getLocale() === 'en' && !empty($this->position_en)) {
            return $this->position_en;
        }
        return $this->position;
    }

    public function getDisplayUnitNameAttribute(): ?string
    {
        if (app()->getLocale() === 'en' && !empty($this->unit_name_en)) {
            return $this->unit_name_en;
        }
        return $this->unit_name;
    }

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true)->orderBy('display_order', 'asc');
    }
}
