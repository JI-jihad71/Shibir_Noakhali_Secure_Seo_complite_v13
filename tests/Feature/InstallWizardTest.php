<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InstallWizardTest extends TestCase
{
    protected string $lockPath;
    protected static bool $lockOriginallyExisted = false;
    protected static string $originalLockContent = '';

    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();
        $lockPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'installed.lock';
        self::$lockOriginallyExisted = file_exists($lockPath);
        if (self::$lockOriginallyExisted) {
            self::$originalLockContent = (string) file_get_contents($lockPath);
        }
    }

    public static function tearDownAfterClass(): void
    {
        $lockPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'installed.lock';
        if (self::$lockOriginallyExisted && !empty(self::$originalLockContent)) {
            @file_put_contents($lockPath, self::$originalLockContent);
        }
        parent::tearDownAfterClass();
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->lockPath = storage_path('installed.lock');
        if (File::exists($this->lockPath)) {
            @File::delete($this->lockPath);
        }
    }

    protected function tearDown(): void
    {
        if (File::exists($this->lockPath)) {
            @File::delete($this->lockPath);
        }
        parent::tearDown();
    }

    public function test_step1_requirements_screen_can_be_rendered(): void
    {
        $response = $this->get('/install');

        $response->assertStatus(200);
        $response->assertSee('সার্ভার ও সিস্টেম পরিবেশ পরীক্ষা');
        $response->assertSee('PHP সংস্করণ');
        $response->assertSee('প্রয়োজনীয় পিএইচপি এক্সটেনশন');
        $response->assertSee('ফোল্ডার পারমিশন');
    }

    public function test_step1_saves_base_url_and_redirects_to_step2(): void
    {
        $response = $this->post('/install/step1', [
            'app_url' => 'http://127.0.0.1:8000',
        ]);

        $response->assertRedirect('/install/database');
        $response->assertSessionHas('install.app_url', 'http://127.0.0.1:8000');
    }

    public function test_step2_database_screen_can_be_rendered(): void
    {
        $response = $this->withSession([
            'install.app_url' => 'http://127.0.0.1:8000',
        ])->get('/install/database');

        $response->assertStatus(200);
        $response->assertSee('ডাটাবেজ সংযোগ বিবরণ');
        $response->assertSee('ডাটাবেজ হোস্ট');
        $response->assertSee('ডাটাবেজের নাম');
    }

    public function test_step2_fails_with_invalid_database_credentials(): void
    {
        $response = $this->post('/install/database', [
            'db_host'     => '127.0.0.1',
            'db_port'     => '3306',
            'db_database' => 'non_existent_db_' . uniqid(),
            'db_username' => 'invalid_user_' . uniqid(),
            'db_password' => 'invalid_pass_' . uniqid(),
        ]);

        $response->assertSessionHasErrors('db_error');
    }

    public function test_step2_passes_with_valid_database_credentials(): void
    {
        $dbHost = config('database.connections.mysql.host', '127.0.0.1');
        $dbPort = config('database.connections.mysql.port', '3306');
        $dbDatabase = config('database.connections.mysql.database', 'shibir_noakhali_final');
        $dbUser = config('database.connections.mysql.username', 'root');
        $dbPass = config('database.connections.mysql.password', '');

        $response = $this->post('/install/database', [
            'db_host'     => $dbHost,
            'db_port'     => $dbPort,
            'db_database' => $dbDatabase,
            'db_username' => $dbUser,
            'db_password' => $dbPass,
        ]);

        $response->assertRedirect('/install/admin');
        $response->assertSessionHas('install.database');
    }

    public function test_step3_admin_screen_can_be_rendered(): void
    {
        $response = $this->withSession([
            'install.app_url' => 'http://127.0.0.1:8000',
            'install.database' => ['db_host' => '127.0.0.1', 'db_port' => 3306, 'db_database' => 'test', 'db_username' => 'root', 'db_password' => ''],
        ])->get('/install/admin');

        $response->assertStatus(200);
        $response->assertSee('সুপার অ্যাডমিন একাউন্ট তৈরি');
    }

    public function test_step3_validates_admin_data_and_password_confirmation(): void
    {
        // Mismatched passwords
        $response = $this->post('/install/admin', [
            'name'                  => 'Super Admin',
            'email'                 => 'admin@shibir.org.bd',
            'password'              => 'StrongPassword123!',
            'password_confirmation' => 'DifferentPassword123!',
        ]);
        $response->assertSessionHasErrors('password');

        // Short password
        $response = $this->post('/install/admin', [
            'name'                  => 'Super Admin',
            'email'                 => 'admin@shibir.org.bd',
            'password'              => '123',
            'password_confirmation' => '123',
        ]);
        $response->assertSessionHasErrors('password');

        // Valid data
        $response = $this->post('/install/admin', [
            'name'                  => 'Test Super Admin',
            'email'                 => 'superadmin@test.org',
            'password'              => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
        ]);

        $response->assertRedirect('/install/process');
        $response->assertSessionHas('install.admin');
    }

    public function test_step4_process_screen_can_be_rendered(): void
    {
        $response = $this->withSession([
            'install.app_url'  => 'http://127.0.0.1:8000',
            'install.database' => ['db_host' => '127.0.0.1', 'db_port' => 3306, 'db_database' => 'test_db', 'db_username' => 'root', 'db_password' => ''],
            'install.admin'    => ['name' => 'Super Admin', 'email' => 'admin@test.org', 'password' => 'password123'],
        ])->get('/install/process');

        $response->assertStatus(200);
        $response->assertSee('ইনস্টলেশন তথ্য পর্যালোচনা');
        $response->assertSee('ওয়েবসাইট ইনস্টল করুন');
    }

    public function test_route_based_storage_file_serving_works(): void
    {
        // Put a test file in storage/app/public
        $testFileName = 'test_image_' . uniqid() . '.txt';
        $testContent = 'Hello Shibir Storage File Test';
        File::put(storage_path('app/public/' . $testFileName), $testContent);

        $response = $this->get('/storage/' . $testFileName);

        $response->assertStatus(200);
        $this->assertEquals(200, $response->getStatusCode());

        // Cleanup
        @File::delete(storage_path('app/public/' . $testFileName));
    }

    public function test_route_based_storage_404_on_missing_file_and_blocks_traversal(): void
    {
        // Missing file
        $response = $this->get('/storage/missing_file_' . uniqid() . '.jpg');
        $response->assertStatus(404);

        // Path traversal attempt
        $response = $this->get('/storage/../../.env');
        $response->assertStatus(404);
    }

    public function test_prevent_reinstall_middleware_permanently_locks_install_routes_when_lock_file_exists(): void
    {
        // Simulate installed state
        File::put(storage_path('installed.lock'), json_encode(['installed_at' => now()->toIso8601String()]));

        // Attempting to visit any /install routes should redirect to home
        $response = $this->get('/install');
        $response->assertRedirect('/');

        $response = $this->get('/install/database');
        $response->assertRedirect('/');

        $response = $this->get('/install/admin');
        $response->assertRedirect('/');

        $response = $this->get('/install/process');
        $response->assertRedirect('/');
    }

    public function test_seeder_initializes_security_settings_and_whitelisted_ips(): void
    {
        \Illuminate\Support\Facades\Artisan::call('migrate');
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $this->assertEquals('1', \App\Models\SecuritySetting::get('waf_enabled'));
        $this->assertEquals('10', \App\Models\SecuritySetting::get('max_probing_attempts'));
        $this->assertEquals('5', \App\Models\SecuritySetting::get('max_login_attempts'));
        $this->assertTrue(\App\Models\SecurityWhitelistedIp::isWhitelisted('127.0.0.1'));
        $this->assertTrue(\App\Models\SecurityWhitelistedIp::isWhitelisted('::1'));
    }
}
