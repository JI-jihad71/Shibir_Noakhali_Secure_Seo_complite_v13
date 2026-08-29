<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with only essential foundational accounts & settings.
     * All demo/mock records (news, events, members, gallery, messages, applications) are excluded.
     */
    public function run(): void
    {
        // 1. Core Admin Users
        User::updateOrCreate(
            ['email' => 'superadmin@shibir.org.bd'],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'editor@shibir.org.bd'],
            [
                'name' => 'Content Editor',
                'password' => Hash::make('password'),
                'role' => 'content_editor',
                'email_verified_at' => now(),
            ]
        );

        // 2. Official Baseline Site Settings
        $settings = [
            'org_name_bn' => 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণ',
            'org_name_en' => 'Bangladesh Islami Chhatrashibir, Chhatrashibir Noakhali South',
            'org_short_name' => 'ছাত্রশিবির নোয়াখালী দক্ষিণ',
            'tagline_bn' => 'আল্লাহর সন্তুষ্টি অর্জনে জ্ঞান ও চরিত্রের সমন্বয়ে সমাজ বিনির্মাণ',
            'tagline_en' => 'Building society combining knowledge and character for the pleasure of Allah',
            'office_address_bn' => 'কার্যালয়, মাইজদী কোর্ট, নোয়াখালী — ৩৮০০, বাংলাদেশ',
            'office_address_en' => 'Office, Maijdee Court, Noakhali - 3800, Bangladesh',
            'office_phone' => '+৮৮০ ১৮০০-০০০০০০',
            'office_email' => 'noakhali@shibir.org.bd',
            'timezone' => 'Asia/Dhaka',
            'facebook_url' => 'https://facebook.com',
            'youtube_url' => 'https://youtube.com',
            'twitter_url' => 'https://twitter.com',
            'telegram_url' => 'https://t.me',
            'meta_description_default' => 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণের অফিসিয়াল পোর্টাল।',

            // About Page Dynamic Defaults
            'about_header_tagline_bn' => 'আদর্শ ও ঐতিহ্যের অভিযাত্রা',
            'about_header_tagline_en' => 'Journey of Ideals and Heritage',
            'about_title_bn' => 'আমাদের পরিচিতি ও লক্ষ্য-উদ্দেশ্য',
            'about_title_en' => 'About Us, Our Mission & Vision',
            'about_subtitle_bn' => 'একটি সোনালী প্রজন্মের স্বপ্ন ও সমাজ বিনির্মাণের অবিচল প্রত্যয়',
            'about_subtitle_en' => 'A vision for a golden generation and righteous society',
            'about_intro_title_bn' => 'সংক্ষিপ্ত ইতিহাস ও পটভূমি',
            'about_intro_title_en' => 'Brief History & Background',
            'about_intro_body_bn' => 'বাংলাদেশ ইসলামী ছাত্রশিবির একটি সুশৃঙ্খল ও আদর্শবাদী ছাত্রসংগঠন। প্রতিষ্ঠালগ্ন থেকেই এটি শিক্ষার্থীদের মাঝে নৈতিকতা, জ্ঞান ও দেশপ্রেমের আলো ছড়িয়ে দিতে নিরলস কাজ করে যাচ্ছে।',
            'about_intro_body_en' => 'Bangladesh Islami Chhatrashibir is an ideological student organization committed to character building and knowledge creation.',
            'about_mission_title_bn' => 'আমাদের সুনির্দিষ্ট লক্ষ্য',
            'about_mission_title_en' => 'Our Core Mission',
            'about_mission_desc_bn' => 'আল্লাহর সন্তুষ্টি অর্জনের উদ্দেশ্যে কুরআন ও সুন্নাহর আলোকে শিক্ষার্থীদের সার্বিক চরিত্র ও মেধার বিকাশ সাধন।',
            'about_mission_desc_en' => 'Nurturing students holistic character and intellect in the light of Quran and Sunnah to attain the pleasure of Allah.',
            'about_vision_title_bn' => 'আমাদের দূরদৃষ্টি ও প্রত্যাশা',
            'about_vision_title_en' => 'Our Vision',
            'about_vision_desc_bn' => 'একটি দুর্নীতিমুক্ত, সুখী, সমৃদ্ধ ও ইনসাফভিত্তিক আধুনিক সোনার বাংলাদেশ বিনির্মাণ।',
            'about_vision_desc_en' => 'Building a corruption-free, just, and prosperous nation led by capable and ethical youth.',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // 3. Baseline Mail Configuration (Row initialized, ready to receive live credentials in admin)
        \App\Models\MailSetting::firstOrCreate(
            ['id' => 1],
            [
                'smtp_host'        => null,
                'smtp_port'        => 587,
                'smtp_encryption'  => 'tls',
                'from_name'        => 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণ',
                'from_address'     => 'noakhali@shibir.org.bd',
            ]
        );

        // 4. Baseline Security & Firewall Configuration
        $securityDefaults = [
            'waf_enabled'              => '1',
            'max_probing_attempts'     => '10',
            'probing_decay_minutes'    => '60',
            'max_login_attempts'       => '5',
            'block_duration_hours'     => '24',
            'vpn_detection_enabled'    => '0',
            'two_factor_enabled'       => '0',
            'sqli_xss_filter_enabled'  => '1',
            'honeypot_enabled'         => '1',
            'alert_email'              => 'superadmin@shibir.org.bd',
        ];

        foreach ($securityDefaults as $secKey => $secVal) {
            \App\Models\SecuritySetting::updateOrCreate(['key' => $secKey], ['value' => $secVal]);
        }

        // Whitelist localhost addresses by default
        foreach (['127.0.0.1', '::1'] as $safeIp) {
            \App\Models\SecurityWhitelistedIp::firstOrCreate(
                ['ip_address' => $safeIp],
                ['label' => 'লোকালহোস্ট সিস্টেম']
            );
        }

        // 5. Developer Info (Permanent profile)
        $this->call(DeveloperInfoSeeder::class);

        // 5. Baseline Homepage Sliders
        \App\Models\Slider::firstOrCreate(
            ['title' => 'আদর্শ মানুষ গড়ার প্রত্যয়ে অবিচল ছাত্রসমাজ'],
            [
                'title_en'       => 'Committed Student Community in Building Ideal Citizens',
                'subtitle'       => 'জ্ঞান, চরিত্র ও দেশপ্রেমের সমন্বয়ে এক সোনালী সমাজ বিনির্মাণের প্রত্যয়',
                'subtitle_en'    => 'A determination to build a golden society through knowledge, character and patriotism',
                'button_text'    => 'আমাদের সম্পর্কে জানুন',
                'button_text_en' => 'Learn About Us',
                'button_link'    => '/about',
                'image_path'     => 'sliders/default-slide-1.jpg',
                'display_order'  => 1,
                'is_active'      => true,
            ]
        );

        \App\Models\Slider::firstOrCreate(
            ['title' => 'নৈতিক ও মেধাবী জাতি গঠনে ছাত্রশিবির নোয়াখালী দক্ষিণ'],
            [
                'title_en'       => 'Shibir Noakhali in Building a Moral and Meritorious Nation',
                'subtitle'       => 'ছাত্রদের শিক্ষাগত উন্নয়ন, নৈতিক প্রশিক্ষণ ও আর্তমানবতার সেবায় নিবেদিত',
                'subtitle_en'    => 'Dedicated to students educational development, moral training, and humanitarian service',
                'button_text'    => 'সদস্য হতে আবেদন',
                'button_text_en' => 'Apply for Membership',
                'button_link'    => '/membership',
                'image_path'     => 'sliders/default-slide-2.jpg',
                'display_order'  => 2,
                'is_active'      => true,
            ]
        );

        // 6. Baseline Notices
        \App\Models\Notice::firstOrCreate(
            ['title' => 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণের অফিসিয়াল পোর্টাল উদ্বোধন'],
            [
                'title_en'     => 'Inauguration of Official Web Portal of Bangladesh Islami Chhatrashibir Noakhali South',
                'content'      => 'ছাত্রশিবির নোয়াখালী দক্ষিণের সকল কার্যক্রম, সংবাদ ও সেবা এখন থেকে আমাদের অফিসিয়াল অনলাইন পোর্টালের মাধ্যমে পাওয়া যাবে।',
                'content_en'   => 'All activities, news, and services of Chhatrashibir Noakhali South are now accessible through our official online portal.',
                'link'         => '/about',
                'is_important' => true,
                'is_active'    => true,
                'publish_at'   => now(),
            ]
        );

        // 7. Baseline Branches
        $branches = [
            [
                'name'                  => 'নোয়াখালী বিজ্ঞান ও প্রযুক্তি বিশ্ববিদ্যালয় (নোবিপ্রবি) শাখা',
                'name_en'               => 'Noakhali Science & Technology University (NSTU) Branch',
                'slug'                  => 'nstu-branch',
                'institution_type'      => 'university',
                'location'              => 'সোনাপুর, নোয়াখালী — ৩৮১৪',
                'location_en'           => 'Sonapur, Noakhali - 3814',
                'description'           => 'উচ্চশিক্ষার অন্যতম শীর্ষ বিদ্যাপীঠ নোবিপ্রবি ক্যাম্পাসে শিক্ষার্থীদের নৈতিক ও মেধার উৎকর্ষ সাধনে নিবেদিত শাখা।',
                'description_en'        => 'Dedicated branch at NSTU campus nurturing moral values and academic excellence among university students.',
                'contact_person_name'   => 'ক্যাম্পাস সভাপতি',
                'contact_person_name_en'=> 'Campus President',
                'contact_phone'         => '+880 1811-000001',
                'contact_email'         => 'nstu@shibir.org.bd',
                'display_order'         => 1,
                'is_active'             => true,
            ],
            [
                'name'                  => 'নোয়াখালী সরকারি কলেজ শাখা',
                'name_en'               => 'Noakhali Government College Branch',
                'slug'                  => 'noakhali-govt-college-branch',
                'institution_type'      => 'college',
                'location'              => 'মাইজদী কোর্ট, নোয়াখালী',
                'location_en'           => 'Maijdee Court, Noakhali',
                'description'           => 'ঐতিহ্যবাহী নোয়াখালী সরকারি কলেজের শিক্ষার্থীদের চরিত্র গঠন ও ক্যারিয়ার সহায়তায় সক্রিয় শাখা।',
                'description_en'        => 'Active branch guiding students of historic Noakhali Government College in character and career development.',
                'contact_person_name'   => 'কলেজ সভাপতি',
                'contact_person_name_en'=> 'College President',
                'contact_phone'         => '+880 1811-000002',
                'contact_email'         => 'ngc@shibir.org.bd',
                'display_order'         => 2,
                'is_active'             => true,
            ],
            [
                'name'                  => 'মাইজদী পৌরসভা শাখা',
                'name_en'               => 'Maijdee Pourashava Branch',
                'slug'                  => 'maijdee-pourashava-branch',
                'institution_type'      => 'paurashava',
                'location'              => 'মাইজদী পৌর এলাকা, নোয়াখালী সদর',
                'location_en'           => 'Maijdee Town Area, Noakhali Sadar',
                'description'           => 'পৌর এলাকার বিভিন্ন শিক্ষাপ্রতিষ্ঠান ও আবাসিক ওয়ার্ডের সমন্বয়ে গঠিত প্রধান পৌর শাখা।',
                'description_en'        => 'Main municipal branch coordinating across schools, colleges and student residences in Maijdee.',
                'contact_person_name'   => 'পৌর সভাপতি',
                'contact_person_name_en'=> 'Municipal President',
                'contact_phone'         => '+880 1811-000003',
                'contact_email'         => 'maijdee@shibir.org.bd',
                'display_order'         => 3,
                'is_active'             => true,
            ],
            [
                'name'                  => 'বেগমগঞ্জ উপজেলা শাখা',
                'name_en'               => 'Begumganj Upazila Branch',
                'slug'                  => 'begumganj-upazila-branch',
                'institution_type'      => 'upazila',
                'location'              => 'চৌমুহনী, বেগমগঞ্জ, নোয়াখালী',
                'location_en'           => 'Chowmuhani, Begumganj, Noakhali',
                'description'           => 'বেগমগঞ্জ উপজেলার সকল কলেজ, মাদ্রাসা ও বিদ্যালয়ের শিক্ষার্থীদের সমন্বয়ে পরিচালিত শাখা।',
                'description_en'        => 'Upazila branch coordinating student activities across colleges, madrasas and schools in Begumganj.',
                'contact_person_name'   => 'উপজেলা সভাপতি',
                'contact_person_name_en'=> 'Upazila President',
                'contact_phone'         => '+880 1811-000004',
                'contact_email'         => 'begumganj@shibir.org.bd',
                'display_order'         => 4,
                'is_active'             => true,
            ],
        ];

        foreach ($branches as $branch) {
            \App\Models\Branch::updateOrCreate(['slug' => $branch['slug']], $branch);
        }

        // 8. Baseline News & Press Releases
        $newsItems = [
            [
                'title'        => 'মেধাবী শিক্ষার্থীদের মাঝে শিক্ষা উপকরণ ও বৃত্তি বিতরণ কর্মসূচি সম্পন্ন',
                'title_en'     => 'Educational materials and scholarship distribution program completed for meritorious students',
                'slug'         => 'scholarship-distribution-program-2026',
                'category'     => 'সমাজসেবা',
                'excerpt'      => 'ছাত্রশিবির নোয়াখালী দক্ষিণের আওতাধীন বিভিন্ন শিক্ষাপ্রতিষ্ঠানের অসচ্ছল ও মেধাবী শিক্ষার্থীদের মাঝে শিক্ষা সহায়তা প্রদান করা হয়।',
                'excerpt_en'   => 'Educational assistance and materials were provided to underprivileged and brilliant students across Noakhali.',
                'body'         => "বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণের উদ্যোগে অসচ্ছল ও মেধাবী শিক্ষার্থীদের শিক্ষা সহায়তা প্রদান কর্মসূচি অনুষ্ঠিত হয়েছে। শাখা সভাপতি এবং সেক্রেটারির উপস্থিতিতে শিক্ষার্থীদের মাঝে বই, খাতা ও আর্থিক সহায়তা তুলে দেওয়া হয়। বক্তারা বলেন, প্রতিটি শিক্ষার্থীর মেধার পূর্ণ বিকাশ ঘটিয়ে সুনাগরিক হিসেবে গড়ে তোলাই আমাদের লক্ষ্য।",
                'body_en'      => 'A scholarship and educational materials distribution program was held by Bangladesh Islami Chhatrashibir Chhatrashibir Noakhali South. Leaders handed over essential study aids to students.',
                'status'       => 'published',
                'published_at' => now()->subDays(2),
            ],
            [
                'title'        => 'পবিত্র মাহে রমাদান উপলক্ষে কুরআন শিক্ষা কোর্স ও দাওয়াতি পক্ষ ঘোষণা',
                'title_en'     => 'Quran learning course and Da\'wah campaign announced on the occasion of Holy Ramadan',
                'slug'         => 'ramadan-quran-learning-course-2026',
                'category'     => 'শিক্ষা ও সাহিত্য',
                'excerpt'      => 'শিক্ষার্থীদের কুরআন পাঠের বিশুদ্ধতা অর্জন ও আত্মশুদ্ধির লক্ষ্যে মাসব্যাপী বিশেষ প্রশিক্ষণ কর্মসূচি।',
                'excerpt_en'   => 'Month-long special Quranic learning course organized for students aiming at spiritual upliftment and moral excellence.',
                'body'         => "পবিত্র মাহে রমাদানকে স্বাগত জানিয়ে ছাত্রশিবির নোয়াখালী দক্ষিণের পক্ষ থেকে মাসব্যাপী কুরআন শিক্ষা কোর্স ও নৈতিক প্রশিক্ষণ ক্যাম্পের ঘোষণা দেওয়া হয়েছে। শাখার প্রতিটি উপশাখা ও ক্যাম্পাসে এটি পরিচালিত হবে।",
                'body_en'      => 'Chhatrashibir Noakhali South announces month-long Quran study courses and character-building workshops across all campuses.',
                'status'       => 'published',
                'published_at' => now()->subDays(5),
            ],
            [
                'title'        => 'ছাত্রশিবির নোয়াখালী দক্ষিণের বার্ষিক প্রতিনিধি সমাবেশ অনুষ্ঠিত',
                'title_en'     => 'Annual Representatives Conference of Chhatrashibir Noakhali South Held',
                'slug'         => 'annual-representatives-conference-2026',
                'category'     => 'সাংগঠনিক সংবাদ',
                'excerpt'      => 'বিগত বছরের কাজের পর্যালোচনা ও আগামী কর্মপরিকল্পনা নির্ধারণে প্রতিনিধি সমাবেশ সম্পন্ন।',
                'excerpt_en'   => 'Representatives Conference concluded reviewing past year achievements and outlining upcoming roadmap.',
                'body'         => "সুশৃঙ্খল পরিবেশে ছাত্রশিবির নোয়াখালী দক্ষিণের বার্ষিক প্রতিনিধি সমাবেশ অনুষ্ঠিত হয়েছে। সমাবেশে বিভিন্ন থানা ও ক্যাম্পাস শাখার দায়িত্বশীলবৃন্দ উপস্থিত ছিলেন।",
                'body_en'      => 'The annual representatives conference of Chhatrashibir Noakhali South concluded successfully with leaders from all units.',
                'status'       => 'published',
                'published_at' => now()->subDays(10),
            ],
        ];

        foreach ($newsItems as $item) {
            \App\Models\News::updateOrCreate(['slug' => $item['slug']], $item);
        }

        // 9. Baseline Events
        $events = [
            [
                'title'        => 'ক্যারিয়ার গাইডলাইন ও উচ্চশিক্ষা সেমিনার ২০২৬',
                'title_en'     => 'Career Guideline and Higher Education Seminar 2026',
                'slug'         => 'career-guideline-seminar-2026',
                'venue'        => 'অডিটোরিয়াম, মাইজদী কোর্ট, নোয়াখালী',
                'venue_en'     => 'Auditorium, Maijdee Court, Noakhali',
                'event_date'   => now()->addDays(7)->toDateString(),
                'event_time'   => 'সকাল ১০:০০ টা — বিকাল ৪:০০ টা',
                'description'  => 'এইচএসসি ও বিশ্ববিদ্যালয় ভর্তিচ্ছু শিক্ষার্থীদের জন্য বিশেষ ক্যারিয়ার কাউন্সেলিং এবং স্কিল ডেভেলপমেন্ট সেমিনার।',
                'description_en'=> 'Special career counseling and skill development seminar for college and admission aspiring students.',
                'is_featured'  => true,
            ],
            [
                'title'        => 'আন্তঃকলেজ বিতর্ক প্রতিযোগিতা ও পুরস্কার বিতরণী',
                'title_en'     => 'Inter-College Debate Competition and Prize Giving Ceremony',
                'slug'         => 'inter-college-debate-competition-2026',
                'venue'        => 'নোয়াখালী সরকারি কলেজ মিলনায়তন',
                'venue_en'     => 'Noakhali Government College Auditorium',
                'event_date'   => now()->addDays(14)->toDateString(),
                'event_time'   => 'দুপুর ২:৩০ টা',
                'description'  => 'যুক্তিনির্ভর চিন্তাশীল ছাত্রসমাজ গঠনে ছাত্রশিবির নোয়াখালী দক্ষিণের শীর্ষ কলেজসমূহের অংশগ্রহণে বার্ষিক বিতর্ক উৎসব।',
                'description_en'=> 'Annual debate festival featuring top colleges to encourage critical thinking and leadership.',
                'is_featured'  => false,
            ],
        ];

        foreach ($events as $event) {
            \App\Models\Event::updateOrCreate(['slug' => $event['slug']], $event);
        }

        // 10. Baseline Leadership / Committee
        $leaders = [
            [
                'name'            => 'শাখা সভাপতি',
                'name_en'         => 'Branch President',
                'position'        => 'সভাপতি',
                'position_en'     => 'President',
                'committee_level' => 'district',
                'unit_name'       => 'ছাত্রশিবির নোয়াখালী দক্ষিণ',
                'unit_name_en'    => 'Chhatrashibir Noakhali South',
                'display_order'   => 1,
                'phone'           => '+880 1800-000001',
                'email'           => 'president.noakhali@shibir.org.bd',
                'bio'             => 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণের সম্মানিত সভাপতি।',
                'is_visible'      => true,
            ],
            [
                'name'            => 'শাখা সেক্রেটারি',
                'name_en'         => 'Branch Secretary',
                'position'        => 'সেক্রেটারি',
                'position_en'     => 'Secretary',
                'committee_level' => 'district',
                'unit_name'       => 'ছাত্রশিবির নোয়াখালী দক্ষিণ',
                'unit_name_en'    => 'Chhatrashibir Noakhali South',
                'display_order'   => 2,
                'phone'           => '+880 1800-000002',
                'email'           => 'secretary.noakhali@shibir.org.bd',
                'bio'             => 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণের সম্মানিত সাধারণ সম্পাদক।',
                'is_visible'      => true,
            ],
            [
                'name'            => 'বায়তুলমাল সম্পাদক',
                'name_en'         => 'Finance Secretary',
                'position'        => 'বায়তুলমাল সম্পাদক',
                'position_en'     => 'Finance Secretary',
                'committee_level' => 'district',
                'unit_name'       => 'ছাত্রশিবির নোয়াখালী দক্ষিণ',
                'unit_name_en'    => 'Chhatrashibir Noakhali South',
                'display_order'   => 3,
                'is_visible'      => true,
            ],
            [
                'name'            => 'অফিস সম্পাদক',
                'name_en'         => 'Office Secretary',
                'position'        => 'অফিস সম্পাদক',
                'position_en'     => 'Office Secretary',
                'committee_level' => 'district',
                'unit_name'       => 'ছাত্রশিবির নোয়াখালী দক্ষিণ',
                'unit_name_en'    => 'Chhatrashibir Noakhali South',
                'display_order'   => 4,
                'is_visible'      => true,
            ],
        ];

        foreach ($leaders as $leader) {
            \App\Models\CommitteeMember::updateOrCreate(
                ['position' => $leader['position'], 'committee_level' => $leader['committee_level']],
                $leader
            );
        }

        // 11. Baseline Publications
        $publications = [
            [
                'title'          => 'সংবিধান ও সাংগঠনিক নির্দেশিকা',
                'title_en'       => 'Constitution and Organizational Guidelines',
                'slug'           => 'constitution-and-guidelines',
                'description'    => 'বাংলাদেশ ইসলামী ছাত্রশিবিরের সংবিধান, লক্ষ্য, উদ্দেশ্য ও কার্যপদ্ধতির প্রামাণ্য নির্দেশিকা।',
                'description_en' => 'Official constitution, aims, objectives and operational guidelines of Bangladesh Islami Chhatrashibir.',
                'file_path'      => 'publications/files/constitution.pdf',
                'file_size'      => '1.25 MB',
                'is_published'   => true,
            ],
            [
                'title'          => 'শিক্ষার্থী ক্যারিয়ার ও দিকনির্দেশনা হ্যান্ডবুক',
                'title_en'       => 'Student Career & Guidance Handbook',
                'slug'           => 'student-career-guidance-handbook',
                'description'    => 'শিক্ষার্থীদের পড়াশোনা, সময়ানুবর্তিতা এবং আধুনিক ক্যারিয়ার গঠনের বাস্তবমুখী গাইডলাইন।',
                'description_en' => 'Practical guideline for students on academic planning, time management and modern career excellence.',
                'file_path'      => 'publications/files/career_handbook.pdf',
                'file_size'      => '2.40 MB',
                'is_published'   => true,
            ],
        ];

        foreach ($publications as $pub) {
            \App\Models\Publication::updateOrCreate(['slug' => $pub['slug']], $pub);
        }
    }
}
