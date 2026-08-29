<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\Event;
use App\Models\CommitteeMember;
use App\Models\GalleryAlbum;
use App\Models\Publication;
use App\Models\MembershipApplication;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_is_accessible(): void
    {
        \App\Models\News::create([
            'title' => 'টেস্ট সংবাদ শিরোনাম',
            'slug' => 'test-news-headline',
            'category' => 'প্রেস বিজ্ঞপ্তি',
            'body' => 'সংবাদ বিবরণ',
            'status' => 'published',
            'published_at' => now(),
        ]);

        \App\Models\Branch::create([
            'name' => 'সোনাপুর কলেজ শাখা',
            'slug' => 'sonapur-college',
            'institution_type' => 'college',
            'description' => 'শাখার বিবরণ',
            'is_active' => true,
        ]);

        \App\Models\GalleryAlbum::create([
            'title' => 'বার্ষিক সম্মেলন ২০২৬',
            'slug' => 'annual-conf-2026',
            'event_date' => now(),
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('টেস্ট সংবাদ শিরোনাম');
        $response->assertSee('সোনাপুর কলেজ শাখা');
        $response->assertSee('বার্ষিক সম্মেলন ২০২৬');
        $response->assertSee(route('news.index'));
        $response->assertSee(route('events.index'));
        $response->assertSee(route('leadership'));
        $response->assertSee(route('branches.index'));
        $response->assertSee(route('gallery.index'));
        $response->assertSee(route('publications.index'));
        $response->assertSee(route('membership'));
        $response->assertSee(route('contact'));
    }

    public function test_about_page_is_accessible(): void
    {
        $response = $this->get('/about');
        $response->assertStatus(200);
    }

    public function test_about_page_renders_dynamic_site_settings(): void
    {
        \App\Models\SiteSetting::set('about_title_bn', 'আমাদের গৌরবময় পরিচিতি');
        \App\Models\SiteSetting::set('about_intro_title_bn', 'ঐতিহাসিক পরিচিতি');
        \App\Models\SiteSetting::set('about_mission_title_bn', 'আমাদের সুনির্দিষ্ট লক্ষ্য');
        \App\Models\SiteSetting::set('about_vision_title_bn', 'আমাদের ভবিষ্যৎ দৃষ্টিভঙ্গি');

        $response = $this->get('/about');
        $response->assertStatus(200);
        $response->assertSee('আমাদের গৌরবময় পরিচিতি');
        $response->assertSee('ঐতিহাসিক পরিচিতি');
        $response->assertSee('আমাদের সুনির্দিষ্ট লক্ষ্য');
        $response->assertSee('আমাদের ভবিষ্যৎ দৃষ্টিভঙ্গি');
    }

    public function test_admin_can_update_timezone_setting(): void
    {
        $superAdmin = \App\Models\User::factory()->create(['role' => 'super_admin']);

        $response = $this->actingAs($superAdmin)->put(route('admin.settings.update'), [
            'org_name_bn' => 'বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা শাখা',
            'timezone'    => 'Asia/Dhaka',
        ]);

        $response->assertRedirect(route('admin.settings.edit'));
        $this->assertEquals('Asia/Dhaka', \App\Models\SiteSetting::get('timezone'));
    }

    public function test_admin_can_upload_and_remove_favicon(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $superAdmin = \App\Models\User::factory()->create(['role' => 'super_admin']);

        $file = \Illuminate\Http\UploadedFile::fake()->image('favicon.png', 32, 32);

        $response = $this->actingAs($superAdmin)->put(route('admin.settings.update'), [
            'org_name_bn'  => 'বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা শাখা',
            'site_favicon' => $file,
        ]);

        $response->assertRedirect(route('admin.settings.edit'));
        $faviconPath = \App\Models\SiteSetting::get('site_favicon');
        $this->assertNotNull($faviconPath);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($faviconPath);

        // Test removal
        $removeResponse = $this->actingAs($superAdmin)->put(route('admin.settings.update'), [
            'org_name_bn'    => 'বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা শাখা',
            'remove_favicon' => '1',
        ]);

        $removeResponse->assertRedirect(route('admin.settings.edit'));
        $this->assertNull(\App\Models\SiteSetting::get('site_favicon'));
    }

    public function test_leadership_page_is_accessible(): void
    {
        $response = $this->get('/leadership');
        $response->assertStatus(200);
    }

    public function test_news_index_is_accessible(): void
    {
        $response = $this->get('/news');
        $response->assertStatus(200);
    }

    public function test_news_detail_resolves_by_slug(): void
    {
        $news = News::create([
            'title'        => 'টেস্ট সংবাদ',
            'slug'         => 'test-sonbad',
            'body'         => 'এটি একটি টেস্ট সংবাদ বডি।',
            'category'     => 'সাধারণ',
            'status'       => 'published',
            'published_at' => now()->subHour(),
        ]);

        $response = $this->get("/news/{$news->slug}");
        $response->assertStatus(200);
    }

    public function test_events_index_is_accessible(): void
    {
        $response = $this->get('/events');
        $response->assertStatus(200);
    }

    public function test_gallery_index_is_accessible(): void
    {
        $response = $this->get('/gallery');
        $response->assertStatus(200);
    }

    public function test_publications_index_is_accessible(): void
    {
        $response = $this->get('/publications');
        $response->assertStatus(200);
    }

    public function test_membership_form_is_accessible(): void
    {
        $response = $this->get('/membership');
        $response->assertStatus(200);
    }

    public function test_membership_submission_creates_application(): void
    {
        $response = $this->post('/membership', [
            'name' => 'আবদুল্লাহ আল মামুন',
            'phone' => '01712345678',
            'institution' => 'নোয়াখালী বিজ্ঞান ও প্রযুক্তি বিশ্ববিদ্যালয়',
            'thana' => 'নোয়াখালী সদর',
        ]);

        $response->assertRedirect('/membership');
        $this->assertDatabaseHas('membership_applications', [
            'name' => 'আবদুল্লাহ আল মামুন',
            'phone' => '01712345678',
        ]);
    }

    public function test_contact_page_is_accessible(): void
    {
        $response = $this->get('/contact');
        $response->assertStatus(200);
    }

    public function test_contact_submission_stores_message(): void
    {
        $response = $this->post('/contact', [
            'name'    => 'করিম উদ্দিন',
            'email'   => 'karim@example.com',
            'message' => 'এটি একটি টেস্ট বার্তা।',
        ]);

        $response->assertRedirect('/contact');
        $this->assertDatabaseHas('contact_messages', [
            'name'  => 'করিম উদ্দিন',
            'email' => 'karim@example.com',
        ]);
    }

    public function test_language_switcher_sets_locale_to_english(): void
    {
        $response = $this->get('/lang/en');
        $this->assertEquals('en', session('locale'));
    }

    public function test_language_switcher_sets_locale_to_bengali(): void
    {
        $response = $this->get('/lang/bn');
        $this->assertEquals('bn', session('locale'));
    }

    public function test_invalid_locale_is_ignored(): void
    {
        session(['locale' => 'bn']);
        $this->get('/lang/fr');
        $this->assertEquals('bn', session('locale'));
    }

    public function test_sitemap_xml_is_served(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/xml; charset=UTF-8');
    }

    public function test_admin_can_update_developer_info(): void
    {
        $superAdmin = \App\Models\User::factory()->create(['role' => 'super_admin']);

        $response = $this->actingAs($superAdmin)->put(route('admin.developer.update'), [
            'name'         => 'MD Ziaul Islam',
            'age'          => 19,
            'education'    => 'HSC Passed (2026)',
            'position'     => 'কর্মী',
            'email'        => 'ziaul@example.com',
            'phone'        => '+880 1800-000000',
            'skills_input' => 'PHP, Laravel, Tailwind CSS, Alpine.js',
            'bio'          => 'Full stack web developer specialized in Laravel.',
            'website_url'  => 'https://ziaulislam.dev',
            'github_url'   => 'https://github.com/ziaulislam',
            'facebook_url' => 'https://facebook.com/ziaulislam',
            'linkedin_url' => 'https://linkedin.com/in/ziaulislam',
        ]);

        $response->assertRedirect(route('admin.developer.edit'));
        $this->assertDatabaseHas('developer_info', [
            'name'        => 'MD Ziaul Islam',
            'email'       => 'ziaul@example.com',
            'website_url' => 'https://ziaulislam.dev',
            'phone'       => '+880 1800-000000',
        ]);
    }

    public function test_dev_info_page_renders_all_developer_data(): void
    {
        \App\Models\DeveloperInfo::truncate();
        \App\Models\DeveloperInfo::create([
            'name'         => 'MD Ziaul Islam',
            'age'          => 19,
            'education'    => 'HSC Passed (2026)',
            'position'     => 'কর্মী',
            'email'        => 'ziaul@example.com',
            'phone'        => '+880 1800-000000',
            'skills'       => ['PHP', 'Laravel', 'MySQL'],
            'bio'          => 'Full stack web developer specialized in Laravel.',
            'website_url'  => 'https://ziaulislam.dev',
            'github_url'   => 'https://github.com/ziaulislam',
            'facebook_url' => 'https://facebook.com/ziaulislam',
            'linkedin_url' => 'https://linkedin.com/in/ziaulislam',
        ]);

        $response = $this->get('/dev-info');
        $response->assertStatus(200);
        $response->assertSee('MD Ziaul Islam');
        $response->assertSee('19 years');
        $response->assertSee('HSC Passed (2026)');
        $response->assertSee('কর্মী');
        $response->assertSee('https://ziaulislam.dev');
        $response->assertSee('ziaul@example.com');
        $response->assertSee('+880 1800-000000');
        $response->assertSee('Laravel');
        $response->assertSee('https://github.com/ziaulislam');
    }
}
