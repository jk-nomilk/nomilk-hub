<?php

namespace Database\Factories;

use App\Models\Site;
use App\Models\SiteUpdateRun;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteUpdateRun>
 */
class SiteUpdateRunFactory extends Factory
{
    public function definition(): array
    {
        $started = fake()->dateTimeBetween('-60 days', 'now');
        $status = fake()->randomElement(['completed', 'completed', 'completed', 'failed', 'running']);

        return [
            'site_id' => Site::factory(),
            'status' => $status,
            'started_at' => $started,
            'completed_at' => $status !== 'running' ? fake()->dateTimeBetween($started, (clone $started)->modify('+5 minutes')) : null,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn () => ['status' => 'completed']);
    }

    public function failed(): static
    {
        return $this->state(fn () => ['status' => 'failed', 'completed_at' => null]);
    }

    public function running(): static
    {
        return $this->state(fn () => ['status' => 'running', 'completed_at' => null]);
    }
}
