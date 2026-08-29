<?php

namespace App\Console\Commands;

use App\Models\SecurityBlockedIp;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class SecurityUnblockCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'security:unblock 
                            {ip? : Unblock a specific IP address} 
                            {--all : Unblock all currently blocked IP addresses}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Unblock an IP address or all blocked IPs from the Security Firewall';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if ($this->option('all')) {
            SecurityBlockedIp::where('is_active', true)->update([
                'is_active'  => false,
                'expires_at' => now(),
            ]);

            Cache::flush();
            $this->info('✅ সকল ব্লকড আইপি সফলভাবে আনব্লক করা হয়েছে!');
            return Command::SUCCESS;
        }

        $ip = $this->argument('ip');

        if (!$ip) {
            $activeBlocked = SecurityBlockedIp::where('is_active', true)->get();

            if ($activeBlocked->isEmpty()) {
                $this->info('বর্তমানে কোনো আইপি ব্লকড অবস্থায় নেই।');
                return Command::SUCCESS;
            }

            $this->table(
                ['ID', 'IP Address', 'Reason', 'Blocked At'],
                $activeBlocked->map(fn($item) => [
                    $item->id,
                    $item->ip_address,
                    $item->reason,
                    $item->blocked_at->format('Y-m-d H:i:s'),
                ])
            );

            $ip = $this->ask('কোন আইপিটি আনব্লক করতে চান? (অথবা সব আনব্লক করতে "all" লিখুন)');

            if ($ip === 'all') {
                SecurityBlockedIp::where('is_active', true)->update(['is_active' => false]);
                Cache::flush();
                $this->info('✅ সকল আইপি সফলভাবে আনব্লক করা হয়েছে!');
                return Command::SUCCESS;
            }
        }

        if ($ip) {
            SecurityBlockedIp::unblockIp($ip);
            Cache::forget("ip_blocked_{$ip}");
            $this->info("✅ আইপি {$ip} সফলভাবে আনব্লক করা হয়েছে!");
            return Command::SUCCESS;
        }

        return Command::SUCCESS;
    }
}
