<?php

declare(strict_types=1);

namespace App\Filament\Resources\ScraperStatuses\Pages;

use App\Filament\Resources\ScraperStatuses\ScraperStatusResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditScraperStatus extends EditRecord
{
    protected static string $resource = ScraperStatusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
