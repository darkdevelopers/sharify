<?php

declare(strict_types=1);

namespace App\Filament\Resources\Scrapers\Pages;

use App\Filament\Concerns\PicksSelectorTrait;
use App\Filament\Resources\Scrapers\ScraperResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditScraper extends EditRecord
{
    use PicksSelectorTrait;

    protected static string $resource = ScraperResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
