<?php

namespace App\Filament\Resources\ScraperTyps\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ScraperTypForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
            ]);
    }
}
