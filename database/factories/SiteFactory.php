<?php

namespace Database\Factories;

use App\Models\Site;
use Illuminate\Database\Eloquent\Factories\Factory;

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
        $domain = $this->faker->domainName();

        return [
            'user_id' => 1,
            'name' => $this->faker->words(2, true),
            'domain' => $domain,
            'color' => $this->faker->randomElement($colors),
            'type' => $this->faker->randomElement($types),
            'php_version' => $this->faker->randomElement(['8.1', '8.2', '8.3', '8.4']),
            'database_name' => str_replace(['.', '-'], '_', $domain),
            'multisite' => false,
            'plan' => null,
            'status' => $this->faker->randomElement($statuses),
            'deployed_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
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
