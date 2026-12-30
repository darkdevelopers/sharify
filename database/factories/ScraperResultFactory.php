<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\ScraperResult;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ScraperResult>
 */
class ScraperResultFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'result' => json_encode(['products' => ['name' => 'example', 'price' => 9.49, 'url' => 'https://example.com']]),
        ];
    }
}
