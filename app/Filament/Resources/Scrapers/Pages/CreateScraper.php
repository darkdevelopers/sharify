<?php

declare(strict_types=1);

namespace App\Filament\Resources\Scrapers\Pages;

use App\Filament\Concerns\PicksSelectorTrait;
use App\Filament\Resources\Scrapers\ScraperResource;
use Filament\Resources\Pages\CreateRecord;

class CreateScraper extends CreateRecord
{
    use PicksSelectorTrait;

    protected static string $resource = ScraperResource::class;
}
