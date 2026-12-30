<?php

namespace App\Filament\Resources\ScraperResults;

use App\Filament\Resources\ScraperResults\Pages\CreateScraperResult;
use App\Filament\Resources\ScraperResults\Pages\EditScraperResult;
use App\Filament\Resources\ScraperResults\Pages\ListScraperResults;
use App\Filament\Resources\ScraperResults\Pages\ViewScraperResult;
use App\Filament\Resources\ScraperResults\Schemas\ScraperResultForm;
use App\Filament\Resources\ScraperResults\Schemas\ScraperResultInfolist;
use App\Filament\Resources\ScraperResults\Tables\ScraperResultsTable;
use App\Models\ScraperResult;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ScraperResultResource extends Resource
{
    protected static ?string $model = ScraperResult::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentMagnifyingGlass;

    protected static ?string $recordTitleAttribute = 'Scraper Result';

    protected static string|\UnitEnum|null $navigationGroup = 'Scraper';

    public static function form(Schema $schema): Schema
    {
        return ScraperResultForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ScraperResultInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ScraperResultsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListScraperResults::route('/'),
            'view' => ViewScraperResult::route('/{record}'),
        ];
    }
}
