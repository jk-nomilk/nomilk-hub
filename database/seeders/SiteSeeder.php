<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Plan;
use App\Models\Site;
use App\Models\SiteUpdateLog;
use App\Models\SiteUpdateRun;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SiteSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $plans = Plan::all();

        $sites = [
            ['domain' => 'fredslund.dk',     'color' => 'sky-600',    'status' => 'active',    'php_version' => '8.3', 'deployed_at' => now()->subMinutes(2), 'customer' => 'mikkel@fredslund.dk'],
            ['domain' => 'pley.gg',          'color' => 'orange-600', 'status' => 'deploying', 'php_version' => '8.2', 'deployed_at' => now(),                'customer' => 'sofie@pley.gg'],
            ['domain' => 'my-site.dev',      'color' => 'lime-600',   'status' => 'active',    'php_version' => '8.3', 'deployed_at' => now()->subHour(),    'customer' => null],
            ['domain' => 'awesome-site.dk',  'color' => 'purple-600', 'status' => 'error',     'php_version' => '8.1', 'deployed_at' => now()->subDays(3),   'customer' => null],
            ['domain' => 'devhub.io',        'color' => 'rose-600',   'status' => 'active',    'php_version' => '8.3', 'deployed_at' => now()->subMinutes(5), 'customer' => 'anders@devhub.io'],
            ['domain' => 'codeforge.dev',    'color' => 'blue-700',   'status' => 'inactive',  'php_version' => '8.2', 'deployed_at' => now()->subWeeks(2),  'customer' => null],
            ['domain' => 'buildstack.app',   'color' => 'purple-600', 'status' => 'active',    'php_version' => '8.3', 'deployed_at' => now()->subDay(),     'customer' => 'camilla@buildstack.app'],
            ['domain' => 'frontendlab.com',  'color' => 'green-700',  'status' => 'active',    'php_version' => '8.3', 'deployed_at' => now()->subMinutes(30), 'customer' => 'rasmus@frontendlab.com'],
        ];

        foreach ($sites as $data) {
            $dbIdentifier = Str::slug(str_replace('.', '_', $data['domain']), '_');
            $customer = $data['customer'] ? Customer::where('email', $data['customer'])->first() : null;

            $site = Site::create([
                'user_id' => $user->id,
                'customer_id' => $customer?->id,
                'plan_id' => $plans->isNotEmpty() ? $plans->random()->id : null,
                'name' => $data['domain'],
                'domain' => $data['domain'],
                'color' => $data['color'],
                'type' => 'wordpress',
                'php_version' => $data['php_version'],
                'database_name' => $dbIdentifier,
                'database_user' => $dbIdentifier,
                'database_host' => 'localhost',
                'database_prefix' => 'wp_',
                'status' => $data['status'],
                'deployed_at' => $data['deployed_at'],
                'launched_at' => (clone $data['deployed_at'])->subMonths(rand(1, 12)),
                'env_variables' => [
                    'WP_ENV' => 'production',
                    'WP_HOME' => "https://{$data['domain']}",
                ],
                'deployment_script' => "cd /var/www/{$data['domain']}\ngit pull origin main\ncomposer install --no-dev\nwp cache flush",
                'auto_update' => true,
                'auto_update_core' => true,
                'auto_update_plugins' => true,
                'auto_update_mu_plugins' => true,
                'auto_update_themes' => false,
                'auto_update_schedule' => 'daily',
            ]);

            SiteUpdateRun::factory()
                ->count(rand(3, 6))
                ->for($site)
                ->create()
                ->each(function (SiteUpdateRun $run) use ($site): void {
                    SiteUpdateLog::factory()
                        ->count(rand(1, 4))
                        ->for($site)
                        ->for($run, 'run')
                        ->create();
                });
        }
    }
}
