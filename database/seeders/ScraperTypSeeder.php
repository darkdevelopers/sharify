<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ScraperTyp;
use Illuminate\Database\Seeder;

class ScraperTypSeeder extends Seeder
{
    /** @var string[] */
    private array $typs = ['HTTP', 'Browser', 'Discovery'];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->typs as $typ) {
            ScraperTyp::factory()->create([
                'name' => $typ,
            ]);
        }
    }
}
