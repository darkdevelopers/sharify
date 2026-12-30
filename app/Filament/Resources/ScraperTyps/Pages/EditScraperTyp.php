<?php

declare(strict_types=1);

namespace App\Filament\Resources\ScraperTyps\Pages;

use App\Filament\Resources\ScraperTyps\ScraperTypResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditScraperTyp extends EditRecord
{
    protected static string $resource = ScraperTypResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
