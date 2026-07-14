<?php

namespace Database\Factories;

use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Site>
 */
class SiteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $colors = ['sky-600', 'orange-600', 'lime-600', 'purple-600', 'rose-600', 'blue-700', 'green-700', 'amber-600'];
        $types = ['wp-orion', 'wordpress', 'bedrock-sage'];
        $statuses = ['active', 'inactive', 'deploying', 'error'];
        $domain = $this->faker->unique()->domainName();
        $dbIdentifier = Str::slug(str_replace('.', '_', $domain), '_');
        $deployedAt = $this->faker->dateTimeBetween('-30 days', 'now');

        return [
            'user_id' => User::factory(),
            'customer_id' => null,
            'plan_id' => null,
            'name' => $this->faker->words(2, true),
            'domain' => $domain,
            'color' => $this->faker->randomElement($colors),
            'icon_source' => 'color',
            'icon_image' => null,
            'type' => $this->faker->randomElement($types),
            'php_version' => $this->faker->randomElement(['8.1', '8.2', '8.3', '8.4']),
            'database_name' => $dbIdentifier,
            'database_user' => $dbIdentifier,
            'database_host' => 'localhost',
            'database_password' => Str::random(24),
            'database_prefix' => 'wp_',
            'multisite' => false,
            'plan' => null,
            'status' => $this->faker->randomElement($statuses),
            'deployed_at' => $deployedAt,
            'launched_at' => $this->faker->boolean(80) ? $this->faker->dateTimeBetween('-1 year', $deployedAt) : null,
            'notes' => $this->faker->boolean(40) ? $this->faker->sentence() : null,
            'env_variables' => [
                'WP_ENV' => 'production',
                'WP_HOME' => "https://{$domain}",
            ],
            'deployment_script' => "cd /var/www/{$domain}\ngit pull origin main\ncomposer install --no-dev\nwp cache flush",
            'auto_update' => $this->faker->boolean(70),
            'auto_update_core' => true,
            'auto_update_plugins' => true,
            'auto_update_mu_plugins' => true,
            'auto_update_themes' => $this->faker->boolean(30),
            'auto_update_schedule' => $this->faker->randomElement(['daily', 'weekly']),
            'protected' => $this->faker->boolean(15),
        ];
    }

    public function active(): static
    {
        return $this->state(['status' => 'active']);
    }

    public function deploying(): static
    {
        return $this->state(['status' => 'deploying']);
    }
}
