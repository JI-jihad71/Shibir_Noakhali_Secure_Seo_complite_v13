<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\News;
use App\Models\Event;
use App\Models\Publication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/login');
    }

    public function test_content_editor_can_access_dashboard_and_crud(): void
    {
        $editor = User::factory()->create([
            'role' => 'content_editor',
        ]);

        $response = $this->actingAs($editor)->get('/admin');
        $response->assertStatus(200);

        $response = $this->actingAs($editor)->get('/admin/news');
        $response->assertStatus(200);

        $response = $this->actingAs($editor)->get('/admin/events');
        $response->assertStatus(200);
    }

    public function test_content_editor_is_blocked_from_site_settings_and_admin_users(): void
    {
        $editor = User::factory()->create([
            'role' => 'content_editor',
        ]);

        $response = $this->actingAs($editor)->get('/admin/settings');
        $response->assertStatus(403);

        $response = $this->actingAs($editor)->get('/admin/users');
        $response->assertStatus(403);
    }

    public function test_super_admin_has_full_access(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
        ]);

        $response = $this->actingAs($superAdmin)->get('/admin');
        $response->assertStatus(200);

        $response = $this->actingAs($superAdmin)->get('/admin/settings');
        $response->assertStatus(200);

        $response = $this->actingAs($superAdmin)->get('/admin/users');
        $response->assertStatus(200);
    }

    public function test_super_admin_can_create_news(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
        ]);

        $response = $this->actingAs($superAdmin)->post('/admin/news', [
            'title' => 'টেস্ট সংবাদ শিরোনাম',
            'title_en' => 'Test News Title',
            'category' => 'প্রেস বিজ্ঞপ্তি',
            'body' => 'এটি একটি টেস্ট সংবাদ বডি।',
            'status' => 'published',
        ]);

        $response->assertRedirect('/admin/news');
        $this->assertDatabaseHas('news', [
            'title' => 'টেস্ট সংবাদ শিরোনাম',
            'category' => 'প্রেস বিজ্ঞপ্তি',
        ]);
    }
}
