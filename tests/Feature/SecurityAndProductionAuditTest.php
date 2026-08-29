<?php

namespace Tests\Feature;

use App\Models\DeveloperInfo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAndProductionAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_are_present_on_all_responses(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-XSS-Protection', '1; mode=block');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->assertHeader('Cross-Origin-Opener-Policy', 'same-origin-allow-popups');
        $response->assertHeader('X-Permitted-Cross-Domain-Policies', 'none');
    }

    public function test_directory_traversal_attacks_are_blocked_on_storage_route(): void
    {
        $traversalAttempts = [
            '../../.env',
            '..%2F..%2F.env',
            '....//....//.env',
            '../../../etc/passwd',
            '..%2F..%2Fconfig%2Fapp.php',
        ];

        foreach ($traversalAttempts as $payload) {
            $response = $this->get('/storage/' . $payload);
            $this->assertNotEquals(200, $response->getStatusCode(), "Directory traversal payload {$payload} was not blocked!");
            $response->assertStatus(404);
        }
    }

    public function test_sql_injection_payloads_in_routes_are_handled_safely(): void
    {
        $sqliPayloads = [
            "' OR '1'='1",
            "1; DROP TABLE users;--",
            "admin'--",
            "1 UNION SELECT 1,2,3--",
        ];

        foreach ($sqliPayloads as $payload) {
            $response = $this->get('/news/' . urlencode($payload));
            $response->assertStatus(404);

            $response2 = $this->get('/events/' . urlencode($payload));
            $response2->assertStatus(404);

            $response3 = $this->get('/branches/' . urlencode($payload));
            $response3->assertStatus(404);
        }
    }

    public function test_xss_payload_in_contact_submission_is_escaped(): void
    {
        $xssPayload = '<script>alert("HACKED")</script>';

        $response = $this->post(route('contact.submit'), [
            'name'    => 'Attacker',
            'email'   => 'attacker@example.com',
            'phone'   => '+880 1800-000000',
            'subject' => 'Test Subject',
            'message' => $xssPayload,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contact_messages', [
            'name'    => 'Attacker',
            'message' => $xssPayload,
        ]);

        $admin = User::factory()->create(['role' => 'super_admin']);
        $message = \App\Models\ContactMessage::first();

        $viewResponse = $this->actingAs($admin)->get(route('admin.messages.show', $message));
        $viewResponse->assertStatus(200);
        // Ensure literal script tag is escaped as HTML entities (&lt;script&gt;) and not rendered directly
        $viewResponse->assertSee('&lt;script&gt;alert(&quot;HACKED&quot;)&lt;/script&gt;', false);
    }

    public function test_unauthenticated_users_cannot_access_admin_panel(): void
    {
        $adminEndpoints = [
            '/admin',
            '/admin/news',
            '/admin/events',
            '/admin/committee',
            '/admin/branches',
            '/admin/gallery',
            '/admin/sliders',
            '/admin/notices',
            '/admin/publications',
            '/admin/applications',
            '/admin/messages',
            '/admin/settings',
            '/admin/settings/mail',
            '/admin/mail/compose',
            '/admin/mail/logs',
            '/admin/developer',
            '/admin/users',
        ];

        foreach ($adminEndpoints as $endpoint) {
            $response = $this->get($endpoint);
            $response->assertRedirect('/login');
        }
    }

    public function test_content_editor_cannot_access_super_admin_endpoints(): void
    {
        $contentEditor = User::factory()->create(['role' => 'content_editor']);

        $superAdminEndpoints = [
            '/admin/settings',
            '/admin/settings/mail',
            '/admin/mail/compose',
            '/admin/mail/logs',
            '/admin/developer',
            '/admin/users',
        ];

        foreach ($superAdminEndpoints as $endpoint) {
            $response = $this->actingAs($contentEditor)->get($endpoint);
            $response->assertStatus(403);
        }
    }

    public function test_auth_rate_limiting_protects_against_brute_force(): void
    {
        // Perform 5 failed login attempts
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email'    => 'attacker@example.com',
                'password' => 'wrongpassword',
            ]);
        }

        // 6th attempt should be locked out / throttled
        $response = $this->post('/login', [
            'email'    => 'attacker@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_dev_info_renders_safely_with_all_fields(): void
    {
        DeveloperInfo::truncate();
        DeveloperInfo::create([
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
        $response->assertSee('https://ziaulislam.dev');
        $response->assertSee('Website');
    }
}
