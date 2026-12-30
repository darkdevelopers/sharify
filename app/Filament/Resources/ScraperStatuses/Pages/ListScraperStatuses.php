<?php

declare(strict_types=1);

namespace App\Filament\Resources\ScraperStatuses\Pages;

use App\Filament\Resources\ScraperStatuses\ScraperStatusResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListScraperStatuses extends ListRecords
{
    protected static string $resource = ScraperStatusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
