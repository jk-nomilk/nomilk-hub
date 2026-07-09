<?php

namespace Database\Factories;

use App\Models\Site;
use App\Models\SiteUpdateLog;
use App\Models\SiteUpdateRun;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteUpdateLog>
 */
class SiteUpdateLogFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement(['core', 'plugin', 'plugin', 'plugin', 'mu-plugin']);
        $names = [
            'plugin' => ['WooCommerce', 'Yoast SEO', 'Elementor', 'Wordfence', 'WP Rocket', 'Contact Form 7', 'ACF', 'WP Mail SMTP', 'Akismet'],
            'mu-plugin' => ['MU Cache Helper', 'MU Security Patch', 'MU Performance'],
            'core' => ['WordPress'],
        ];

        return [
            'site_id' => Site::factory(),
            'site_update_run_id' => SiteUpdateRun::factory(),
            'type' => $type,
            'name' => fake()->randomElement($names[$type]),
            'version_from' => fake()->numerify('#.#.#'),
            'version_to' => fake()->numerify('#.#.#'),
            'status' => fake()->randomElement(['completed', 'completed', 'completed', 'failed']),
            'error_message' => null,
        ];
    }

    public function failed(): static
    {
        return $this->state(fn () => [
            'status' => 'failed',
            'error_message' => fake()->sentence(),
        ]);
    }
}
