<?php

namespace Database\Seeders;

use App\Models\DeveloperInfo;
use Illuminate\Database\Seeder;

class DeveloperInfoSeeder extends Seeder
{
    /**
     * Seed the developer profile.
     * Photo is stored at public/images/developer/ziaul-islam.jpg
     * which is version-controlled — so a fresh git clone + migrate --seed
     * restores both the DB record AND the photo automatically.
     */
    public function run(): void
    {
        DeveloperInfo::updateOrCreate(
            ['name' => 'MD Ziaul Islam'],
            [
                'age'          => 19,
                'education'    => 'HSC Passed (2026)',
                'position'     => 'কর্মী',
                'photo_path'   => 'images/developer/ziaul-islam.jpg',
                'bio'          => null,
                'email'        => null,
                'phone'        => null,
                'skills'       => ['PHP', 'Laravel', 'MySQL', 'Tailwind CSS', 'Alpine.js', 'HTML', 'CSS', 'JavaScript'],
                'github_url'   => null,
                'facebook_url' => null,
                'linkedin_url' => null,
            ]
        );
    }
}
