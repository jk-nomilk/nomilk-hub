<?php

namespace Database\Seeders;

use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Seeder;

class SiteSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        $sites = [
            ['domain' => 'fredslund.dk',    'color' => 'sky-600',    'status' => 'active',    'php_version' => '8.3', 'deployed_at' => now()->subMinutes(2)],
            ['domain' => 'pley.gg',          'color' => 'orange-600', 'status' => 'deploying', 'php_version' => '8.2', 'deployed_at' => now()],
            ['domain' => 'my-site.dev',      'color' => 'lime-600',   'status' => 'active',    'php_version' => '8.3', 'deployed_at' => now()->subHour()],
            ['domain' => 'awesome-site.dk',  'color' => 'purple-600', 'status' => 'error',     'php_version' => '8.1', 'deployed_at' => now()->subDays(3)],
            ['domain' => 'devhub.io',         'color' => 'rose-600',   'status' => 'active',    'php_version' => '8.3', 'deployed_at' => now()->subMinutes(5)],
            ['domain' => 'codeforge.dev',     'color' => 'blue-700',   'status' => 'inactive',  'php_version' => '8.2', 'deployed_at' => now()->subWeeks(2)],
            ['domain' => 'buildstack.app',    'color' => 'purple-600', 'status' => 'active',    'php_version' => '8.3', 'deployed_at' => now()->subDay()],
            ['domain' => 'frontendlab.com',   'color' => 'green-700',  'status' => 'active',    'php_version' => '8.3', 'deployed_at' => now()->subMinutes(30)],
        ];

        foreach ($sites as $site) {
            Site::create([
                'user_id' => $user->id,
                'name' => $site['domain'],
                'domain' => $site['domain'],
                'color' => $site['color'],
                'type' => 'wordpress',
                'php_version' => $site['php_version'],
                'status' => $site['status'],
                'deployed_at' => $site['deployed_at'],
            ]);
        }
    }
}
