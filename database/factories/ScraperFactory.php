<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Scraper;
use App\Models\ScraperStatus;
use App\Models\ScraperTyp;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Scraper>
 */
class ScraperFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'url' => $this->faker->url,
            'scraper_typ_id' => ScraperTyp::query()->inRandomOrder()->value('id') ?? ScraperTyp::factory(),
            'scraper_status_id' => ScraperStatus::query()->inRandomOrder()->value('id') ?? ScraperStatus::factory(),
        ];
    }
}
