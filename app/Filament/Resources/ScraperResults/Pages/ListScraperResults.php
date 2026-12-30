<?php

declare(strict_types=1);

namespace App\Filament\Resources\ScraperResults\Pages;

use App\Filament\Resources\ScraperResults\ScraperResultResource;
use Filament\Resources\Pages\ListRecords;

class ListScraperResults extends ListRecords
{
    protected static string $resource = ScraperResultResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}
