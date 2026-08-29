<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Security Settings Table
        Schema::create('security_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Seed initial default security settings
        $defaults = [
            'waf_enabled'              => '1',
            'max_probing_attempts'     => '10',  // 10 times threshold as requested
            'probing_decay_minutes'    => '60',  // tracking window in minutes
            'max_login_attempts'       => '5',   // admin brute force threshold
            'block_duration_hours'     => '24',  // 0 = permanent, 24 = 24 hours
            'vpn_detection_enabled'    => '0',   // VPN/Proxy detection toggle
            'two_factor_enabled'       => '0',   // 2FA toggle for Admin Panel
            'sqli_xss_filter_enabled'  => '1',   // Auto-filter SQLi & XSS signatures
            'honeypot_enabled'         => '1',   // Honeypot trap endpoints enabled
            'alert_email'              => 'superadmin@shibir.org.bd',
        ];

        foreach ($defaults as $k => $v) {
            DB::table('security_settings')->insert([
                'key'        => $k,
                'value'      => $v,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 2. Blocked IPs Table
        Schema::create('security_blocked_ips', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45)->unique()->index();
            $table->string('reason', 255);
            $table->string('threat_level', 20)->default('high'); // low, medium, high, critical
            $table->integer('attempt_count')->default(1);
            $table->string('blocked_by', 50)->default('system'); // system or admin:username
            $table->boolean('is_active')->default(true)->index();
            $table->timestamp('blocked_at')->useCurrent();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();
        });

        // 3. Security Audit & Attack Logs Table
        Schema::create('security_logs', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45)->index();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event_type', 50)->index(); // traversal, probing, brute_force, vpn, sqli, xss, honeypot, blocked_visit
            $table->string('url', 1000);
            $table->string('method', 10);
            $table->text('user_agent')->nullable();
            $table->text('payload')->nullable();
            $table->string('threat_level', 20)->default('medium'); // low, medium, high, critical
            $table->string('action_taken', 50)->default('logged'); // logged, warned, blocked
            $table->timestamp('created_at')->useCurrent()->index();
        });

        // 4. Whitelisted IPs Table (Safe list)
        Schema::create('security_whitelisted_ips', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45)->unique()->index();
            $table->string('label')->nullable(); // e.g. "Main Office IP", "Admin Home"
            $table->foreignId('added_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 5. Admin Two Factor Authentication Codes Table
        Schema::create('admin_two_factor_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('code_hash');
            $table->timestamp('expires_at')->index();
            $table->boolean('is_used')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_two_factor_codes');
        Schema::dropIfExists('security_whitelisted_ips');
        Schema::dropIfExists('security_logs');
        Schema::dropIfExists('security_blocked_ips');
        Schema::dropIfExists('security_settings');
    }
};
