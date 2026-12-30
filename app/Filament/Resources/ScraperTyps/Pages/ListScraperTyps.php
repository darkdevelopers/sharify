<?php

declare(strict_types=1);

namespace App\Filament\Resources\ScraperTyps\Pages;

use App\Filament\Resources\ScraperTyps\ScraperTypResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListScraperTyps extends ListRecords
{
    protected static string $resource = ScraperTypResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
