<?php

namespace App\Filament\Resources\ScraperResults\Pages;

use App\Filament\Resources\ScraperResults\ScraperResultResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewScraperResult extends ViewRecord
{
    protected static string $resource = ScraperResultResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // 
        ];
    }
}
