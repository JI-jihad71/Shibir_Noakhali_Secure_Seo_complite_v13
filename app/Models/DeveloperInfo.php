<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeveloperInfo extends Model
{
    protected $table = 'developer_info';

    protected $fillable = [
        'name',
        'age',
        'education',
        'position',
        'photo_path',
        'bio',
        'email',
        'phone',
        'skills',
        'website_url',
        'github_url',
        'facebook_url',
        'linkedin_url',
    ];

    protected function casts(): array
    {
        return [
            'skills' => 'array',
            'age'    => 'integer',
        ];
    }
}
