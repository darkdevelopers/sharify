<?php

namespace App\Filament\Resources\Scrapers\Schemas;

use App\Models\ScraperStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\View;

class ScraperForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('url')
                    ->url()
                    ->required(),

                Select::make('scraper_typ_id')
                    ->relationship('scraperTyp', 'name')
                    ->required(),

                View::make('filament.selector-picker')->columnSpanFull(),

                Repeater::make('scraperSelectors')
                    ->relationship()
                    ->table([
                        TableColumn::make('Name'),
                        TableColumn::make('Selektor'),
                    ])
                    ->schema([
                        TextInput::make('name')->required(),
                        TextInput::make('selector')->required(),
                    ])
                    ->defaultItems(0)
                    ->columnSpanFull(), 
            ]);
    }
}
