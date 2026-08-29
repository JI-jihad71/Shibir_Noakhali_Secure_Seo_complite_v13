<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Encryption\Encrypter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use PDO;
use PDOException;
use Throwable;

class InstallController extends Controller
{
    /**
     * Step 1: Requirements and Environment Check
     */
    public function step1_requirements(Request $request)
    {
        // 1. PHP Version Check
        $minPhpVersion = '8.2.0';
        $currentPhpVersion = PHP_VERSION;
        $phpVersionPass = version_compare($currentPhpVersion, $minPhpVersion, '>=');

        // 2. Required PHP Extensions
        $requiredExtensions = [
            'pdo_mysql' => 'PDO MySQL Driver',
            'mbstring'  => 'Multibyte String (mbstring)',
            'openssl'   => 'OpenSSL Extension',
            'tokenizer' => 'Tokenizer Extension',
            'xml'       => 'XML & DOM Extension',
            'ctype'     => 'Ctype Extension',
            'json'      => 'JSON Extension',
            'fileinfo'  => 'FileInfo Extension',
            'bcmath'    => 'BCMath Extension',
        ];

        $extensionResults = [];
        $extensionsPass = true;
        foreach ($requiredExtensions as $ext => $label) {
            $isLoaded = extension_loaded($ext);
            $extensionResults[$ext] = [
                'label' => $label,
                'pass'  => $isLoaded,
            ];
            if (!$isLoaded) {
                $extensionsPass = false;
            }
        }

        // Check GD or Imagick for image processing
        $hasGd = extension_loaded('gd');
        $hasImagick = extension_loaded('imagick');
        $imageDriverPass = $hasGd || $hasImagick;
        $extensionResults['image_driver'] = [
            'label' => 'Image Processing (GD or Imagick)',
            'pass'  => $imageDriverPass,
        ];
        if (!$imageDriverPass) {
            $extensionsPass = false;
        }

        // 3. Writable Directories Check
        $directoriesToCheck = [
            'storage'          => storage_path(),
            'storage/app'      => storage_path('app'),
            'storage/framework'=> storage_path('framework'),
            'storage/logs'     => storage_path('logs'),
            'bootstrap/cache'  => base_path('bootstrap/cache'),
            'root (.env)'      => base_path(),
        ];

        $folderResults = [];
        $foldersPass = true;
        foreach ($directoriesToCheck as $name => $path) {
            if (!File::exists($path)) {
                @File::makeDirectory($path, 0775, true, true);
            }
            $isWritable = is_writable($path);
            $folderResults[$name] = [
                'path' => $path,
                'pass' => $isWritable,
            ];
            if (!$isWritable) {
                $foldersPass = false;
            }
        }

        // Overall readiness
        $allPassed = $phpVersionPass && $extensionsPass && $foldersPass;

        // Auto-detect base URL
        $autoAppUrl = session('install.app_url', $request->root());

        return view('install.step1_requirements', compact(
            'minPhpVersion',
            'currentPhpVersion',
            'phpVersionPass',
            'extensionResults',
            'extensionsPass',
            'folderResults',
            'foldersPass',
            'allPassed',
            'autoAppUrl'
        ));
    }

    /**
     * Step 1 Submit: Save Base URL and proceed
     */
    public function step1_post(Request $request)
    {
        $validated = $request->validate([
            'app_url' => ['required', 'url'],
        ], [
            'app_url.required' => 'ওয়েবসাইট বেস URL পূরণ করা আবশ্যক।',
            'app_url.url'      => 'একটি সঠিক ও কার্যকর URL প্রদান করুন (উদাঃ http://localhost বা https://example.com)।',
        ]);

        session(['install.app_url' => rtrim($validated['app_url'], '/')]);

        return redirect()->route('install.step2');
    }

    /**
     * Step 2: Database Configuration View
     */
    public function step2_database()
    {
        $dbConfig = session('install.database', [
            'db_host'     => '127.0.0.1',
            'db_port'     => '3306',
            'db_database' => 'shibir_noakhali',
            'db_username' => 'root',
            'db_password' => '',
        ]);

        return view('install.step2_database', compact('dbConfig'));
    }

