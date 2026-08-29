<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_en',
        'slug',
        'institution_type',
        'location',
        'location_en',
        'description',
        'description_en',
        'cover_image',
        'contact_person_name',
        'contact_person_name_en',
        'contact_phone',
        'contact_email',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'display_order' => 'integer',
    ];

    public static array $institutionTypes = [
        'upazila' => 'উপজেলা ও থানা শাখা',
        'paurashava' => 'পৌরসভা ও শহর শাখা',
        'college' => 'কলেজ শাখা',
        'university' => 'বিশ্ববিদ্যালয় শাখা',
        'madrasah' => 'মাদরাসা শাখা',
        'polytechnic' => 'পলিটেকনিক ইনস্টিটিউট',
        'school_college' => 'স্কুল ও কলেজ শাখা',
        'other' => 'অন্যান্য শাখা',
    ];

    public static array $institutionTypesEn = [
        'upazila' => 'Upazila / Thana Branch',
        'paurashava' => 'Paurashava / Town Branch',
        'college' => 'College Unit',
        'university' => 'University Unit',
        'madrasah' => 'Madrasah Unit',
        'polytechnic' => 'Polytechnic Institute',
        'school_college' => 'School & College Unit',
        'other' => 'Other Branch',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->orderBy('display_order', 'asc')
            ->orderBy('id', 'asc');
    }

    public function getDisplayNameAttribute(): string
    {
        if (app()->getLocale() === 'en' && !empty($this->name_en)) {
            return $this->name_en;
        }
        return $this->name;
    }

    public function getDisplayLocationAttribute(): ?string
    {
        if (app()->getLocale() === 'en' && !empty($this->location_en)) {
            return $this->location_en;
        }
        return $this->location;
    }

    public function getDisplayDescriptionAttribute(): string
    {
        if (app()->getLocale() === 'en' && !empty($this->description_en)) {
            return $this->description_en;
        }
        return $this->description;
    }

    public function getDisplayContactPersonNameAttribute(): ?string
    {
        if (app()->getLocale() === 'en' && !empty($this->contact_person_name_en)) {
            return $this->contact_person_name_en;
        }
        return $this->contact_person_name;
    }

    public function getInstitutionTypeLabelAttribute(): string
    {
        if (app()->getLocale() === 'en') {
            return self::$institutionTypesEn[$this->institution_type] ?? ucfirst(str_replace('_', ' ', $this->institution_type));
        }
        return self::$institutionTypes[$this->institution_type] ?? $this->institution_type;
    }
}
