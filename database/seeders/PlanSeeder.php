<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            ['name' => 'Basic', 'slug' => 'basic', 'description' => 'Til mindre brochure-sites med lavt trafikbehov.', 'price' => 99],
            ['name' => 'Pro', 'slug' => 'pro', 'description' => 'Til voksende sites der har brug for automatiske opdateringer og backups.', 'price' => 299],
            ['name' => 'Business', 'slug' => 'business', 'description' => 'Til webshops og sites med højere trafik og prioriteret support.', 'price' => 799],
            ['name' => 'Enterprise', 'slug' => 'enterprise', 'description' => 'Skræddersyet drift og SLA til de mest kritiske sites.', 'price' => 1999],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}