    /**
     * Step 2 Submit: Test DB connection and store in session
     */
    public function step2_post(Request $request)
    {
        $validated = $request->validate([
            'db_host'     => ['required', 'string'],
            'db_port'     => ['required', 'numeric'],
            'db_database' => ['required', 'string'],
            'db_username' => ['required', 'string'],
            'db_password' => ['nullable', 'string'],
        ], [
            'db_host.required'     => 'ডাটাবেজ হোস্ট প্রদান করুন (ডিফল্ট: 127.0.0.1)।',
            'db_port.required'     => 'ডাটাবেজ পোর্ট প্রদান করুন (ডিফল্ট: 3306)।',
            'db_database.required' => 'ডাটাবেজের নাম প্রদান করুন।',
            'db_username.required' => 'ডাটাবেজ ব্যবহারকারীর নাম প্রদান করুন।',
        ]);

        $host = $validated['db_host'];
        $port = (int) $validated['db_port'];
        $database = $validated['db_database'];
        $username = $validated['db_username'];
        $password = $validated['db_password'] ?? '';

        // Live PDO Test Connection
        try {
            // First attempt to connect directly to the target database
            $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";
            new PDO($dsn, $username, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_TIMEOUT => 5,
            ]);
        } catch (PDOException $e) {
            $errorCode = (int) $e->getCode();
            $errorMsg = $e->getMessage();

            // If the database does not exist (error 1049 / unknown database)
            if ($errorCode === 1049 || stripos($errorMsg, 'Unknown database') !== false) {
                try {
                    // Try connecting to MySQL server to auto-create the database
                    $serverDsn = "mysql:host={$host};port={$port};charset=utf8mb4";
                    $serverPdo = new PDO($serverDsn, $username, $password, [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_TIMEOUT => 5,
                    ]);
                    $serverPdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
                } catch (Throwable $creationError) {
                    // Shared hosting without CREATE DATABASE privilege: return graceful, actionable error
                    return back()->withInput()->withErrors([
                        'db_error' => "ডাটাবেজ '{$database}' খুঁজে পাওয়া যায়নি এবং এই ব্যবহারকারীর স্বয়ংক্রিয়ভাবে নতুন ডাটাবেজ তৈরি করার অনুমতি নেই (Permission Denied)। অনুগ্রহ করে আপনার হোস্টিং কন্ট্রোল প্যানেল (cPanel / DirectAdmin / phpMyAdmin) থেকে '{$database}' নামে ডাটাবেজটি তৈরি করে পুনরায় চেষ্টা করুন। (ত্রুটি: " . $creationError->getMessage() . ")",
                    ]);
                }
            } elseif ($errorCode === 1045 || stripos($errorMsg, 'Access denied') !== false) {
                return back()->withInput()->withErrors([
                    'db_error' => "ডাটাবেজ ইউজারনেম বা পাসওয়ার্ড সঠিক নয় (Access Denied)। অনুগ্রহ করে ব্যবহারকারীর নাম ও পাসওয়ার্ড যাচাই করুন। (ত্রুটি: {$errorMsg})",
                ]);
            } elseif ($errorCode === 2002 || stripos($errorMsg, 'Connection refused') !== false || stripos($errorMsg, 'getaddrinfo failed') !== false) {
                return back()->withInput()->withErrors([
                    'db_error' => "ডাটাবেজ হোস্ট '{$host}:{$port}' এ সংযোগ স্থাপন করা যায়নি। হোস্ট ও পোর্ট সঠিক কিনা যাচাই করুন। (ত্রুটি: {$errorMsg})",
                ]);
            } else {
                return back()->withInput()->withErrors([
                    'db_error' => "ডাটাবেজ সংযোগে ত্রুটি: {$errorMsg}",
                ]);
            }
        }

        // Connection successful: store in session
        session(['install.database' => [
            'db_host'     => $host,
            'db_port'     => $port,
            'db_database' => $database,
            'db_username' => $username,
            'db_password' => $password,
        ]]);

