<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Slider;
use App\Models\Notice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SliderAndNoticeTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_can_view_sliders_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.sliders.index'));
        $response->assertStatus(200);
        $response->assertSee('হোমপেজ স্লাইডার');
    }

    public function test_admin_can_create_and_toggle_slider(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('banner.jpg', 1920, 800);

        $response = $this->actingAs($this->admin)->post(route('admin.sliders.store'), [
            'image' => $file,
            'title' => 'টেস্ট স্লাইড',
            'title_en' => 'Test Slide',
            'subtitle' => 'টেস্ট সাবটাইটেল',
            'button_text' => 'ক্লিক করুন',
            'button_link' => '/about',
            'display_order' => 1,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.sliders.index'));
        $this->assertDatabaseHas('sliders', [
            'title' => 'টেস্ট স্লাইড',
            'title_en' => 'Test Slide',
            'is_active' => true,
        ]);

        $slider = Slider::where('title', 'টেস্ট স্লাইড')->first();
        $this->assertNotNull($slider);
        Storage::disk('public')->assertExists($slider->image_path);

        // Test toggle
        $toggleResponse = $this->actingAs($this->admin)->patch(route('admin.sliders.toggle', $slider));
        $toggleResponse->assertRedirect();
        $this->assertFalse($slider->fresh()->is_active);
    }

    public function test_admin_can_view_notices_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.notices.index'));
        $response->assertStatus(200);
        $response->assertSee('নোটিশ ও ঘোষণা');
    }

    public function test_admin_can_create_and_toggle_notice(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.notices.store'), [
            'title' => 'জরুরি নোটিশ টেস্ট',
            'title_en' => 'Urgent Notice Test',
            'content' => 'এটি একটি গুরুত্বপূর্ণ বার্তা',
            'link' => 'https://example.com',
            'is_important' => '1',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.notices.index'));
        $this->assertDatabaseHas('notices', [
            'title' => 'জরুরি নোটিশ টেস্ট',
            'is_important' => true,
            'is_active' => true,
        ]);

        $notice = Notice::where('title', 'জরুরি নোটিশ টেস্ট')->first();
        $this->assertNotNull($notice);

        // Test toggle
        $toggleResponse = $this->actingAs($this->admin)->patch(route('admin.notices.toggle', $notice));
        $toggleResponse->assertRedirect();
        $this->assertFalse($notice->fresh()->is_active);
    }

    public function test_active_slider_and_notice_render_on_homepage(): void
    {
        Storage::fake('public');

        $slider = Slider::create([
            'image_path' => 'sliders/test.jpg',
            'title' => 'সক্রিয় হোম স্লাইড',
            'is_active' => true,
            'display_order' => 1,
        ]);

        $notice = Notice::create([
            'title' => 'সক্রিয় জেলা নোটিশ',
            'content' => 'বিস্তারিত নোটিশ বিবরণ',
            'is_important' => true,
            'is_active' => true,
        ]);

        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('সক্রিয় হোম স্লাইড');
        $response->assertSee('সক্রিয় জেলা নোটিশ');
        $response->assertSee('জরুরি বিজ্ঞপ্তি');
    }

    public function test_inactive_and_expired_sliders_and_notices_are_hidden(): void
    {
        $inactiveSlider = Slider::create([
            'image_path' => 'sliders/hidden.jpg',
            'title' => 'লুকানো স্লাইড',
            'is_active' => false,
            'display_order' => 1,
        ]);

        $expiredNotice = Notice::create([
            'title' => 'মেয়াদোত্তীর্ণ নোটিশ',
            'is_active' => true,
            'expires_at' => now()->subDay(),
        ]);

        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertDontSee('লুকানো স্লাইড');
        $response->assertDontSee('মেয়াদোত্তীর্ণ নোটিশ');
    }
}
