<?php

namespace Tests\Feature;

use App\Mail\AdminTwoFactorMail;
use App\Models\AdminTwoFactorCode;
use App\Models\SecurityBlockedIp;
use App\Models\SecurityLog;
use App\Models\SecuritySetting;
use App\Models\SecurityWhitelistedIp;
use App\Models\User;
use App\Services\FirewallService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SecurityFirewallTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $editor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::factory()->create([
            'name'     => 'Super Administrator',
            'email'    => 'superadmin@shibir.org.bd',
            'role'     => 'super_admin',
            'password' => bcrypt('password123'),
        ]);

        $this->editor = User::factory()->create([
            'name'     => 'Content Editor',
            'email'    => 'editor@shibir.org.bd',
            'role'     => 'content_editor',
            'password' => bcrypt('password123'),
        ]);

        Cache::flush();
    }

    /**
     * Test 1: Active Blocked IP gets 403 with blocked response page containing reason and IP.
     */
    public function test_active_blocked_ip_receives_blocked_page_with_reason(): void
    {
        $blockedIp = '103.45.67.89';
        SecurityBlockedIp::blockIp($blockedIp, 'অননুমোদিত ডিরেক্টরি প্রোবিং', 'high', 'system');

        $response = $this->withServerVariables(['REMOTE_ADDR' => $blockedIp])
            ->get('/');

        $response->assertStatus(403);
        $response->assertSee('অ্যাক্সেস সাময়িকভাবে স্থগিত করা হয়েছে');
        $response->assertSee('অননুমোদিত ডিরেক্টরি প্রোবিং');
        $response->assertSee($blockedIp);
    }

    /**
     * Test 2: Directory traversal and probing 10 times triggers auto-block.
     */
    public function test_probing_ten_times_triggers_auto_block(): void
    {
        $attackerIp = '198.51.100.25';
        $firewall = app(FirewallService::class);

        // First 9 attempts should not block
        for ($i = 1; $i <= 9; $i++) {
            $isBlocked = $firewall->recordProbingAttempt($attackerIp, 'অননুমোদিত চেষ্টা');
            $this->assertFalse($isBlocked);
            $this->assertFalse(SecurityBlockedIp::isBlocked($attackerIp));
        }

        // 10th attempt must trigger auto-block
        $isBlocked = $firewall->recordProbingAttempt($attackerIp, 'অননুমোদিত চেষ্টা');
        $this->assertTrue($isBlocked);
        $this->assertTrue(SecurityBlockedIp::isBlocked($attackerIp));

        // 11th request receives the 403 blocked screen
        $response = $this->withServerVariables(['REMOTE_ADDR' => $attackerIp])
            ->get('/');
        $response->assertStatus(403);
        $response->assertSee('অ্যাক্সেস সাময়িকভাবে স্থগিত করা হয়েছে');
    }

    /**
     * Test 3: Honeypot path immediately blocks attacker.
     */
    public function test_honeypot_path_immediately_blocks_attacker(): void
    {
        $botIp = '203.0.113.50';

        $response = $this->withServerVariables(['REMOTE_ADDR' => $botIp])
            ->get('/wp-login.php');

        $response->assertStatus(403);
        $response->assertSee('অ্যাক্সেস সাময়িকভাবে স্থগিত করা হয়েছে');
        $this->assertTrue(SecurityBlockedIp::isBlocked($botIp));
    }

    /**
     * Test 4: SQL Injection signature is intercepted.
     */
    public function test_sqli_payload_triggers_threat_log(): void
    {
        $attackerIp = '198.51.100.88';

        $response = $this->withServerVariables(['REMOTE_ADDR' => $attackerIp])
            ->get('/news?category=1%20UNION%20SELECT%20null,username,password%20FROM%20users');

        $this->assertDatabaseHas('security_logs', [
            'ip_address' => $attackerIp,
            'event_type' => 'sqli',
        ]);
    }

    /**
     * Test 5: Admin brute-force tracks failed attempts and shows progressive warning.
     */
    public function test_admin_brute_force_shows_warning_and_blocks_on_limit(): void
    {
        $attackerIp = '192.0.2.15';

        // 1st wrong attempt
        $response = $this->withServerVariables(['REMOTE_ADDR' => $attackerIp])
            ->post('/login', [
                'email'    => $this->superAdmin->email,
                'password' => 'wrongpass1',
            ]);

        $response->assertSessionHasErrors('email');

        // Repeat until threshold (5 attempts)
        for ($i = 2; $i <= 5; $i++) {
            $response = $this->withServerVariables(['REMOTE_ADDR' => $attackerIp])
                ->post('/login', [
                    'email'    => $this->superAdmin->email,
                    'password' => "wrongpass{$i}",
                ]);
        }

        // On 5th attempt, IP is blocked
        $this->assertTrue(SecurityBlockedIp::isBlocked($attackerIp));
    }

    /**
     * Test 6: Super Admin can access security dashboard and view metrics.
     */
    public function test_super_admin_can_access_security_dashboard(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->get('/admin/security');

        $response->assertStatus(200);
        $response->assertSee('নিরাপত্তা ও ফায়ারওয়াল ব্যবস্থাপনা');
        $response->assertSee('সক্রিয় ব্লকড আইপি');
    }

    /**
     * Test 7: Content Editor is forbidden from security dashboard.
     */
    public function test_content_editor_is_forbidden_from_security_dashboard(): void
    {
        $response = $this->actingAs($this->editor)
            ->get('/admin/security');

        $response->assertStatus(403);
    }

    /**
     * Test 8: Super Admin can manually block and unblock an IP.
     */
    public function test_super_admin_can_block_and_unblock_ip(): void
    {
        $targetIp = '103.111.222.33';

        // Block IP
        $response = $this->actingAs($this->superAdmin)
            ->post('/admin/security/block', [
                'ip_address'     => $targetIp,
                'reason'         => 'সন্দেহজনক DDoS প্যাটার্ন',
                'threat_level'   => 'critical',
                'duration_hours' => 24,
            ]);

        $response->assertRedirect();
        $this->assertTrue(SecurityBlockedIp::isBlocked($targetIp));

        // Unblock IP
        $blockedRecord = SecurityBlockedIp::where('ip_address', $targetIp)->first();
        $response = $this->actingAs($this->superAdmin)
            ->post("/admin/security/unblock/{$blockedRecord->id}");

        $response->assertRedirect();
        $this->assertFalse(SecurityBlockedIp::isBlocked($targetIp));
    }

    /**
     * Test 9: Super Admin can whitelist an IP.
     */
    public function test_super_admin_can_whitelist_ip(): void
    {
        $trustedIp = '103.200.100.5';

        $response = $this->actingAs($this->superAdmin)
            ->post('/admin/security/whitelist', [
                'ip_address' => $trustedIp,
                'label'      => 'হেড অফিস আইপি',
            ]);

        $response->assertRedirect();
        $this->assertTrue(SecurityWhitelistedIp::isWhitelisted($trustedIp));
    }

    /**
     * Test 10: Super Admin can update security settings.
     */
    public function test_super_admin_can_update_security_settings(): void
    {
        $response = $this->actingAs($this->superAdmin)
            ->post('/admin/security/settings', [
                'waf_enabled'             => '1',
                'max_probing_attempts'    => '15',
                'probing_decay_minutes'   => '120',
                'max_login_attempts'      => '6',
                'block_duration_hours'    => '48',
                'vpn_detection_enabled'   => '1',
                'two_factor_enabled'      => '1',
                'sqli_xss_filter_enabled' => '1',
                'honeypot_enabled'        => '1',
                'alert_email'             => 'security@shibir.org.bd',
            ]);

        $response->assertRedirect();
        $this->assertEquals('15', SecuritySetting::get('max_probing_attempts'));
        $this->assertEquals('1', SecuritySetting::get('two_factor_enabled'));
        $this->assertEquals('1', SecuritySetting::get('vpn_detection_enabled'));
    }

    /**
     * Test 11: 2FA Login Flow (OTP Generation and Verification).
     */
    public function test_two_factor_authentication_workflow(): void
    {
        Mail::fake();

        // Enable 2FA
        SecuritySetting::set('two_factor_enabled', '1');

        // Step 1: Login with valid credentials
        $response = $this->post('/login', [
            'email'    => $this->superAdmin->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('2fa.show'));
        $this->assertGuest(); // Not fully authenticated yet

        Mail::assertSent(AdminTwoFactorMail::class, function ($mail) {
            return $mail->hasTo($this->superAdmin->email);
        });

        // Step 2: Extract generated code from DB
        $codeRecord = AdminTwoFactorCode::where('user_id', $this->superAdmin->id)
            ->where('is_used', false)
            ->first();
        $this->assertNotNull($codeRecord);

        // Generate a known test code
        $plainCode = AdminTwoFactorCode::generateForUser($this->superAdmin);

        // Step 3: Enter invalid code -> fails
        $response = $this->withSession(['2fa_user_id' => $this->superAdmin->id])
            ->post('/2fa', [
                'code' => '000000',
            ]);
        $response->assertSessionHasErrors('code');
        $this->assertGuest();

        // Step 4: Enter valid code -> successfully logs in and redirects to admin dashboard
        $response = $this->withSession(['2fa_user_id' => $this->superAdmin->id])
            ->post('/2fa', [
                'code' => $plainCode,
            ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->superAdmin);
    }
}