        return redirect()->route('install.step3');
    }

    /**
     * Step 3: Admin Account Creation View
     */
    public function step3_admin()
    {
        $adminConfig = session('install.admin', [
            'name'  => 'Super Administrator',
            'email' => '',
        ]);

        return view('install.step3_admin', compact('adminConfig'));
    }

    /**
     * Step 3 Submit: Validate and save admin credentials
     */
    public function step3_post(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'      => 'অ্যাডমিনের পূর্ণ নাম লিখুন।',
            'email.required'     => 'অ্যাডমিনের ইমেইল ঠিকানা প্রদান করুন।',
            'email.email'        => 'একটি সঠিক ও কার্যকর ইমেইল প্রদান করুন।',
            'password.required'  => 'পাসওয়ার্ড প্রদান করুন।',
            'password.min'       => 'পাসওয়ার্ড ন্যূনতম ৮ অক্ষরের হতে হবে।',
            'password.confirmed' => 'পাসওয়ার্ড নিশ্চিতকরণ মিলছে না।',
        ]);

        session(['install.admin' => [
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => $validated['password'],
        ]]);

        return redirect()->route('install.step4');
    }

    /**
     * Step 4: Final Installation Review & Processing Screen
     */
    public function step4_process()
    {
        $appUrl = session('install.app_url', config('app.url', 'http://localhost'));
        $dbConfig = session('install.database');
        $adminConfig = session('install.admin');

        if (!$dbConfig || !$adminConfig) {
            return redirect()->route('install.step1')->with('error', 'ইনস্টলেশন তথ্য অসম্পূর্ণ। পুনরায় শুরু করুন।');
        }

        return view('install.step4_process', compact('appUrl', 'dbConfig', 'adminConfig'));
    }

    /**
     * Step 4 Action: Perform Full Server-Side Installation with Double-Submit Lock Protection
     */
    public function step4_run(Request $request)
    {
        // 1. Double-Submit & Reinstall Check
        $installedLock = storage_path('installed.lock');
        $installingLock = storage_path('installing.lock');

        if (File::exists($installedLock)) {
            return redirect()->route('install.complete');
        }

        if (File::exists($installingLock)) {
            // Check if lock is stale (older than 3 minutes)
            if (time() - filemtime($installingLock) < 180) {
                return back()->withErrors([
                    'install_error' => 'ইনস্টলেশন প্রক্রিয়া ইতিমধ্যে শুরু হয়েছে এবং চলমান রয়েছে। অনুগ্রহ করে অপেক্ষা করুন...',
                ]);
            }
        }

        $appUrl = session('install.app_url', config('app.url', 'http://localhost'));
        $dbConfig = session('install.database');
        $adminConfig = session('install.admin');

        if (!$dbConfig || !$adminConfig) {
            return redirect()->route('install.step1')->withErrors(['error' => 'ইনস্টলেশন সেশন পাওয়া যায়নি। পুনরায় চেষ্টা করুন।']);
        }

        // Place atomic installing lock file
        File::put($installingLock, (string) time());

        try {
            // 2. Generate Application Key
            $key = 'base64:' . base64_encode(Encrypter::generateKey(config('app.cipher', 'AES-256-CBC')));

            // 3. Build .env contents
            $envContent = $this->buildEnvFileContent(
                $appUrl,
                $key,
                $dbConfig['db_host'],
                $dbConfig['db_port'],
                $dbConfig['db_database'],
                $dbConfig['db_username'],
                $dbConfig['db_password']
            );

            // Write to .env
            File::put(base_path('.env'), $envContent);

            // 4. Dynamically set runtime Database Connection
            config([
                'database.default' => 'mysql',
                'database.connections.mysql.host'     => $dbConfig['db_host'],
                'database.connections.mysql.port'     => $dbConfig['db_port'],
                'database.connections.mysql.database' => $dbConfig['db_database'],
                'database.connections.mysql.username' => $dbConfig['db_username'],
                'database.connections.mysql.password' => $dbConfig['db_password'],
            ]);

            DB::purge('mysql');
            DB::reconnect('mysql');

            // 5. Run Migrations
            Artisan::call('migrate:fresh', [
                '--force' => true,
            ]);

            // 6. Run Baseline Seeders (SiteSettings, MailSettings, DeveloperInfo, etc.)
            Artisan::call('db:seed', [
                '--force' => true,
            ]);

            // 7. Create / Update the configured Super Admin user
            $superAdmin = User::updateOrCreate(
                ['email' => $adminConfig['email']],
                [
                    'name'              => $adminConfig['name'],
                    'password'          => Hash::make($adminConfig['password']),
                    'role'              => 'super_admin',
                    'email_verified_at' => now(),
                ]
            );

            // 8. Initialize Security & Firewall Settings with Admin Email & Whitelist
            \App\Models\SecuritySetting::set('alert_email', $adminConfig['email']);
            
            $installerIp = $request->ip();
            if ($installerIp && !in_array($installerIp, ['127.0.0.1', '::1'], true)) {
                \App\Models\SecurityWhitelistedIp::firstOrCreate(
                    ['ip_address' => $installerIp],
                    ['label' => 'ইনস্টলেশনকালীন অ্যাডমিন আইপি', 'added_by' => $superAdmin->id]
                );
            }

            // 9. Ensure Storage Subdirectories Exist for Route-Based File Serving
            $storageDirs = [
                storage_path('app/public'),
                storage_path('app/public/news'),
                storage_path('app/public/photos'),
                storage_path('app/public/publications'),
                storage_path('app/public/branding'),
                storage_path('app/public/leaders'),
                storage_path('app/public/sliders'),
                storage_path('app/public/events'),
                storage_path('app/public/branches'),
                storage_path('app/public/developer'),
            ];

            foreach ($storageDirs as $dir) {
                if (!File::exists($dir)) {
                    File::makeDirectory($dir, 0775, true, true);
                }
            }

            // 9. Clear all caches
            Artisan::call('config:clear');
            Artisan::call('cache:clear');
            Artisan::call('view:clear');
            Artisan::call('route:clear');

            // 10. Create permanent installation lock file
            $lockData = [
                'installed_at'   => now()->toIso8601String(),
                'version'        => '1.0.0',
                'app_url'        => $appUrl,
                'admin_email'    => $adminConfig['email'],
                'file_serving'   => 'route_based',
            ];
            File::put($installedLock, json_encode($lockData, JSON_PRETTY_PRINT));

            // Remove in-progress lock
            @File::delete($installingLock);

            // 11. Clear install session and set finish flag
            session()->forget(['install.app_url', 'install.database', 'install.admin']);
            session(['install_just_finished' => true]);

            return redirect()->route('install.complete');

        } catch (Throwable $e) {
            // Cleanup in-progress lock on failure so admin can retry
            @File::delete($installingLock);

            return back()->withErrors([
                'install_error' => 'ইনস্টলেশন চলাকালীন সমস্যা হয়েছে: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Step 5: Installation Complete Screen
     */
    public function complete()
    {
        $lockFile = storage_path('installed.lock');
        $lockInfo = [];
        if (File::exists($lockFile)) {
            $lockInfo = json_decode(File::get($lockFile), true) ?: [];
        }

        return view('install.complete', compact('lockInfo'));
    }

    /**
     * Helper to build clean production .env file
     */
    protected function buildEnvFileContent(
        string $appUrl,
        string $appKey,
        string $dbHost,
        string|int $dbPort,
        string $dbDatabase,
        string $dbUsername,
        string $dbPassword
    ): string {
        $dbPasswordEscaped = addcslashes($dbPassword, '"$');

        return <<<ENV
APP_NAME="বাংলাদেশ ইসলামী ছাত্রশিবির - নোয়াখালী জেলা দক্ষিণ শাখা"
APP_ENV=production
APP_KEY={$appKey}
APP_DEBUG=false
APP_URL={$appUrl}

APP_LOCALE=bn
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US
APP_TIMEZONE=Asia/Dhaka

APP_MAINTENANCE_DRIVER=file

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST={$dbHost}
DB_PORT={$dbPort}
DB_DATABASE={$dbDatabase}
DB_USERNAME={$dbUsername}
DB_PASSWORD="{$dbPasswordEscaped}"

SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=public
QUEUE_CONNECTION=sync

CACHE_STORE=file

MAIL_MAILER=log
MAIL_SCHEME=null
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="noakhali@shibir.org.bd"
MAIL_FROM_NAME="\${APP_NAME}"

VITE_APP_NAME="\${APP_NAME}"
ENV;
    }
}
