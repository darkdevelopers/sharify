<?php

declare(strict_types=1);

namespace App\Filament\Resources\ScraperStatuses\Pages;

use App\Filament\Resources\ScraperStatuses\ScraperStatusResource;
use Filament\Resources\Pages\CreateRecord;

class CreateScraperStatus extends CreateRecord
{
    protected static string $resource = ScraperStatusResource::class;
}
