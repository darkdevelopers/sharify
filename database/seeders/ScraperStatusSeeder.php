<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ScraperStatus;
use Illuminate\Database\Seeder;

class ScraperStatusSeeder extends Seeder
{
    /** @var string[] */
    private array $statuses = ['pending', 'done', 'error'];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->statuses as $status) {
            ScraperStatus::factory()->create([
                'name' => $status,
            ]);
        }
    }
}
